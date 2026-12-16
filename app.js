// JavaScript dùng chung; chọn chức năng theo body[data-page].

async function api(action, { method = 'GET', params = {}, body = null } = {}) {
    const query = new URLSearchParams({ action, ...params });
    const options = { method, headers: {} };
    if (body !== null) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(body);
    }
    try {
        const response = await fetch('api.php?' + query, options);
        const result = await response.json().catch(() => ({ ok: false, error: 'Phản hồi máy chủ không hợp lệ' }));
        if (response.status === 401 && document.body.dataset.page === 'admin') location.href = 'login.php';
        return { ...result, status: response.status };
    } catch (_) {
        return { ok: false, error: 'Không thể kết nối tới máy chủ', status: 0 };
    }
}

function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]));
}

function money(value) { return Number(value).toLocaleString('vi-VN') + ' đ'; }

function dateTime(value) {
    if (!value) return '—';
    const [date, time = ''] = String(value).split(' ');
    const [year, month, day] = date.split('-');
    return `${day}/${month}/${year} ${time.slice(0, 5)}`;
}

function vehicle(value) { return value === 'motorbike' ? 'Xe máy' : 'Ô tô'; }

const processingLabels = { pending: 'Chờ xử lý', processing: 'Đang xử lý', resolved: 'Đã hoàn tất' };

function processingTag(value) {
    return `<span class="status ${esc(value)}">${processingLabels[value] || 'Không xác định'}</span>`;
}

function paymentTag(value) {
    return value === 'paid' ? '<span class="payment paid">Đã nộp</span>' : '<span class="payment unpaid">Chưa nộp</span>';
}

function toast(message, error = false) {
    const element = document.createElement('div');
    element.className = 'toast' + (error ? ' error' : '');
    element.textContent = message;
    document.body.appendChild(element);
    setTimeout(() => element.remove(), 3000);
}

function nowLocal() {
    const date = new Date();
    date.setMinutes(date.getMinutes() - date.getTimezoneOffset());
    return date.toISOString().slice(0, 16);
}

function initHome() {
    const form = document.getElementById('search-form');
    const input = document.getElementById('search-input');
    const resultBox = document.getElementById('result-box');
    const title = document.getElementById('result-title');
    const resultBody = document.getElementById('result-body');

    api('types').then(result => {
        const list = document.getElementById('types-body');
        if (!result.ok) {
            list.innerHTML = `<div class="empty">${esc(result.error)}</div>`;
            return;
        }
        list.innerHTML = result.data.map((type, index) => `<article>
            <span class="fine-index">${String(index + 1).padStart(2, '0')}</span>
            <h3>${esc(type.name)}</h3><b>${money(type.default_fine)}</b>
        </article>`).join('');
    });

    form.mode.forEach(radio => radio.addEventListener('change', () => {
        input.placeholder = radio.value === 'code' && radio.checked ? 'Ví dụ: HS-2026-001' : 'Ví dụ: 30A-123.45';
    }));

    form.addEventListener('submit', async event => {
        event.preventDefault();
        resultBox.hidden = false;
        if (!input.value.trim()) {
            title.textContent = 'Chưa có thông tin tra cứu';
            resultBody.innerHTML = '<div class="empty">Vui lòng nhập biển số hoặc mã hồ sơ.</div>';
            input.focus();
            return;
        }
        title.textContent = 'Đang tra cứu...';
        resultBody.innerHTML = '';
        const mode = new FormData(form).get('mode');
        const result = await api('search', { params: { mode, keyword: input.value } });
        if (!result.ok) {
            title.textContent = 'Không thể tra cứu';
            resultBody.innerHTML = `<div class="empty">${esc(result.error)}</div>`;
            return;
        }
        if (!result.data.length) {
            title.textContent = 'Không tìm thấy hồ sơ';
            resultBody.innerHTML = '<div class="empty">Chưa ghi nhận hồ sơ phù hợp với thông tin bạn cung cấp.</div>';
            return;
        }
        title.textContent = `Tìm thấy ${result.data.length} hồ sơ`;
        resultBody.innerHTML = `<div class="result-grid">${result.data.map(row => `<article class="record-result">
            <div class="record-top"><span>${esc(row.record_code)}</span>${processingTag(row.processing_status)}</div>
            <h3>${esc(row.license_plate)} <small>· ${vehicle(row.vehicle_type)}</small></h3>
            <dl><div><dt>Lỗi vi phạm</dt><dd>${esc(row.type_name)}</dd></div><div><dt>Thời gian</dt><dd>${dateTime(row.occurred_at)}</dd></div><div><dt>Mức phạt</dt><dd>${money(row.fine_amount)}</dd></div><div><dt>Nộp phạt</dt><dd>${paymentTag(row.payment_status)}</dd></div></dl>
        </article>`).join('')}</div>`;
        resultBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
}

function initLogin() {
    const form = document.getElementById('login-form');
    const errorBox = document.getElementById('login-error');
    form.addEventListener('submit', async event => {
        event.preventDefault();
        errorBox.hidden = true;
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        const result = await api('login', { method: 'POST', body: {
            username: document.getElementById('username').value.trim(),
            password: document.getElementById('password').value,
        }});
        button.disabled = false;
        if (result.ok) location.href = 'admin.php';
        else {
            errorBox.textContent = result.error;
            errorBox.hidden = false;
        }
    });
}

function initAdmin() {
    const $ = id => document.getElementById(id);
    const recordModal = $('record-modal');
    const processModal = $('process-modal');
    const recordForm = $('record-form');
    const processForm = $('process-form');
    let types = [];
    let rows = [];

    async function loadTypes() {
        const result = await api('types');
        if (!result.ok) return toast(result.error, true);
        types = result.data;
        recordForm.violation_type_id.innerHTML = '<option value="">-- Chọn lỗi vi phạm --</option>' +
            types.map(type => `<option value="${type.id}">${esc(type.name)}</option>`).join('');
    }

    async function loadList() {
        const result = await api('admin_search', { params: {
            keyword: $('filter-keyword').value,
            status: $('filter-status').value,
        }});
        if (!result.ok) return toast(result.error, true);
        rows = result.data.rows;
        const stats = result.data.stats;
        $('st-total').textContent = stats.total;
        $('st-pending').textContent = stats.pending;
        $('st-processing').textContent = stats.processing;
        $('st-resolved').textContent = stats.resolved;
        $('st-amount').textContent = money(stats.unpaid_amount);
        $('row-count').textContent = `(${rows.length})`;
        $('rows').innerHTML = rows.length ? rows.map(row => `<tr>
            <td><b>${esc(row.record_code)}</b><small>${esc(row.location)}</small></td>
            <td><strong class="plate">${esc(row.license_plate)}</strong><small>${vehicle(row.vehicle_type)}</small></td>
            <td>${esc(row.owner_name)}</td>
            <td>${esc(row.type_name)}</td>
            <td class="nowrap">${dateTime(row.occurred_at)}</td>
            <td class="nowrap"><b>${money(row.fine_amount)}</b>${paymentTag(row.payment_status)}</td>
            <td>${processingTag(row.processing_status)}<small>${esc(row.handler_name || 'Chưa phân công')}</small></td>
            <td class="actions"><button class="action process" data-process="${row.id}">Xử lý</button><button class="action edit" data-edit="${row.id}" title="Sửa">✎</button><button class="action delete" data-delete="${row.id}" title="Xóa">×</button></td>
        </tr>`).join('') : '<tr><td colspan="8" class="empty">Không có hồ sơ phù hợp.</td></tr>';
    }

    function openRecord(row = null) {
        recordForm.reset();
        $('record-error').hidden = true;    
        recordForm.occurred_at.max = nowLocal();
        if (row) {
            $('record-modal-title').textContent = 'Chỉnh sửa hồ sơ';
            recordForm.id.value = row.id;
            recordForm.record_code.value = row.record_code;
            recordForm.license_plate.value = row.license_plate;
            recordForm.owner_name.value = row.owner_name;
            recordForm.vehicle_type.value = row.vehicle_type;
            recordForm.violation_type_id.value = row.violation_type_id;
            recordForm.fine_amount.value = row.fine_amount;
            recordForm.occurred_at.value = row.occurred_at.replace(' ', 'T').slice(0, 16);
            recordForm.payment_status.value = row.payment_status;
            recordForm.location.value = row.location;
            recordForm.note.value = row.note || '';
        } else {
            $('record-modal-title').textContent = 'Thêm hồ sơ mới';
            recordForm.id.value = '';
            recordForm.record_code.value = `HS-${new Date().getFullYear()}-`;
            recordForm.occurred_at.value = nowLocal();
        }
        recordModal.hidden = false;
        recordForm.record_code.focus();
    }

    function openProcess(row) {
        processForm.reset();
        $('process-error').hidden = true;
        processForm.id.value = row.id;
        processForm.processing_status.value = row.processing_status;
        processForm.handler_name.value = row.handler_name || '';
        processForm.resolution.value = row.resolution || '';
        processForm.payment_status.value = row.payment_status;
        $('process-summary').textContent = `${row.record_code} · ${row.license_plate} · ${row.type_name}`;
        processModal.hidden = false;
        processForm.processing_status.focus();
    }

    function closeModal(modal) { modal.hidden = true; }

    recordForm.violation_type_id.addEventListener('change', () => {
        const type = types.find(item => String(item.id) === recordForm.violation_type_id.value);
        if (type) recordForm.fine_amount.value = type.default_fine;
    });

    recordForm.addEventListener('submit', async event => {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(recordForm));
        const editing = data.id !== '';
        const button = $('record-save');
        button.disabled = true;
        const result = await api(editing ? 'update' : 'create', { method: 'POST', body: data });
        button.disabled = false;
        if (result.ok) {
            closeModal(recordModal);
            toast(editing ? 'Đã cập nhật hồ sơ' : 'Đã tạo hồ sơ mới');
            loadList();
        } else {
            $('record-error').textContent = result.error;
            $('record-error').hidden = false;
        }
    });

    processForm.addEventListener('submit', async event => {
        event.preventDefault();
        const button = $('process-save');
        button.disabled = true;
        const result = await api('process', { method: 'POST', body: Object.fromEntries(new FormData(processForm)) });
        button.disabled = false;
        if (result.ok) {
            closeModal(processModal);
            toast('Đã cập nhật kết quả xử lý');
            loadList();
        } else {
            $('process-error').textContent = result.error;
            $('process-error').hidden = false;
        }
    });

    $('rows').addEventListener('click', async event => {
        const id = event.target.dataset.process || event.target.dataset.edit || event.target.dataset.delete;
        if (!id) return;
        const row = rows.find(item => String(item.id) === id);
        if (event.target.dataset.process) return openProcess(row);
        if (event.target.dataset.edit) return openRecord(row);
        if (event.target.dataset.delete) {
            if (!confirm(`Xóa vĩnh viễn hồ sơ ${row.record_code}?`)) return;
            const result = await api('delete', { method: 'POST', body: { id: row.id } });
            if (result.ok) { toast('Đã xóa hồ sơ'); loadList(); }
            else toast(result.error, true);
        }
    });

    $('add-btn').addEventListener('click', () => openRecord());
    $('filter-form').addEventListener('submit', event => { event.preventDefault(); loadList(); });
    document.querySelectorAll('[data-close]').forEach(button => button.addEventListener('click', () => closeModal($(button.dataset.close))));
    [recordModal, processModal].forEach(modal => modal.addEventListener('click', event => { if (event.target === modal) closeModal(modal); }));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            if (!recordModal.hidden) closeModal(recordModal);
            if (!processModal.hidden) closeModal(processModal);
        }
    });
    $('logout-btn').addEventListener('click', async () => {
        await api('logout', { method: 'POST' });
        location.href = 'index.php';
    });

    loadTypes();
    loadList();
}

document.addEventListener('DOMContentLoaded', () => {
    const page = document.body.dataset.page;
    if (page === 'home') initHome();
    if (page === 'login') initLogin();
    if (page === 'admin') initAdmin();
});
