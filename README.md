# Hệ thống quản lý hồ sơ vi phạm giao thông

Project PHP thuần + MySQL + HTML/CSS/JavaScript thuần. Cấu trúc và cách chạy tương đồng với project `abridged_traffic_violation`, nhưng giao diện và nghiệp vụ quản trị đã được thiết kế lại.

## Chức năng

- Khách tra cứu theo biển số hoặc mã hồ sơ.
- Xem trạng thái xử lý, trạng thái nộp phạt và mức phạt tham khảo.
- Admin xem thống kê, tìm kiếm và lọc hồ sơ.
- Admin thêm, sửa, xóa hồ sơ vi phạm.
- Nghiệp vụ **Xử lý vi phạm** riêng: phân công cán bộ, cập nhật tiến độ, kết quả và trạng thái nộp phạt.
- Footer có thông tin liên hệ và Google Maps.

## Cấu trúc file

| File | Vai trò |
|---|---|
| `index.php` | Trang tra cứu công khai |
| `login.php` | Đăng nhập quản trị |
| `admin.php` | Dashboard quản lý và xử lý hồ sơ |
| `api.php` | API JSON cho toàn bộ thao tác |
| `config.php` | Cấu hình database, session và hàm dùng chung |
| `app.js` | Gọi API, bắt sự kiện, cập nhật giao diện |
| `style.css` | Toàn bộ giao diện responsive |
| `database.sql` | Cấu trúc database và dữ liệu mẫu |

## Cài đặt và chạy

1. Start MySQL trong XAMPP.
2. Import `database.sql` bằng phpMyAdmin hoặc chạy tại thư mục project:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "source database.sql"
```

3. Khởi động PHP:

```powershell
C:\xampp\php\php.exe -S localhost:8001
```

4. Mở `http://localhost:8001`.

Tài khoản quản trị: `admin` / `admin123`.

Biển số dùng thử: `30A-123.45`. Mã hồ sơ dùng thử: `HS-2026-001`.
