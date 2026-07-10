<?php
/**
 * Dữ liệu bảng giá thu mua điện thoại cũ (giá tham khảo, đã bao gồm mức trừ theo tình trạng máy)
 * Cấu trúc: Tên dòng máy => danh sách dung lượng => giá thu (máy đẹp 99%, còn bảo hành/hoạt động tốt)
 */

$list_tradein_phone = array(

    'iPhone 15 Pro Max' => array(
        '256GB' => 21000000,
        '512GB' => 23500000,
        '1TB'   => 25500000,
    ),
    'iPhone 15 Pro' => array(
        '128GB' => 17500000,
        '256GB' => 18800000,
        '512GB' => 20500000,
    ),
    'iPhone 15' => array(
        '128GB' => 13500000,
        '256GB' => 14800000,
        '512GB' => 16200000,
    ),
    'iPhone 14 Pro Max' => array(
        '128GB' => 16500000,
        '256GB' => 17800000,
        '512GB' => 19200000,
    ),
    'iPhone 14 Pro' => array(
        '128GB' => 13800000,
        '256GB' => 15000000,
        '512GB' => 16400000,
    ),
    'iPhone 14' => array(
        '128GB' => 10500000,
        '256GB' => 11600000,
    ),
    'iPhone 13 Pro Max' => array(
        '128GB' => 12800000,
        '256GB' => 13900000,
        '512GB' => 15200000,
    ),
    'iPhone 13' => array(
        '128GB' => 8600000,
        '256GB' => 9500000,
    ),
    'iPhone 12 Pro Max' => array(
        '128GB' => 9200000,
        '256GB' => 10100000,
    ),
    'iPhone 12' => array(
        '64GB'  => 5800000,
        '128GB' => 6400000,
    ),
    'iPhone 11' => array(
        '64GB'  => 4200000,
        '128GB' => 4700000,
    ),
    'Samsung Galaxy S24 Ultra' => array(
        '256GB' => 15500000,
        '512GB' => 17200000,
    ),
    'Samsung Galaxy S23' => array(
        '128GB' => 8900000,
        '256GB' => 9800000,
    ),
    'Samsung Galaxy A54' => array(
        '128GB' => 4200000,
        '256GB' => 4700000,
    ),
    'Xiaomi Redmi Note 12' => array(
        '128GB' => 2600000,
        '256GB' => 3000000,
    ),
);

/**
 * Hệ số trừ giá theo tình trạng máy (nhân với giá "máy đẹp" ở trên)
 */
$list_tradein_condition = array(
    'like_new' => array('label' => 'Như mới (99%, đầy đủ phụ kiện)', 'rate' => 1),
    'good'     => array('label' => 'Tốt (trầy nhẹ, còn bảo hành/hoạt động ổn định)', 'rate' => 0.85),
    'fair'     => array('label' => 'Trung bình (trầy xước nhiều, pin chai)', 'rate' => 0.65),
    'broken'   => array('label' => 'Hư/lỗi (vỡ màn hình, mất nguồn, vào nước...)', 'rate' => 0.35),
);
?>
