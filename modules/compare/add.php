<?php
$id = (int) $_GET['id'];
$result = add_compare($id);
$_SESSION['compare_msg'] = $result['message'];

// Quay lại trang trước đó (danh sách sản phẩm / chi tiết sản phẩm)
$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '?mod=compare&act=show';
redirect($back);
?>
