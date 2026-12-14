# Tra Cứu Giao Thông — BT3 Final

Bản mã nguồn tại **D:\LTWB3**. Frontend dùng HTML, CSS, JavaScript, Bootstrap 5 và Chart.js; backend dùng PHP thuần, PDO và CSDL MySQL/MariaDB của XAMPP. Không cần Node.js hoặc bước build để chạy web.

## Mở ứng dụng trên máy này

- Trang tra cứu: http://localhost/LTWB3/
- Trang quản trị: http://localhost/LTWB3/admin
- Admin: `admin` / `Admin@123456`
- CSDL riêng: `bt3_final_traffic`; cấu hình tại `backend/config/app.php`.


## Tìm code theo trang

| Giao diện | HTML và JavaScript |
|---|---|
| Tra cứu | `frontend/pages/public/lookup.html`, `lookup.js` |
| Hướng dẫn | `frontend/pages/public/guide.html` |
| Đăng nhập | `frontend/pages/public/login.html`, `login.js` |
| Chi tiết cho khách | `frontend/pages/public/detail.html`, `detail.js` |
| Tổng quan quản trị | `frontend/pages/admin/dashboard.html`, `dashboard.js` |
| Hồ sơ vi phạm | `frontend/pages/admin/violations/` |
| Phương tiện | `frontend/pages/admin/vehicles/` |
| Loại vi phạm | `frontend/pages/admin/types/` |
| Ảnh bằng chứng | `frontend/pages/admin/evidence/` |
| Tài khoản admin | `frontend/pages/admin/users/` |
| Báo cáo | `frontend/pages/admin/reports.html`, `reports.js` |
| Header/footer trang khách | `frontend/layouts/public.html` |
| Sidebar/layout quản trị | `frontend/layouts/admin.html` |

Trong mỗi thư mục quản lý:

- `list.html`: tiêu đề, nút Thêm, tìm kiếm và bộ lọc.
- `list.js`: khởi tạo danh sách và sự kiện nút Thêm.
- `form.html`: toàn bộ form thêm/sửa, các ô nhập và nút Lưu.
- `form.js`: chuẩn bị dữ liệu riêng cho form của trang.
- `row.html`: một dòng trong bảng.
- Riêng `violations/` có thêm `detail.html` và `detail.js`.

Các nút dùng `<button>`, ID ngắn như `add-vehicle`, `add-violation`, `save-record`. Chữ cố định nằm trực tiếp trong HTML. Thêm/sửa dùng chung một form của danh mục đó.

## Code dùng chung

| File/thư mục | Công việc |
|---|---|
| `frontend/app.js` | Lấy ngữ cảnh trang từ PHP, tải HTML và gọi JS tương ứng |
| `frontend/assets/app.css` | CSS của giao diện, giữ nguyên so với bản gốc |
| `frontend/assets/js/api.js` | `fetch()`, gửi GET/POST, đọc JSON |
| `frontend/assets/js/list-page.js` | Tìm kiếm, lọc, đặt lại, phân trang danh sách |
| `frontend/assets/js/form-page.js` | Nút Lưu, kiểm tra form, gửi dữ liệu và hiện lỗi |
| `frontend/assets/js/table-renderer.js` | Điền dữ liệu vào bảng, nút Sửa/Xóa và phân trang |
| `frontend/assets/js/dom.js` | Tìm phần tử, gán nội dung, chuyển trang, định dạng |
| `frontend/assets/js/common.js` | Xác nhận xóa, xem ảnh, in, đăng xuất, menu |
| `frontend/components/` | Bộ lọc, hộp thoại và mẫu HTML dùng chung |
| `backend/app/routes.php` | URL ứng với trang nào |
| `backend/app/controllers/` | Nhận yêu cầu API, cung cấp dữ liệu trang, xuất CSV |
| `backend/app/validation/` | Kiểm tra dữ liệu riêng cho từng danh mục |
| `backend/app/services/` | Lưu, xóa, đăng nhập, tải ảnh |
| `backend/app/repositories/` | Các câu SELECT cho danh sách, tra cứu và thống kê |
| `backend/app/core/` | PDO, session, CSRF, JSON, tiện ích kiểm tra/định dạng |
| `backend/config/` | Cấu hình ứng dụng và danh mục được phép quản lý |

## Cài từ GitHub

1. Tải bằng **Code → Download ZIP** hoặc chạy `git clone https://github.com/hpgcd/LTW.git`.
2. Đặt thư mục chứa trực tiếp `setup.php` vào `htdocs` của XAMPP. Tên thư mục mặc định là `LTW-main` khi tải ZIP hoặc `LTW` khi clone.
3. Bật **Apache** và **MySQL** trong XAMPP có PHP 8.1 trở lên. Mở `http://localhost/LTW-main/setup.php` nếu tải ZIP, hoặc `http://localhost/LTW/setup.php` nếu clone.
4. Bấm **Cài đặt** rồi **Mở trang tra cứu**. Vào `admin` bên dưới địa chỉ trang để đăng nhập với tài khoản mẫu `admin` / `Admin@123456`.

Setup tạo CSDL từ bản dữ liệu đi kèm. Bản mẫu có 2 tài khoản, 12 phương tiện, 6 loại vi phạm, 42 hồ sơ và 8 ảnh bằng chứng. Chạy setup lại sẽ giữ dữ liệu hiện có.

Cấu hình mặc định dùng MySQL cổng 3306, tài khoản `root` và mật khẩu trống. Nếu máy có thông số khác, sửa `backend/config/app.php`. Apache của XAMPP cần bật `mod_rewrite` và cho phép đọc `.htaccess` trong `htdocs`.

Font Be Vietnam Pro, Bootstrap, Chart.js và ảnh bằng chứng có sẵn trong repo. Google Maps và Facebook cần Internet để hiển thị.

[Hướng dẫn báo cáo theo code](docs/report-guide.md).
