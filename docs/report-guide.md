# Hướng dẫn đọc code và báo cáo

## Cách trình bày một chức năng

Đi theo thứ tự **HTML tạo nút → JavaScript bắt sự kiện → API nhận dữ liệu → PHP kiểm tra → SQL → kết quả về giao diện**. Chỉ mở các file liên quan đến chức năng đang trình bày.

## Thêm phương tiện

1. Mở `frontend/pages/admin/vehicles/list.html`: nút `id="add-vehicle"`, chữ “Thêm phương tiện” nằm ngay trong HTML.
2. Mở `frontend/pages/admin/vehicles/list.js`: `query('#add-vehicle')` tìm nút; `addEventListener('click', ...)` bắt thao tác; `location.assign(...)` mở `admin/vehicles/create`.
3. Mở `frontend/pages/admin/vehicles/form.html`: form có `resourceForm`, các ô `license_plate`, `vehicle_type`, `brand`, `color` và nút `save-record`.
4. `frontend/pages/admin/vehicles/form.js` gọi `initResourceForm()` trong `frontend/assets/js/form-page.js`. Đây là hàm dùng chung gắn nút Lưu và hỗ trợ Enter.
5. Trong `form-page.js`, `post('api/save', new FormData(form))` gom dữ liệu và gửi API.
6. Trong `frontend/assets/js/api.js`, `post()` gọi `request()`; `request()` dùng `fetch()` gửi POST kèm mã CSRF.
7. `backend/app/controllers/api-controller.php`, nhánh `case 'api/save'`, kiểm tra đăng nhập, POST và CSRF; đọc `$_POST`; gọi `save_resource()`.
8. `backend/app/services/save-service.php` chọn `validate_vehicles()` trong `backend/app/validation/vehicles.php`.
9. Validator chuẩn hóa biển số, kiểm tra bắt buộc, độ dài và loại xe. Có lỗi thì trả lỗi cho form.
10. Service tạo câu INSERT vào `vehicles`; `backend/app/core/database.php` thực thi bằng `prepare()` và `execute()`.
11. API trả JSON có `redirect: "admin/vehicles"`. JavaScript chuyển về danh sách.

Nói gọn: “Em tạo nút trong HTML, bắt click để mở form. Khi lưu, JavaScript gửi FormData qua API. PHP kiểm tra dữ liệu rồi INSERT vào bảng vehicles, trả kết quả để quay về danh sách.”

## Thêm hồ sơ vi phạm

1. Nút Thêm ở `frontend/pages/admin/dashboard.html` / `dashboard.js`, hoặc `frontend/pages/admin/violations/list.html` / `list.js`.
2. Form: `frontend/pages/admin/violations/form.html`.
3. `violations/form.js` điền danh sách xe, loại lỗi và bật gợi ý tiền phạt.
4. Khi đổi loại lỗi, `initFineReference()` trong `form-page.js` gọi GET `api/fine?id=...`. Tiền tham khảo được điền vào form, vẫn cho sửa.
5. Nút Lưu dùng POST `api/save`, giống các form khác.
6. `backend/app/validation/violations.php` kiểm tra xe/lỗi tồn tại, ngày giờ, tiền phạt, trạng thái, tọa độ. Người tạo lấy từ `$_SESSION['user_id']`.
7. `save-service.php` xử lý ảnh qua `image-service.php`, INSERT hồ sơ vào `violations`, rồi INSERT từng ảnh vào `violation_evidence`.
8. Hồ sơ và bản ghi ảnh được lưu trong transaction; lỗi thì rollback và dọn file vừa tải.
9. Thành công mở `admin/ho-so/{id}`, dùng `frontend/pages/admin/violations/detail.html` và `detail.js`.

## Sửa và xóa

- Sửa: nút ở `row.html`, sự kiện/đường dẫn được điền bởi `table-renderer.js`. Mở `admin/{resource}/{id}/edit`; form được điền dữ liệu cũ. Cùng API lưu nhưng có ID thì dùng UPDATE.
- Xóa: nút ở `row.html` mở hộp xác nhận. Nút `confirm-delete` trong layout quản trị gọi POST `api/delete`.
- `delete-service.php` kiểm tra ràng buộc trước khi DELETE. Xóa hồ sơ dọn ảnh; không xóa dữ liệu đang được hồ sơ tham chiếu.
- Không tự xóa/khóa tài khoản đang đăng nhập và phải giữ ít nhất một admin hoạt động.

## Tra cứu

`frontend/pages/public/lookup.html` tạo form → `lookup.js` bắt submit → GET `api/lookup` → `api-controller.php` chuẩn hóa biển số → `repositories/violations.php` truy vấn → JSON → `table-renderer.js` hiển thị bảng.

Lọc và phân trang gọi lại API, không tải lại toàn trang. Không gửi dữ liệu nội bộ của người tạo hồ sơ cho khách.

## Báo cáo, thống kê

- Tổng quan: `frontend/pages/admin/dashboard.js` → GET `api/statistics` → `repositories/statistics.php` → cập nhật số liệu và Chart.js.
- Báo cáo: `frontend/pages/admin/reports.html` / `reports.js`; bộ lọc gửi GET và tải báo cáo theo điều kiện.
- CSV: GET `admin/bao-cao/csv` → `controllers/report-controller.php` xuất file.
- Bản in: `admin/bao-cao/in` giữ cùng bộ lọc; nút In gọi `window.print()`.

## Những điểm cần phân biệt

- URL như `admin/vehicles/create` là địa chỉ trang; không phải đường dẫn file HTML.
- `routes.php` chọn loại trang. `page-controller.php` chuẩn bị dữ liệu. `frontend/app.js` ghép layout và trang tương ứng.
- `resource` xác định một trong 5 danh mục. `backend/config/resources.php` giới hạn danh mục và tên bảng; tên bảng không lấy tùy ý từ người dùng.
- ID trống là thêm mới; có ID là sửa.
- Các trang có HTML/JS riêng; phần gửi API, lỗi form và phân trang được dùng chung để tránh lặp code.
- Bootstrap dựng giao diện, modal và collapse. PHP xử lý nghiệp vụ và database.
