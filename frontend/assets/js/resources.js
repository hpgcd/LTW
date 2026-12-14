// Metadata hiển thị của 5 danh mục. Tên bảng và SQL chỉ nằm ở backend PHP.
export const resources = {
    violations: {
        title: 'Hồ sơ vi phạm',
        singular: 'hồ sơ vi phạm',
        icon: 'file',
        description: 'Theo dõi, cập nhật và xử lý hồ sơ vi phạm giao thông.',
        rowTemplate: 'rowViolations',
        columns: ['Mã', 'Phương tiện', 'Vi phạm & địa điểm', 'Thời gian', 'Tiền phạt', 'Trạng thái']
    },
    vehicles: {
        title: 'Phương tiện',
        singular: 'phương tiện',
        icon: 'car',
        description: 'Quản lý thông tin các phương tiện trong hệ thống.',
        rowTemplate: 'rowVehicles',
        columns: ['Mã', 'Biển số', 'Loại xe', 'Hãng xe', 'Màu sắc']
    },
    types: {
        title: 'Loại vi phạm',
        singular: 'loại vi phạm',
        icon: 'list',
        description: 'Danh mục lỗi và mức phạt tham khảo.',
        rowTemplate: 'rowTypes',
        columns: ['Mã', 'Mã lỗi', 'Tên vi phạm', 'Mức phạt tham khảo']
    },
    evidence: {
        title: 'Ảnh bằng chứng',
        singular: 'ảnh bằng chứng',
        icon: 'image',
        description: 'Lưu trữ hình ảnh minh chứng gắn với từng hồ sơ.',
        rowTemplate: 'rowEvidence',
        columns: ['Mã', 'Ảnh bằng chứng', 'Hồ sơ', 'Thời gian tải lên']
    },
    users: {
        title: 'Tài khoản admin',
        singular: 'tài khoản',
        icon: 'users',
        description: 'Quản lý tài khoản truy cập trang quản trị.',
        rowTemplate: 'rowUsers',
        columns: ['Mã', 'Tài khoản', 'Họ tên', 'Vai trò', 'Hoạt động']
    }
};
