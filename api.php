<?php
// API JSON dùng chung: api.php?action=...
require __DIR__ . '/config.php';

$action = $_GET['action'] ?? '';
$body = json_decode(file_get_contents('php://input'), true) ?? [];

try {
    switch ($action) {
        case 'types':
            $rows = db()->query('SELECT id, name, default_fine FROM violation_types ORDER BY name')->fetchAll();
            foreach ($rows as &$row) {
                $row['id'] = (int)$row['id'];
                $row['default_fine'] = (int)$row['default_fine'];
            }
            json_out(['ok' => true, 'data' => $rows]);

        case 'search':
            $mode = ($_GET['mode'] ?? 'plate') === 'code' ? 'code' : 'plate';
            $keyword = trim((string)($_GET['keyword'] ?? ''));
            if ($keyword === '') {
                json_out(['ok' => false, 'error' => 'Vui lòng nhập thông tin cần tra cứu'], 400);
            }
            $where = $mode === 'code' ? 'UPPER(r.record_code) = ?' : PLATE_SQL . ' = ?';
            $value = $mode === 'code' ? mb_strtoupper($keyword) : normalize_plate($keyword);
            $st = db()->prepare(
                "SELECT r.record_code, r.license_plate, r.vehicle_type, t.name AS type_name,
                        r.occurred_at, r.fine_amount, r.payment_status, r.processing_status
                 FROM violation_records r
                 JOIN violation_types t ON t.id = r.violation_type_id
                 WHERE $where
                 ORDER BY r.occurred_at DESC"
            );
            $st->execute([$value]);
            $rows = $st->fetchAll();
            foreach ($rows as &$row) $row['fine_amount'] = (int)$row['fine_amount'];
            json_out(['ok' => true, 'data' => $rows]);

        case 'login':
            require_post();
            $user = trim((string)($body['username'] ?? ''));
            $pass = (string)($body['password'] ?? '');
            if ($user !== ADMIN_USER || !password_verify($pass, ADMIN_PASS_HASH)) {
                json_out(['ok' => false, 'error' => 'Tên đăng nhập hoặc mật khẩu không chính xác'], 401);
            }
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            json_out(['ok' => true]);

        case 'logout':
            require_admin();
            require_post();
            $_SESSION = [];
            session_destroy();
            json_out(['ok' => true]);

        case 'admin_search':
            require_admin();
            $keyword = trim((string)($_GET['keyword'] ?? ''));
            $status = (string)($_GET['status'] ?? '');
            if ($status !== '' && !in_array($status, ['pending', 'processing', 'resolved'], true)) {
                json_out(['ok' => false, 'error' => 'Bộ lọc trạng thái không hợp lệ'], 400);
            }
            $conditions = [];
            $params = [];
            if ($keyword !== '') {
                $conditions[] = '(' . PLATE_SQL . ' LIKE ? OR UPPER(r.record_code) LIKE ? OR UPPER(r.owner_name) LIKE ?)';
                $plain = mb_strtoupper($keyword);
                $params[] = '%' . normalize_plate($keyword) . '%';
                $params[] = '%' . $plain . '%';
                $params[] = '%' . $plain . '%';
            }
            if ($status !== '') {
                $conditions[] = 'r.processing_status = ?';
                $params[] = $status;
            }
            $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
            $st = db()->prepare(
                "SELECT r.*, t.name AS type_name
                 FROM violation_records r
                 JOIN violation_types t ON t.id = r.violation_type_id
                 $where
                 ORDER BY r.occurred_at DESC, r.id DESC"
            );
            $st->execute($params);
            $rows = $st->fetchAll();
            foreach ($rows as &$row) {
                $row['id'] = (int)$row['id'];
                $row['violation_type_id'] = (int)$row['violation_type_id'];
                $row['fine_amount'] = (int)$row['fine_amount'];
            }
            unset($row);

            $statsRaw = db()->query(
                "SELECT COUNT(*) AS total,
                        COALESCE(SUM(processing_status = 'pending'), 0) AS pending,
                        COALESCE(SUM(processing_status = 'processing'), 0) AS processing,
                        COALESCE(SUM(processing_status = 'resolved'), 0) AS resolved,
                        COALESCE(SUM(CASE WHEN payment_status = 'unpaid' THEN fine_amount ELSE 0 END), 0) AS unpaid_amount
                 FROM violation_records"
            )->fetch();
            json_out(['ok' => true, 'data' => ['rows' => $rows, 'stats' => array_map('intval', $statsRaw)]]);

        case 'create':
            require_admin();
            require_post();
            [$record, $error] = validate_record($body);
            if ($error) json_out(['ok' => false, 'error' => $error], 400);
            require_unique_code($record['record_code']);
            $st = db()->prepare(
                'INSERT INTO violation_records
                 (record_code, license_plate, owner_name, vehicle_type, violation_type_id, occurred_at,
                  location, fine_amount, payment_status, processing_status, note)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $st->execute(array_values($record));
            json_out(['ok' => true, 'data' => ['id' => (int)db()->lastInsertId()]], 201);

        case 'update':
            require_admin();
            require_post();
            $id = (int)($body['id'] ?? 0);
            require_record($id);
            [$record, $error] = validate_record($body);
            if ($error) json_out(['ok' => false, 'error' => $error], 400);
            require_unique_code($record['record_code'], $id);
            $st = db()->prepare(
                'UPDATE violation_records SET record_code=?, license_plate=?, owner_name=?, vehicle_type=?,
                 violation_type_id=?, occurred_at=?, location=?, fine_amount=?, payment_status=?,
                 note=? WHERE id=?'
            );
            $st->execute([
                $record['record_code'], $record['license_plate'], $record['owner_name'], $record['vehicle_type'],
                $record['violation_type_id'], $record['occurred_at'], $record['location'], $record['fine_amount'],
                $record['payment_status'], $record['note'], $id,
            ]);
            json_out(['ok' => true]);

        case 'process':
            require_admin();
            require_post();
            $id = (int)($body['id'] ?? 0);
            require_record($id);
            [$process, $error] = validate_process($body);
            if ($error) json_out(['ok' => false, 'error' => $error], 400);
            $processedAt = $process['processing_status'] === 'resolved' ? date('Y-m-d H:i:s') : null;
            $st = db()->prepare(
                'UPDATE violation_records SET processing_status=?, handler_name=?, resolution=?,
                 payment_status=?, processed_at=? WHERE id=?'
            );
            $st->execute([$process['processing_status'], $process['handler_name'], $process['resolution'],
                $process['payment_status'], $processedAt, $id]);
            json_out(['ok' => true]);

        case 'delete':
            require_admin();
            require_post();
            $id = (int)($body['id'] ?? 0);
            require_record($id);
            db()->prepare('DELETE FROM violation_records WHERE id = ?')->execute([$id]);
            json_out(['ok' => true]);

        default:
            json_out(['ok' => false, 'error' => 'Thao tác không hợp lệ'], 400);
    }
} catch (PDOException $e) {
    json_out(['ok' => false, 'error' => 'Không thể xử lý dữ liệu. Vui lòng thử lại'], 500);
}

function require_admin(): void
{
    if (!is_admin()) json_out(['ok' => false, 'error' => 'Phiên đăng nhập đã hết hạn'], 401);
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_out(['ok' => false, 'error' => 'Phương thức không hợp lệ'], 405);
    }
}

function require_record(int $id): void
{
    $st = db()->prepare('SELECT 1 FROM violation_records WHERE id = ?');
    $st->execute([$id]);
    if ($id < 1 || !$st->fetchColumn()) {
        json_out(['ok' => false, 'error' => 'Không tìm thấy hồ sơ vi phạm'], 404);
    }
}

function require_unique_code(string $code, int $exceptId = 0): void
{
    $st = db()->prepare('SELECT 1 FROM violation_records WHERE record_code = ? AND id <> ?');
    $st->execute([$code, $exceptId]);
    if ($st->fetchColumn()) json_out(['ok' => false, 'error' => 'Mã hồ sơ đã tồn tại'], 400);
}

function validate_record(array $input): array
{
    $code = mb_strtoupper(trim((string)($input['record_code'] ?? '')));
    if ($code === '' || mb_strlen($code) > 30 || !preg_match('/^[A-Z0-9\-]+$/', $code)) {
        return [[], 'Mã hồ sơ chỉ gồm chữ, số, dấu gạch ngang và tối đa 30 ký tự'];
    }
    $plate = mb_strtoupper(trim((string)($input['license_plate'] ?? '')));
    if (normalize_plate($plate) === '' || mb_strlen($plate) > 20) return [[], 'Biển số không hợp lệ'];

    $owner = trim((string)($input['owner_name'] ?? ''));
    if ($owner === '' || mb_strlen($owner) > 120) return [[], 'Tên chủ phương tiện không được để trống'];

    $vehicle = (string)($input['vehicle_type'] ?? '');
    if (!in_array($vehicle, ['car', 'motorbike'], true)) return [[], 'Loại xe không hợp lệ'];

    $typeId = filter_var($input['violation_type_id'] ?? null, FILTER_VALIDATE_INT);
    $typeSt = db()->prepare('SELECT 1 FROM violation_types WHERE id = ?');
    $typeSt->execute([(int)$typeId]);
    if ($typeId === false || !$typeSt->fetchColumn()) return [[], 'Vui lòng chọn lỗi vi phạm'];

    $rawTime = str_replace('T', ' ', trim((string)($input['occurred_at'] ?? '')));
    $date = DateTime::createFromFormat('!Y-m-d H:i', $rawTime);
    if (!$date || $date->format('Y-m-d H:i') !== $rawTime) return [[], 'Thời gian vi phạm không hợp lệ'];
    if ($date > new DateTime()) return [[], 'Thời gian vi phạm không được ở tương lai'];

    $location = trim((string)($input['location'] ?? ''));
    if ($location === '' || mb_strlen($location) > 255) return [[], 'Địa điểm không được để trống'];

    $fine = $input['fine_amount'] ?? '';
    if (!is_string($fine) || !ctype_digit($fine) || strlen($fine) > 12) return [[], 'Tiền phạt phải là số nguyên không âm'];

    $payment = (string)($input['payment_status'] ?? '');
    if (!in_array($payment, ['unpaid', 'paid'], true)) return [[], 'Trạng thái nộp phạt không hợp lệ'];

    $processing = (string)($input['processing_status'] ?? 'pending');
    if (!in_array($processing, ['pending', 'processing', 'resolved'], true)) $processing = 'pending';

    $note = trim((string)($input['note'] ?? ''));
    if (mb_strlen($note) > 255) return [[], 'Ghi chú tối đa 255 ký tự'];

    return [[
        'record_code' => $code,
        'license_plate' => $plate,
        'owner_name' => $owner,
        'vehicle_type' => $vehicle,
        'violation_type_id' => (int)$typeId,
        'occurred_at' => $date->format('Y-m-d H:i:s'),
        'location' => $location,
        'fine_amount' => (int)$fine,
        'payment_status' => $payment,
        'processing_status' => $processing,
        'note' => $note === '' ? null : $note,
    ], null];
}

function validate_process(array $input): array
{
    $status = (string)($input['processing_status'] ?? '');
    if (!in_array($status, ['pending', 'processing', 'resolved'], true)) return [[], 'Trạng thái xử lý không hợp lệ'];

    $handler = trim((string)($input['handler_name'] ?? ''));
    if ($status !== 'pending' && $handler === '') return [[], 'Vui lòng nhập cán bộ phụ trách'];
    if (mb_strlen($handler) > 120) return [[], 'Tên cán bộ tối đa 120 ký tự'];

    $resolution = trim((string)($input['resolution'] ?? ''));
    if ($status === 'resolved' && $resolution === '') return [[], 'Vui lòng nhập kết quả xử lý trước khi hoàn tất'];
    if (mb_strlen($resolution) > 255) return [[], 'Nội dung xử lý tối đa 255 ký tự'];

    $payment = (string)($input['payment_status'] ?? '');
    if (!in_array($payment, ['unpaid', 'paid'], true)) return [[], 'Trạng thái nộp phạt không hợp lệ'];

    return [[
        'processing_status' => $status,
        'handler_name' => $handler === '' ? null : $handler,
        'resolution' => $resolution === '' ? null : $resolution,
        'payment_status' => $payment,
    ], null];
}
