import { appUrl, request } from '../../assets/js/api.js';
import { byId, query, number, cash, toast, showError, fillForm } from '../../assets/js/dom.js';
import { renderRecords } from '../../assets/js/table-renderer.js';

let monthlyChart, typesChart;
function drawStats(data) {
    Object.entries(data.summary).forEach(([key, value]) => {
        const el = document.querySelector('[data-metric="' + key + '"]');
        if (el) el.textContent = key === 'fine' ? cash(value) : number(value);
    });
    const percent = Number(data.summary.total)
        ? Math.round((Number(data.summary.processed) / Number(data.summary.total)) * 100)
        : 0;
    byId('processedPercent').textContent = percent;
    byId('processedProgress').style.width = percent + '%';
    byId('processedProgress').parentElement.setAttribute('aria-valuenow', percent);
    byId('monthlyEmpty').classList.toggle('d-none', data.months.length > 0);
    byId('typesEmpty').classList.toggle('d-none', data.types.length > 0);
    byId('monthlyChart').style.visibility = data.months.length ? 'visible' : 'hidden';
    byId('typesChart').style.visibility = data.types.length ? 'visible' : 'hidden';
    if (typeof Chart === 'undefined') {
        toast('Chưa tải được thư viện biểu đồ.', true);
        return;
    }
    Chart.defaults.font.family = '"Be Vietnam Pro", sans-serif';
    Chart.defaults.color = '#93a0b0';
    Chart.defaults.font.size = 10;
    const labels = data.months.map((row) => {
        const parts = row.month.split('-');
        return 'T' + Number(parts[1]) + '/' + parts[0].slice(2);
    });
    const values = data.months.map((row) => Number(row.total));
    if (monthlyChart) {
        monthlyChart.data.labels = labels;
        monthlyChart.data.datasets[0].data = values;
        monthlyChart.update();
    } else
        monthlyChart = new Chart(byId('monthlyChart'), {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Hồ sơ',
                        data: values,
                        backgroundColor: '#b92d3b',
                        hoverBackgroundColor: '#96232f',
                        borderRadius: 4,
                        maxBarThickness: 34
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, border: { display: false } },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#f0f2f6' },
                        border: { display: false }
                    }
                }
            }
        });
    if (typesChart) {
        typesChart.data.labels = data.types.map((r) => r.name);
        typesChart.data.datasets[0].data = data.types.map((r) => Number(r.total));
        typesChart.update();
    } else
        typesChart = new Chart(byId('typesChart'), {
            type: 'doughnut',
            data: {
                labels: data.types.map((r) => r.name),
                datasets: [
                    {
                        data: data.types.map((r) => Number(r.total)),
                        backgroundColor: ['#b92d3b', '#354f70', '#7890aa', '#c8a27a', '#b5c4d3', '#e3c3c9'],
                        borderWidth: 3,
                        borderColor: '#fff'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '73%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 7,
                            boxHeight: 7,
                            usePointStyle: true,
                            padding: 12,
                            font: { size: 8 }
                        }
                    }
                }
            }
        });
}

export function initDashboard(data) {
    drawStats(data.statistics);
    renderRecords(byId('recentRecords'), data.recent, true, 'Danh sách gần đây');
    const form = byId('statsFilters');
    fillForm(form, Object.fromEntries(new URLSearchParams(location.search)));
    let controller;

    async function updateStats() {
        if (!form.reportValidity()) return;
        controller?.abort();
        const current = new AbortController();
        controller = current;
        showError('statsError');
        try {
            const response = await request('api/statistics?' + new URLSearchParams(new FormData(form)), {
                signal: current.signal
            });
            drawStats(response.data);
        } catch (error) {
            if (error.status === 401) location.reload();
            else if (error.name !== 'AbortError') showError('statsError', error.message);
        }
    }

    const addButton = query('#add-violation');
    if (addButton) {
        addButton.addEventListener('click', function (event) {
            // Giữ Ctrl/Cmd/Shift + click và chuột giữa để mở liên kết như bình thường.
            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey)
                return;
            event.preventDefault();
            location.assign(appUrl('admin/violations/create'));
        });
    }

    const applyButton = query('#apply-stats');
    if (applyButton) {
        applyButton.addEventListener('click', function (event) {
            event.preventDefault();
            updateStats();
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        updateStats();
    });
    form.addEventListener('change', updateStats);

    const resetButton = query('#reset-stats');
    if (resetButton) {
        resetButton.addEventListener('click', function () {
            form.querySelectorAll('input').forEach((input) => {
                input.value = '';
            });
            updateStats();
        });
    }
}
