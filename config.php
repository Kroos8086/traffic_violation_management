<?php
// Cấu hình chung và các hàm dùng chung cho toàn bộ project.

date_default_timezone_set('Asia/Ho_Chi_Minh');
if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_start();
}

const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'traffic_violation_management';
const DB_USER = 'root';
const DB_PASS = '';

// Tài khoản dùng thử: admin / admin123
const ADMIN_USER = 'admin';
const ADMIN_PASS_HASH = '$2y$10$M47FvoTuPpLFuldKs966JOv7mtfJlicU42/8Dmmj3/nfg.726FYSq';

// Biểu thức chuẩn hóa biển số; bảng records phải có bí danh r.
const PLATE_SQL = "UPPER(REPLACE(REPLACE(REPLACE(r.license_plate,'-',''),'.',''),' ',''))";

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

function normalize_plate(string $value): string
{
    return mb_strtoupper(preg_replace('/[\s.\-]+/u', '', $value));
}

function is_admin(): bool
{
    return !empty($_SESSION['admin']);
}

function json_out(array $payload, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}
