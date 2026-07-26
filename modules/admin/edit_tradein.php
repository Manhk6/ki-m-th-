<?php
if (!isset($_SESSION['user'])) {
    redirect('?mod=auth&act=login');
}
get_header();

$id  = (int) ($_GET['id'] ?? 0);
$row = get_tradein_row_byId($id);

if (!$row) {
    echo "<p style='padding:20px'>Dòng giá không tồn tại.</p>";
    get_footer();
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $model   = trim($_POST['model'] ?? '');
    $storage = trim($_POST['storage'] ?? '');
    $price   = (int) ($_POST['price'] ?? 0);

    if (empty($model) || empty($storage) || empty($price)) {
        $error = "Vui lòng điền đầy đủ thông tin!";
    } else {
        update_tradein_row($id, $model, $storage, $price);
        redirect('?mod=admin&act=tradein&msg=updated');
    }
}
?>

<div id="content" style="max-width:500px; margin:30px auto; padding:0 20px;">
    <h2 style="margin-bottom:20px;">Sửa dòng giá thu cũ</h2>

    <?php if ($error): ?>
        <p style="color:red; margin-bottom:15px;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" style="display:flex; flex-direction:column; gap:12px;">

        <label>Tên model <span style="color:red">*</span></label>
        <input type="text" name="model"
               value="<?php echo htmlspecialchars($_POST['model'] ?? $row['model']); ?>"
               style="padding:10px; border:1px solid #ccc; border-radius:4px;">

        <label>Dung lượng <span style="color:red">*</span></label>
        <input type="text" name="storage"
               value="<?php echo htmlspecialchars($_POST['storage'] ?? $row['storage']); ?>"
               style="padding:10px; border:1px solid #ccc; border-radius:4px;">

        <label>Giá thu (VNĐ) <span style="color:red">*</span></label>
        <input type="number" name="price"
               value="<?php echo $_POST['price'] ?? $row['price']; ?>"
               style="padding:10px; border:1px solid #ccc; border-radius:4px;">

        <div style="display:flex; gap:10px;">
            <button type="submit"
                    style="padding:10px 20px; background:#f0ad4e; color:#fff; border:none; border-radius:4px; cursor:pointer; font-size:15px;">
                Lưu thay đổi
            </button>
            <a href="?mod=admin&act=tradein"
               style="padding:10px 20px; background:#ccc; color:#333; border-radius:4px; line-height:1.5;">
                Hủy
            </a>
        </div>
    </form>
</div>

<?php get_footer(); ?>
