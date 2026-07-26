<?php
/**
 * Thư viện hàm phục vụ trang "Thu mua điện thoại cũ"
 * Bảng giá thu cũ được lưu trong database (bảng tradein_models) để admin có thể Thêm/Sửa/Xóa.
 */

// Đảm bảo bảng giá thu cũ tồn tại, và nạp dữ liệu mẫu ban đầu nếu bảng đang trống
function ensure_tradein_models_table() {
    global $pdo;
    $pdo->exec("CREATE TABLE IF NOT EXISTS tradein_models (
        id INT AUTO_INCREMENT PRIMARY KEY,
        model VARCHAR(150) NOT NULL,
        storage VARCHAR(30) NOT NULL,
        price BIGINT NOT NULL,
        sort_order INT NOT NULL DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $count = (int) $pdo->query("SELECT COUNT(*) FROM tradein_models")->fetchColumn();
    if ($count === 0) {
        global $list_tradein_phone;
        if (!empty($list_tradein_phone)) {
            $order = 0;
            $stmt = $pdo->prepare("INSERT INTO tradein_models (model, storage, price, sort_order) VALUES (?,?,?,?)");
            foreach ($list_tradein_phone as $model => $storages) {
                foreach ($storages as $storage => $price) {
                    $stmt->execute([$model, $storage, $price, $order]);
                    $order++;
                }
            }
        }
    }
}

// Lấy toàn bộ danh sách máy, gom nhóm theo model => [dung lượng => giá] (dùng cho trang khách xem)
function get_all_tradein_models() {
    global $pdo;
    ensure_tradein_models_table();

    $rows = $pdo->query("SELECT * FROM tradein_models ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $list = array();
    foreach ($rows as $r) {
        $list[$r['model']][$r['storage']] = (int) $r['price'];
    }
    return $list;
}

// Lấy toàn bộ các dòng giá dạng phẳng (dùng cho trang quản trị)
function get_all_tradein_rows() {
    global $pdo;
    ensure_tradein_models_table();
    return $pdo->query("SELECT * FROM tradein_models ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
}

// Lấy 1 dòng giá theo id (dùng cho trang sửa)
function get_tradein_row_byId($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM tradein_models WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: false;
}

// Thêm 1 dòng giá thu cũ mới
function add_tradein_row($model, $storage, $price) {
    global $pdo;
    ensure_tradein_models_table();
    $stmt = $pdo->prepare("INSERT INTO tradein_models (model, storage, price) VALUES (?,?,?)");
    return $stmt->execute([$model, $storage, $price]);
}

// Cập nhật 1 dòng giá thu cũ
function update_tradein_row($id, $model, $storage, $price) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE tradein_models SET model=?, storage=?, price=? WHERE id=?");
    return $stmt->execute([$model, $storage, $price, $id]);
}

// Xóa 1 dòng giá thu cũ
function delete_tradein_row($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM tradein_models WHERE id=?");
    return $stmt->execute([$id]);
}

// Lấy danh sách dung lượng của 1 dòng máy (dùng cho trang khách xem)
function get_tradein_storages($model) {
    $models = get_all_tradein_models();
    return isset($models[$model]) ? $models[$model] : array();
}

// Lấy toàn bộ danh sách mức tình trạng máy
function get_all_tradein_conditions() {
    global $list_tradein_condition;
    return $list_tradein_condition;
}

// Tính giá thu dự kiến theo model + dung lượng + tình trạng máy
function calc_tradein_price($model, $storage, $condition) {
    global $list_tradein_condition;

    $models = get_all_tradein_models();
    if (!isset($models[$model][$storage])) {
        return false;
    }
    if (!isset($list_tradein_condition[$condition])) {
        return false;
    }

    $base_price = $models[$model][$storage];
    $rate = $list_tradein_condition[$condition]['rate'];

    return (int) round($base_price * $rate / 10000) * 10000;
}

// Đảm bảo bảng lưu yêu cầu định giá của khách tồn tại trong database
function ensure_tradein_table() {
    global $pdo;
    $pdo->exec("CREATE TABLE IF NOT EXISTS tradein_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(150) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        model VARCHAR(150) NOT NULL,
        storage VARCHAR(30) NOT NULL,
        `condition` VARCHAR(30) NOT NULL,
        est_price BIGINT NOT NULL,
        note TEXT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'moi',
        created_at DATETIME NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

// Lưu 1 yêu cầu định giá / thu mua máy cũ của khách
function save_tradein_request($data) {
    global $pdo;
    try {
        ensure_tradein_table();
        $stmt = $pdo->prepare("INSERT INTO tradein_requests
            (full_name, phone, model, storage, `condition`, est_price, note, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            $data['full_name'],
            $data['phone'],
            $data['model'],
            $data['storage'],
            $data['condition'],
            $data['est_price'],
            $data['note'],
        ]);
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
