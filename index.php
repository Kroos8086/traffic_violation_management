<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tra cứu hồ sơ vi phạm giao thông</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 rx=%2220%22 fill=%22%23f4a928%22/><text x=%2250%22 y=%2265%22 text-anchor=%22middle%22 font-size=%2250%22 font-family=%22Arial%22 font-weight=%22bold%22>AT</text></svg>">
    <link rel="stylesheet" href="style.css">
</head>
<body data-page="home" id="top">
<header class="site-header">
    <a class="brand" href="index.php"><span class="brand-mark">AT</span><span>AN TOÀN ĐƯỜNG BỘ<small>Hệ thống hồ sơ vi phạm</small></span></a>
    <nav>
        <a href="#top">Tra cứu</a>
        <a href="#quy-trinh">Quy trình</a>
        <a href="#muc-phat">Mức phạt</a>
        <a href="#lien-he">Liên hệ</a>
        <a class="nav-login" href="login.php">Cán bộ đăng nhập</a>
    </nav>
</header>

<div class="notice-bar"><span class="live-dot"></span><b>Cổng tra cứu trực tuyến</b><span>Thông tin hồ sơ được trình bày theo tiến độ xử lý</span><a href="#quy-trinh">Xem quy trình →</a></div>

<main>
    <section class="hero-new">
        <div class="hero-copy">
            <span class="eyebrow">TRA CỨU MINH BẠCH · XỬ LÝ THUẬN TIỆN</span>
            <h1>Kiểm tra hồ sơ<br><em>vi phạm giao thông</em></h1>
            <p>Tra cứu tình trạng xử lý và nghĩa vụ nộp phạt của phương tiện bằng biển số hoặc mã hồ sơ.</p>
            <div class="hero-benefits"><span>✓ Không cần tài khoản</span><span>✓ Kết quả tức thời</span><span>✓ Theo dõi tiến độ</span></div>
            <form class="lookup-form" id="search-form">
                <div class="lookup-tabs">
                    <label><input type="radio" name="mode" value="plate" checked> Biển số xe</label>
                    <label><input type="radio" name="mode" value="code"> Mã hồ sơ</label>
                </div>
                <div class="lookup-row">
                    <input id="search-input" placeholder="Ví dụ: 30A-123.45" autocomplete="off" autofocus>
                    <button class="btn accent" type="submit">Tra cứu ngay</button>
                </div>
                <small>Không phân biệt chữ hoa, chữ thường; có thể bỏ dấu chấm và gạch ngang.</small>
            </form>
        </div>
        <div class="hero-panel" aria-hidden="true">
            <div class="visual-glow"></div>
            <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
            <div class="command-card">
                <div class="command-head"><span><i></i> TRẠNG THÁI HỒ SƠ</span><b>•••</b></div>
                <div class="mini-record"><span class="mini-icon">01</span><div><small>Mã hồ sơ</small><b>HS-2026-001</b></div><em>Đang xử lý</em></div>
                <div class="mini-progress"><i></i><i></i><i></i></div>
                <div class="command-stats"><div><small>Biển số</small><b>30A-123.45</b></div><div><small>Mức phạt</small><b>4.000.000 đ</b></div></div>
            </div>
            <div class="floating-card floating-top"><span>✓</span><div><b>Đã xác thực</b><small>Thông tin hồ sơ</small></div></div>
            <div class="floating-card floating-bottom"><span>◷</span><div><b>24/7</b><small>Tra cứu trực tuyến</small></div></div>
            <div class="plate-demo">30A <strong>123.45</strong></div>
        </div>
    </section>

    <section class="result-section" id="result-box" hidden>
        <div class="section-heading"><div><span class="eyebrow">KẾT QUẢ</span><h2 id="result-title">Hồ sơ tìm thấy</h2></div></div>
        <div id="result-body"></div>
    </section>

    <section class="process-section" id="quy-trinh">
        <div class="section-heading centered"><span class="eyebrow">QUY TRÌNH ĐƠN GIẢN</span><h2>Ba bước xử lý hồ sơ</h2></div>
        <div class="process-grid">
            <article><span>01</span><h3>Tra cứu hồ sơ</h3><p>Nhập biển số hoặc mã hồ sơ để kiểm tra thông tin đã ghi nhận.</p></article>
            <article><span>02</span><h3>Đối chiếu thông tin</h3><p>Kiểm tra lỗi, thời gian, mức phạt và trạng thái xử lý của cán bộ.</p></article>
            <article><span>03</span><h3>Hoàn tất nghĩa vụ</h3><p>Liên hệ đơn vị xử lý và thực hiện nộp phạt theo hướng dẫn.</p></article>
        </div>
        <div class="insight-band">
            <div class="insight-copy"><span class="eyebrow">THEO DÕI XUYÊN SUỐT</span><h2>Mỗi hồ sơ, một tiến trình rõ ràng</h2><p>Từ lúc tiếp nhận đến khi hoàn tất, trạng thái hồ sơ được phân tách để người tra cứu dễ theo dõi.</p></div>
            <div class="workflow-demo">
                <div class="workflow-line"></div>
                <article class="done"><span>✓</span><div><b>Tiếp nhận</b><small>Hồ sơ đã được ghi nhận</small></div></article>
                <article class="active"><span>2</span><div><b>Đang xử lý</b><small>Cán bộ đang kiểm tra</small></div></article>
                <article><span>3</span><div><b>Hoàn tất</b><small>Cập nhật kết quả cuối</small></div></article>
            </div>
        </div>
    </section>

    <section class="fine-section" id="muc-phat">
        <div class="section-heading"><div><span class="eyebrow">THÔNG TIN THAM KHẢO</span><h2>Mức phạt phổ biến</h2></div><p>Mức thực tế phụ thuộc loại phương tiện và tình tiết vi phạm.</p></div>
        <div class="fine-list" id="types-body"><div class="empty">Đang tải dữ liệu...</div></div>
    </section>
</main>

<footer id="lien-he" class="site-footer">
    <div class="footer-info">
        <a class="brand" href="#top"><span class="brand-mark">AT</span><span>AN TOÀN ĐƯỜNG BỘ<small>Hệ thống hồ sơ vi phạm</small></span></a>
        <p><b>Trung tâm tiếp nhận và xử lý vi phạm giao thông</b></p>
        <p>📍 123 Trần Hưng Đạo, Hoàn Kiếm, Hà Nội</p>
        <p>☎ 1900 6868 · ✉ hotro@antoanduongbo.vn</p>
        <p>Thứ 2 – Thứ 6: 07:30 – 17:00</p>
    </div>
    <div class="footer-links"><h3>Liên kết</h3><a href="#top">Tra cứu</a><a href="#quy-trinh">Quy trình</a><a href="#muc-phat">Mức phạt</a><a href="login.php">Khu vực cán bộ</a></div>
    <div class="footer-map">
        <h3>Địa chỉ trên bản đồ</h3>
        <iframe title="Bản đồ Trung tâm An toàn Đường bộ" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=123%20Tr%E1%BA%A7n%20H%C6%B0ng%20%C4%90%E1%BA%A1o%2C%20Ho%C3%A0n%20Ki%E1%BA%BFm%2C%20H%C3%A0%20N%E1%BB%99i&output=embed"></iframe>
    </div>
    <div class="copyright">© 2026 Trung tâm An toàn Đường bộ. Thông tin phục vụ mục đích học tập.</div>
</footer>

<script src="app.js"></script>
</body>
</html>
