<?php
// Lấy bài viết nổi bật (featured) - hiển thị to bên trái
function get_featured_news() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM news WHERE is_featured = 1 ORDER BY created_at DESC LIMIT 1");
    $news = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($news) {
        $news['url'] = "?mod=news&act=detail&id={$news['id']}";
    }
    return $news;
}

// Lấy danh sách bài viết thường (không phải featured)
function get_list_news($limit = 10, $exclude_id = 0) {
    global $pdo;
    $sql = "SELECT * FROM news WHERE is_featured = 0";
    if ($exclude_id > 0) {
        $sql .= " AND id != " . (int)$exclude_id;
    }
    $sql .= " ORDER BY created_at DESC LIMIT " . (int)$limit;
    $stmt = $pdo->query($sql);
    $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($list as &$item) {
        $item['url'] = "?mod=news&act=detail&id={$item['id']}";
    }
    return $list;
}

// Lấy chi tiết một bài viết theo id
function get_news_detail($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->execute([$id]);
    $news = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($news) {
        // Tăng lượt xem mỗi khi có người xem chi tiết
        $pdo->prepare("UPDATE news SET views = views + 1 WHERE id = ?")->execute([$id]);
        $news['views'] = $news['views'] + 1;
    }
    return $news;
}

// Định dạng thời gian hiển thị: HH:mm dd/mm/yyyy
function format_news_date($datetime) {
    $time = strtotime($datetime);
    return date('H:i d/m/Y', $time);
}

// Định dạng số lượt xem: 16533 -> 16.533
function format_views($views) {
    return number_format($views, 0, ',', '.');
}
?>
