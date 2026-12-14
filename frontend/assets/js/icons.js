// Các đường SVG giữ nguyên từ giao diện cũ, không phụ thuộc thư viện icon bên ngoài.
const paths = {
    "shield": "<path d=\"M12 3 4 6v6c0 5 8 9 8 9s8-4 8-9V6l-8-3Z\"/><path d=\"m9 12 2 2 4-4\"/>",
    "search": "<circle cx=\"10.5\" cy=\"10.5\" r=\"6.5\"/><path d=\"m16 16 5 5\"/>",
    "grid": "<rect x=\"3\" y=\"3\" width=\"7\" height=\"7\" rx=\"1\"/><rect x=\"14\" y=\"3\" width=\"7\" height=\"7\" rx=\"1\"/><rect x=\"3\" y=\"14\" width=\"7\" height=\"7\" rx=\"1\"/><rect x=\"14\" y=\"14\" width=\"7\" height=\"7\" rx=\"1\"/>",
    "car": "<path d=\"m5 7 2-4h10l2 4 2 3v8H3v-8l2-3Z\"/><path d=\"M5 7h14M7 13h.01M17 13h.01M5 18v3m14-3v3\"/>",
    "file": "<path d=\"M14 2H5v20h14V7l-5-5Z\"/><path d=\"M14 2v5h5M8 12h8M8 16h6\"/>",
    "list": "<path d=\"M8 5h13M8 12h13M8 19h13M3 5h.01M3 12h.01M3 19h.01\"/>",
    "image": "<rect x=\"3\" y=\"3\" width=\"18\" height=\"18\" rx=\"3\"/><circle cx=\"8\" cy=\"8\" r=\"1\"/><path d=\"m3 17 6-6 4 4 3-3 5 5\"/>",
    "users": "<circle cx=\"9\" cy=\"8\" r=\"3\"/><path d=\"M3 21v-3a6 6 0 0 1 12 0v3M16 5a3 3 0 0 1 0 6m2 4a5 5 0 0 1 3 6\"/>",
    "chart": "<path d=\"M3 3v18h18M8 16v-4m5 4V7m5 9V4\"/>",
    "plus": "<path d=\"M12 5v14M5 12h14\"/>",
    "arrow": "<path d=\"M5 12h14m-5-5 5 5-5 5\"/>",
    "down": "<path d=\"m7 10 5 5 5-5\"/>",
    "edit": "<path d=\"m16 3 5 5-12 12-6 1 1-6L16 3ZM13 6l5 5\"/>",
    "trash": "<path d=\"M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7\"/>",
    "eye": "<path d=\"M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z\"/><circle cx=\"12\" cy=\"12\" r=\"3\"/>",
    "download": "<path d=\"M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5\"/>",
    "print": "<path d=\"M6 8V3h12v5M6 17H3V8h18v9h-3M6 14h12v8H6v-8ZM17 11h.01\"/>",
    "logout": "<path d=\"M9 3H3v18h6M10 12h11m-4-4 4 4-4 4\"/>",
    "clock": "<circle cx=\"12\" cy=\"12\" r=\"9\"/><path d=\"M12 7v5l3 2\"/>",
    "check": "<path d=\"m5 12 4 4L19 6\"/>",
    "pin": "<path d=\"M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z\"/><circle cx=\"12\" cy=\"10\" r=\"2\"/>",
    "menu": "<path d=\"M3 6h18M3 12h18M3 18h18\"/>",
    "lock": "<rect x=\"4\" y=\"10\" width=\"16\" height=\"12\" rx=\"2\"/><path d=\"M8 10V6a4 4 0 0 1 8 0v4M12 15v3\"/>",
    "info": "<circle cx=\"12\" cy=\"12\" r=\"9\"/><path d=\"M12 11v6M12 7h.01\"/>",
    "filter": "<path d=\"M3 4h18l-7 8v7l-4 2v-9L3 4Z\"/>"
};

export function icon(name, size = 20) {
    const wrapper = document.createElement('template');
    // Nội dung SVG chỉ lấy từ danh sách hằng số ở trên, không lấy từ người dùng.
    wrapper.innerHTML = `<svg width="${size}" height="${size}" viewBox="0 0 24 24"
        fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">${paths[name] || paths.file}</svg>`;
    return wrapper.content.firstElementChild;
}

export function mountIcons(root = document) {
    root.querySelectorAll('[data-icon]').forEach((element) => {
        element.replaceWith(icon(element.dataset.icon, Number(element.dataset.size) || 20));
    });
}
