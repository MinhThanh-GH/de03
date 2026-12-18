# Bookstore · Đề 04, repo de03

Ứng dụng PHP dựa trên lab01/vi_du_05/bookstore. Trang chủ truy vấn bảng sach bằng PDO, hiển thị mã, tên, ảnh và giá. Dữ liệu gồm 25 sách cùng loại và nhà xuất bản từ lab. Không đưa tài khoản hoặc hóa đơn mẫu lên GitHub.

## Chạy local

- Mở Docker Desktop. Tại thư mục có Dockerfile, chạy `docker compose up -d --build --wait` rồi mở http://localhost:8082.
- Web dùng PHP 8.3 và Apache. MySQL 8.0 nạp database/bookstore.sql vào bookstore_vn lần đầu khi volume de03_bookstore_data còn trống. Dùng `docker compose down` để dừng và giữ dữ liệu.
- Nếu dùng WAMP, chép repo vào www/de03, tạo database bookstore_vn (utf8mb4), import database/bookstore.sql và mở http://localhost/de03/bookstore/. Mặc định MySQL localhost, root, mật khẩu trống. Dùng biến môi trường DB_HOST, DB_USER, DB_PASSWORD, DB_NAME và DB_PORT để đổi kết nối.
- Image riêng có thể chạy với `docker build -t de03php:local .` và `docker run --rm -p 127.0.0.1:8083:80 de03php:local`. Mở http://localhost:8083. Chế độ này dùng SQLite trong bộ nhớ, tạo lại danh mục từ SQL mỗi yêu cầu và chỉ dùng để xem.

## Deploy

Tạo Render Web Service từ repo de03, nhánh main, runtime Docker, cổng 80, tắt Auto-Deploy. Lưu Deploy Hook vào GitHub Actions secret RENDER_DEPLOY_HOOK_URL. Push main hoặc merge PR để Actions kiểm tra PHP, SQLite, cấu hình Compose và gọi Render. PR chỉ chạy kiểm thử. Nếu thiếu secret, bước gọi Render được bỏ qua và có cảnh báo. Kiểm tra Events và URL Render sau khi triển khai. Render chạy image riêng, không kết nối MySQL trên máy cá nhân.
