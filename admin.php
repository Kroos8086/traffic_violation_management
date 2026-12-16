<?php
require __DIR__ . '/config.php';
if (!is_admin()) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Điều hành hồ sơ vi phạm</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 rx=%2220%22 fill=%22%23f4a928%22/><text x=%2250%22 y=%2265%22 text-anchor=%22middle%22 font-size=%2250%22 font-family=%22Arial%22 font-weight=%22bold%22>AT</text></svg>">
    <link rel="stylesheet" href="style.css">
</head>
<body data-page="admin" class="admin-body">
<header class="admin-header">
    <a class="brand" href="admin.php"><span class="brand-mark">AT</span><span>TRUNG TÂM ĐIỀU HÀNH<small>Quản lý hồ sơ vi phạm</small></span></a>
    <nav><span class="system-online"><i></i> Hệ thống ổn định</span><a href="index.php" target="_blank">Mở trang tra cứu ↗</a><span class="admin-user"><b>A</b> admin</span><button class="btn ghost" id="logout-btn">Đăng xuất</button></nav>
</header>

<main class="admin-main">
    <div class="admin-title">
        <div class="admin-title-copy"><span class="eyebrow">TRUNG TÂM ĐIỀU HÀNH · 2026</span><h1>Hồ sơ vi phạm</h1><p>Theo dõi, cập nhật và xử lý hồ sơ tập trung trên một không gian làm việc.</p><div class="quick-meta"><span><i class="green"></i>Dữ liệu trực tuyến</span><span>Hôm nay · <?= date('d/m/Y') ?></span></div></div>
        <div class="admin-title-visual" aria-hidden="true"><div class="radar-ring r1"></div><div class="radar-ring r2"></div><div class="radar-core"></div><span>LIVE<br><b>DATA</b></span></div>
        <button class="btn accent" id="add-btn">＋ Thêm hồ sơ mới</button>
    </div>

    <section class="stats-grid">
        <article><span class="stat-icon amber">▤</span><div><b id="st-total">–</b><small>Tổng hồ sơ</small></div></article>
        <article><span class="stat-icon gray">◷</span><div><b id="st-pending">–</b><small>Chờ xử lý</small></div></article>
        <article><span class="stat-icon blue">↻</span><div><b id="st-processing">–</b><small>Đang xử lý</small></div></article>
        <article><span class="stat-icon green">✓</span><div><b id="st-resolved">–</b><small>Đã hoàn tất</small></div></article>
        <article><span class="stat-icon red">₫</span><div><b id="st-amount">–</b><small>Tiền phạt chưa nộp</small></div></article>
    </section>

    <section class="admin-card">
        <div class="card-toolbar">
            <div><h2>Danh sách hồ sơ <small id="row-count"></small></h2><p>Quản lý thông tin và tiến độ xử lý từng hồ sơ.</p></div>
            <form id="filter-form" class="filter-form">
                <input id="filter-keyword" placeholder="Biển số, mã hồ sơ, chủ xe..." autocomplete="off">
                <select id="filter-status"><option value="">Tất cả trạng thái</option><option value="pending">Chờ xử lý</option><option value="processing">Đang xử lý</option><option value="resolved">Đã hoàn tất</option></select>
                <button class="btn dark" type="submit">Lọc dữ liệu</button>
            </form>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead><tr><th>Mã hồ sơ</th><th>Phương tiện</th><th>Chủ phương tiện</th><th>Lỗi vi phạm</th><th>Thời gian</th><th>Tiền phạt</th><th>Xử lý</th><th>Thao tác</th></tr></thead>
                <tbody id="rows"><tr><td colspan="8" class="empty">Đang tải...</td></tr></tbody>
            </table>
        </div>
    </section>
</main>

<!-- Modal CRUD hồ sơ -->
<div class="modal-backdrop" id="record-modal" hidden>
    <form class="modal large" id="record-form" novalidate>
        <div class="modal-head"><div><span class="eyebrow">HỒ SƠ VI PHẠM</span><h2 id="record-modal-title">Thêm hồ sơ mới</h2></div><button type="button" class="icon-close" data-close="record-modal">×</button></div>
        <input type="hidden" name="id">
        <div class="form-grid">
            <label>Mã hồ sơ<input name="record_code" maxlength="30" placeholder="VD: HS-2026-007"></label>
            <label>Biển số<input name="license_plate" maxlength="20" placeholder="VD: 30A-123.45"></label>
            <label>Chủ phương tiện<input name="owner_name" maxlength="120"></label>
            <label>Loại xe<select name="vehicle_type"><option value="car">Ô tô</option><option value="motorbike">Xe máy</option></select></label>
            <label>Lỗi vi phạm<select name="violation_type_id"></select></label>
            <label>Tiền phạt (đ)<input name="fine_amount" type="number" min="0" step="1000"></label>
            <label>Thời gian vi phạm<input name="occurred_at" type="datetime-local"></label>
            <label>Trạng thái nộp phạt<select name="payment_status"><option value="unpaid">Chưa nộp</option><option value="paid">Đã nộp</option></select></label>
            <label class="full">Địa điểm<input name="location" maxlength="255"></label>
            <label class="full">Ghi chú<input name="note" maxlength="255"></label>
        </div>
        <div class="alert error" id="record-error" hidden></div>
        <div class="modal-actions"><button class="btn light" type="button" data-close="record-modal">Hủy</button><button class="btn accent" id="record-save" type="submit">Lưu hồ sơ</button></div>
    </form>
</div>

<!-- Modal nghiệp vụ xử lý -->
<div class="modal-backdrop" id="process-modal" hidden>
    <form class="modal" id="process-form" novalidate>
        <div class="modal-head"><div><span class="eyebrow">XỬ LÝ VI PHẠM</span><h2>Cập nhật tiến độ hồ sơ</h2><p id="process-summary"></p></div><button type="button" class="icon-close" data-close="process-modal">×</button></div>
        <input type="hidden" name="id">
        <div class="form-grid one">
            <label>Trạng thái xử lý<select name="processing_status"><option value="pending">Chờ xử lý</option><option value="processing">Đang xử lý</option><option value="resolved">Đã hoàn tất</option></select></label>
            <label>Cán bộ phụ trách<input name="handler_name" maxlength="120" placeholder="Họ tên cán bộ"></label>
            <label>Kết quả / nội dung xử lý<textarea name="resolution" maxlength="255" rows="4" placeholder="Nhập biện pháp hoặc kết quả xử lý"></textarea></label>
            <label>Trạng thái nộp phạt<select name="payment_status"><option value="unpaid">Chưa nộp</option><option value="paid">Đã nộp</option></select></label>
        </div>
        <div class="alert error" id="process-error" hidden></div>
        <div class="modal-actions"><button class="btn light" type="button" data-close="process-modal">Hủy</button><button class="btn accent" id="process-save" type="submit">Cập nhật xử lý</button></div>
    </form>
</div>

<script src="app.js"></script>
</body>
</html>
