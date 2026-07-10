<?php
/**
 * Thư viện xử lý chức năng "So sánh sản phẩm"
 * Danh sách sản phẩm so sánh được lưu tạm trong Session, giới hạn tối đa 4 sản phẩm
 * và chỉ cho phép so sánh các sản phẩm cùng danh mục (id_type) với nhau.
 */

define('COMPARE_MAX', 4);

/**
 * Thêm 1 sản phẩm vào danh sách so sánh
 * Trả về mảng gồm 'success' (bool) và 'message' (string) để hiển thị thông báo cho người dùng
 */
function add_compare($id)
{
    $product = get_detail_product_byID($id);
    if (!$product) {
        return array('success' => false, 'message' => 'Sản phẩm không tồn tại!');
    }

    if (!isset($_SESSION['compare']) || !is_array($_SESSION['compare'])) {
        $_SESSION['compare'] = array();
    }

    if (array_key_exists($id, $_SESSION['compare'])) {
        return array('success' => true, 'message' => 'Sản phẩm đã có trong danh sách so sánh!');
    }

    // Chỉ cho phép so sánh các sản phẩm cùng danh mục
    if (!empty($_SESSION['compare'])) {
        $first = reset($_SESSION['compare']);
        if ($first['id_type'] != $product['id_type']) {
            return array('success' => false, 'message' => 'Chỉ có thể so sánh các sản phẩm cùng danh mục!');
        }
    }

    if (count($_SESSION['compare']) >= COMPARE_MAX) {
        return array('success' => false, 'message' => 'Chỉ được so sánh tối đa ' . COMPARE_MAX . ' sản phẩm!');
    }

    $_SESSION['compare'][$id] = array(
        'id'            => $product['id'],
        'name_product'  => $product['name_product'],
        'price'         => $product['price'],
        'code'          => $product['code'],
        'avt'           => $product['avt'],
        'product_decs'  => $product['product_decs'],
        'id_type'       => $product['id_type'],
        'url_detail'    => $product['url_detailCart']
    );

    return array('success' => true, 'message' => 'Đã thêm sản phẩm vào danh sách so sánh!');
}

/**
 * Xóa 1 sản phẩm (hoặc toàn bộ nếu $id rỗng) khỏi danh sách so sánh
 */
function delete_compare($id = '')
{
    if (isset($_SESSION['compare'])) {
        if (!empty($id)) {
            unset($_SESSION['compare'][$id]);
        } else {
            unset($_SESSION['compare']);
        }
    }
}

/**
 * Lấy danh sách sản phẩm đang so sánh, kèm url xóa từng sản phẩm
 */
function get_list_compare()
{
    if (isset($_SESSION['compare']) && !empty($_SESSION['compare'])) {
        foreach ($_SESSION['compare'] as &$value) {
            $value['url_delete'] = "?mod=compare&act=delete&id={$value['id']}";
        }
        return $_SESSION['compare'];
    }
    return array();
}

/**
 * Đếm số sản phẩm đang có trong danh sách so sánh (hiển thị badge trên menu)
 */
function count_compare()
{
    return isset($_SESSION['compare']) ? count($_SESSION['compare']) : 0;
}
?>
