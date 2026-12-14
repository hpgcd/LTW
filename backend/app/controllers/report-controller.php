<?php
declare(strict_types=1);

/** Xuất CSV theo đúng bộ lọc của trang báo cáo. */
function export_report(array $filters): never
{
    $result = records($filters, false, false);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="bao-cao-vi-pham-' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF");
    fputcsv($output, [
        'Mã hồ sơ', 'Biển số', 'Loại xe', 'Lỗi vi phạm',
        'Thời gian', 'Địa điểm', 'Tiền phạt (VND)', 'Trạng thái'
    ]);
    foreach ($result['rows'] as $row) {
        $cells = [
            $row['id'],
            plate_display($row['license_plate']),
            vehicle_label($row['vehicle_type']),
            $row['type_name'],
            when($row['occurred_at']),
            $row['location'],
            $row['fine_amount'],
            status_label($row['status'])
        ];
        // Tránh nội dung do người dùng nhập bị Excel hiểu thành công thức.
        $cells = array_map(
            fn($value) => preg_match('/^[=+\\-@\\t\\r]/', (string) $value) ? "'" . $value : $value,
            $cells
        );
        fputcsv($output, $cells);
    }
    fclose($output);
    exit();
}
