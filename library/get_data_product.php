<?php
function get_cat_byId($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $cat = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($cat) {
        $cat['url'] = "?mod=product&act=main&id_cat={$id}";
        return $cat;
    }
    return false;
}

function get_all_categories() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function products_has_brand_column() {
    static $has_brand = null;
    if ($has_brand === null) {
        global $pdo;
        try {
            $check = $pdo->query("SHOW COLUMNS FROM products LIKE 'brand'");
            $has_brand = $check->rowCount() > 0;
        } catch (PDOException $e) {
            $has_brand = false;
        }
    }
    return $has_brand;
}

function get_list_product_by_catId($id, $brand = '') {
    global $pdo;
    if (!empty($brand) && products_has_brand_column()) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id_type = ? AND brand = ?");
        $stmt->execute([$id, $brand]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id_type = ?");
        $stmt->execute([$id]);
    }
    $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($list as &$p) {
        $p['url'] = "?mod=product&act=detail&id={$p['id']}";
    }
    return $list;
}

function get_distinct_brands_by_catId($id) {
    global $pdo;
    if (!products_has_brand_column()) {
        return array();
    }
    $stmt = $pdo->prepare("SELECT DISTINCT brand FROM products WHERE id_type = ? AND brand IS NOT NULL AND brand <> '' ORDER BY brand ASC");
    $stmt->execute([$id]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function get_detail_product_byID($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($p) {
        $p['url_addCart']    = "?mod=cart&act=add&id={$id}";
        $p['url_detailCart'] = "?mod=product&act=detail&id={$id}";
        return $p;
    }
    return false;
}

function get_all_products() {
    global $pdo;
    $stmt = $pdo->query("SELECT p.*, c.name_cat FROM products p LEFT JOIN categories c ON p.id_type = c.id ORDER BY p.id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function category_icon($name_cat) {
    $name = mb_strtolower($name_cat, 'UTF-8');
    $map = array(
        'laptop'       => 'fa-laptop',
        'smartphone'   => 'fa-mobile',
        'điện thoại'   => 'fa-mobile',
        'tivi'         => 'fa-television',
        'màn hình'     => 'fa-desktop',
        'man hinh'     => 'fa-desktop',
        'vga'          => 'fa-microchip',
        'phụ kiện'     => 'fa-plug',
        'phu kien'     => 'fa-plug',
    );
    foreach ($map as $key => $icon) {
        if (mb_strpos($name, $key) !== false) {
            return $icon;
        }
    }
    return 'fa-tags';
}

function search_products($keyword) {
    global $pdo;
    $keyword = trim($keyword);
    if ($keyword === '') {
        return array();
    }
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name_product LIKE ? ORDER BY id DESC");
    $stmt->execute(['%' . $keyword . '%']);
    $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($list as &$p) {
        $p['url'] = "?mod=product&act=detail&id={$p['id']}";
    }
    return $list;
}
?>
