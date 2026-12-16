-- Khởi tạo cơ sở dữ liệu và dữ liệu mẫu cho hệ thống quản lý hồ sơ vi phạm.
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS traffic_violation_management;
CREATE DATABASE traffic_violation_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE traffic_violation_management;

CREATE TABLE violation_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    default_fine DECIMAL(12,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE violation_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    record_code VARCHAR(30) NOT NULL UNIQUE,
    license_plate VARCHAR(20) NOT NULL,
    owner_name VARCHAR(120) NOT NULL,
    vehicle_type ENUM('car','motorbike') NOT NULL,
    violation_type_id INT NOT NULL,
    occurred_at DATETIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    fine_amount DECIMAL(12,0) NOT NULL,
    payment_status ENUM('unpaid','paid') NOT NULL DEFAULT 'unpaid',
    processing_status ENUM('pending','processing','resolved') NOT NULL DEFAULT 'pending',
    handler_name VARCHAR(120) NULL,
    resolution VARCHAR(255) NULL,
    processed_at DATETIME NULL,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_records_type FOREIGN KEY (violation_type_id)
        REFERENCES violation_types(id) ON DELETE RESTRICT,
    INDEX idx_records_plate (license_plate),
    INDEX idx_records_status (processing_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO violation_types (id, name, default_fine) VALUES
(1, 'Vượt đèn đỏ', 4000000),
(2, 'Chạy quá tốc độ 10–20 km/h', 4000000),
(3, 'Không đội mũ bảo hiểm', 400000),
(4, 'Đi sai làn đường', 800000),
(5, 'Dừng đỗ sai quy định', 800000),
(6, 'Không có giấy phép lái xe', 6000000),
(7, 'Vi phạm nồng độ cồn', 8000000);

INSERT INTO violation_records
(record_code, license_plate, owner_name, vehicle_type, violation_type_id, occurred_at, location,
 fine_amount, payment_status, processing_status, handler_name, resolution, processed_at, note) VALUES
('HS-2026-001', '30A-123.45', 'Nguyễn Văn Minh', 'car', 1, '2026-11-05 08:30:00', 'Láng Hạ - Thái Hà, Hà Nội', 4000000, 'unpaid', 'processing', 'Trần Quốc Anh', 'Đã gửi thông báo lần 1', NULL, 'Camera nút giao số 03'),
('HS-2026-002', '51B-334.45', 'Lê Thanh Hương', 'car', 4, '2026-11-02 17:00:00', 'Điện Biên Phủ, Quận 1, TP.HCM', 800000, 'paid', 'resolved', 'Phạm Minh Đức', 'Đã xác nhận hoàn tất nghĩa vụ', '2026-11-06 09:15:00', NULL),
('HS-2026-003', '29H1-567.89', 'Đỗ Hải Nam', 'motorbike', 3, '2026-10-28 07:15:00', 'Cầu Giấy, Hà Nội', 400000, 'unpaid', 'pending', NULL, NULL, NULL, 'Chờ đối chiếu chủ phương tiện'),
('HS-2026-004', '59X2-111.22', 'Vũ Ngọc Lan', 'motorbike', 6, '2026-10-05 21:30:00', 'Lê Văn Lương, Nhà Bè, TP.HCM', 6000000, 'unpaid', 'processing', 'Nguyễn Hoàng Long', 'Hẹn làm việc ngày 15/11/2026', NULL, 'Chưa xuất trình giấy tờ'),
('HS-2026-005', '43A-888.99', 'Trần Gia Bảo', 'car', 2, '2026-11-09 15:25:00', 'Cầu Rồng, Đà Nẵng', 4000000, 'unpaid', 'pending', NULL, NULL, NULL, NULL),
('HS-2026-006', '30A-123.45', 'Nguyễn Văn Minh', 'car', 5, '2026-09-12 19:45:00', 'Phố Huế, Hà Nội', 800000, 'paid', 'resolved', 'Trần Quốc Anh', 'Đã nộp phạt và đóng hồ sơ', '2026-09-20 10:00:00', NULL);
