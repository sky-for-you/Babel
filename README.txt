# Hệ thống Quản lý Thư viện (Library Management System)

Babel là một Website quản lý thư viện giúp tự động hóa việc quản lý sách, độc giả và nghiệp vụ mượn/trả sách, dành cho các thủ thư và quản trị viên thư viện trường học/tổ chức.

## Tính năng chính
- Quản lý sách: Thêm/sửa/xóa sách với ảnh bìa, danh mục, tác giả, nhà xuất bản; hỗ trợ sách "Tự xuất bản" (không có NXB riêng)
- Quản lý độc giả: Hồ sơ đầy đủ, trạng thái hoạt động, xem lịch sử mượn sách
- Nghiệp vụ mượn sách: Lập phiếu mượn nhiều sách cùng lúc, kiểm tra tồn kho tự động, tự động tính hạn trả +14 ngày
- Nghiệp vụ trả sách: Trả toàn phần hoặc một phần, ghi nhận tình trạng sách (Tốt/Hư hỏng/Mất), cảnh báo quá hạn
- Dashboard thống kê: Biểu đồ lượt mượn 6 tháng, top 5 sách mượn nhiều, danh sách phiếu quá hạn
- Phân quyền: Admin (toàn quyền) và Thủ thư (nghiệp vụ thư viện)
- Liên kết thông minh: Click tên tác giả/danh mục/NXB để xem các sách liên quan

## Yêu cầu
- PHP>= 8.2 (khuyến nghị 8.4) với các extension: `openssl`, `pdo`, `mbstring`, `sqlsrv`, `pdo_sqlsrv`
- Composer** >= 2.x
- Node.js** >= 18 và NPM
- Microsoft SQL Server>= 2019 (hoặc SQL Server Express)
- Web Server: Laragon / XAMPP / Nginx (khuyến nghị Laragon)

## Cài đặt và chạy
```bash
# Clone dự án
git clone https://github.com/{username}/QuanLyThuVien.git
cd QuanLyThuVien

# Cài dependencies
composer install
npm install

# Cấu hình môi trường
cp .env.example .env
php artisan key:generate
# Sửa file .env: DB_CONNECTION=sqlsrv, DB_DATABASE=QuanLyThuVien, DB_USERNAME, DB_PASSWORD

# Tạo database (chạy script SQL trong SSMS) hoặc dùng migration
php artisan migrate
php artisan db:seed

# Tạo symlink cho ảnh bìa
php artisan storage:link

# Build frontend
npm run build

# Chạy ứng dụng
php artisan serve