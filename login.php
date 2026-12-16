<?php
require __DIR__ . '/config.php';
if (is_admin()) {
    header('Location: admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập cán bộ xử lý</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 rx=%2220%22 fill=%22%23f4a928%22/><text x=%2250%22 y=%2265%22 text-anchor=%22middle%22 font-size=%2250%22 font-family=%22Arial%22 font-weight=%22bold%22>AT</text></svg>">
    <link rel="stylesheet" href="style.css">
</head>
<body data-page="login">
<header class="site-header">
    <a class="brand" href="index.php"><span class="brand-mark">AT</span><span>AN TOÀN ĐƯỜNG BỘ<small>Hệ thống hồ sơ vi phạm</small></span></a>
    <nav><a href="index.php">← Về trang tra cứu</a></nav>
</header>

<main class="login-main">
    <section class="login-visual">
        <span class="eyebrow">CỔNG NGHIỆP VỤ</span>
        <h1>Quản lý hồ sơ rõ ràng.<br>Xử lý vi phạm nhất quán.</h1>
        <p>Khu vực dành riêng cho cán bộ tiếp nhận và xử lý hồ sơ vi phạm giao thông.</p>
        <div class="login-points"><span>✓ Theo dõi trạng thái</span><span>✓ Quản lý hồ sơ</span><span>✓ Tổng hợp tiền phạt</span></div>
        <div class="login-preview" aria-hidden="true"><div><span>HS</span><p><small>Hồ sơ đang xử lý</small><b>02 hồ sơ</b></p></div><i></i><i></i><i></i></div>
    </section>
    <form class="login-card" id="login-form">
        <span class="eyebrow">ĐĂNG NHẬP HỆ THỐNG</span>
        <h2>Chào mừng trở lại</h2>
        <p class="muted">Sử dụng tài khoản quản trị được cấp.</p>
        <label for="username">Tên đăng nhập</label>
        <input id="username" autocomplete="username" required autofocus placeholder="Nhập tên đăng nhập">
        <label for="password">Mật khẩu</label>
        <input id="password" type="password" autocomplete="current-password" required placeholder="Nhập mật khẩu">
        <div class="alert error" id="login-error" hidden></div>
        <button class="btn primary wide" type="submit">Đăng nhập</button>
    </form>
</main>

<footer class="simple-footer">© 2026 Trung tâm An toàn Đường bộ</footer>
<script src="app.js"></script>
</body>
</html>
