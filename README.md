# Ứng dụng Web Bookstore PHP (Repo: de03)

## 1. Cách chạy Local (với Docker)
Yêu cầu máy đã cài đặt **Docker Desktop**:
```bash
docker compose up -d --build
```
- Truy cập ứng dụng trên trình duyệt: `http://localhost:8000`
- Dữ liệu MySQL được tự động khởi tạo từ `database/bookstore.sql` và lưu bền vững qua Named Volume `bookstore_db_data`.
- Tắt hệ thống: `docker compose down`

## 2. Cách phân phối Docker Image (Docker Hub)
```bash
docker build -t nguyendangquang17/bookstore:1.0 .
docker push nguyendangquang17/bookstore:1.0
docker pull nguyendangquang17/bookstore:1.0
```

## 3. Cách Deploy tự động bằng CI/CD (GitHub Actions)
1. Import file `database/bookstore.sql` vào MySQL (`phpMyAdmin`) trên hosting.
2. Cấu hình 4 Repository Secrets trên GitHub (`Settings -> Secrets and variables -> Actions`):
   - `FTP_SERVER`: địa chỉ FTP hosting
   - `FTP_USERNAME`: tài khoản FTP / MySQL
   - `FTP_PASSWORD`: mật khẩu FTP / MySQL
   - `FTP_SERVER_DIR`: `/htdocs/`
3. Mỗi khi push code lên nhánh `main` (hoặc khi Pull Request từ nhánh `feature/*` được merge vào `main`), GitHub Actions tự động kích hoạt workflow và deploy lên hosting.
