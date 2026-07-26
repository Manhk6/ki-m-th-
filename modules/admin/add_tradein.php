<?php
if (!isset($_SESSION['user'])) {
    redirect('?mod=auth&act=login');
}
get_header();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $model   = trim($_POST['model'] ?? '');
    $storage = trim($_POST['storage'] ?? '');
    $price   = (int) ($_POST['price'] ?? 0);

    if (empty($model) || empty($storage) || empty($price)) {
        $error = "Vui lòng điền đầy đủ thông tin!";
    } else {
        add_tradein_row($model, $storage, $price);
        redirect('?mod=admin&act=tradein&msg=added');
    }
}
?>

<div id="content" style="max-width:500px; margin:30px auto; padding:0 20px;">
    <h2 style="margin-bottom:20px;">Thêm dòng giá thu cũ</h2>

    <?php if ($error): ?>
        <p style="color:red; margin-bottom:15px;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" style="display:flex; flex-direction:column; gap:12px;">

        <label>Tên model <span style="color:red">*</span></label>
        <input type="text" name="model" placeholder="Ví dụ: iPhone 16 Pro Max"
               value="<?php echo htmlspecialchars($_POST['model'] ?? ''); ?>"
               style="padding:10px; border:1px solid #ccc; border-radius:4px;">

        <label>Dung lượng <span style="color:red">*</span></label>
        <input type="text" name="storage" placeholder="Ví dụ: 256GB"
               value="<?php echo htmlspecialchars($_POST['storage'] ?? ''); ?>"
               style="padding:10px; border:1px solid #ccc; border-radius:4px;">

        <label>Giá thu (VNĐ) <span style="color:red">*</span></label>
        <input type="number" name="price" placeholder="Ví dụ: 18900000"
               value="<?php echo $_POST['price'] ?? ''; ?>"
               style="padding:10px; border:1px solid #ccc; border-radius:4px;">

        <div style="display:flex; gap:10px;">
            <button type="submit"
                    style="padding:10px 20px; background:#e22929; color:#fff; border:none; border-radius:4px; cursor:pointer; font-size:15px;">
                Thêm dòng giá
            </button>
            <a href="?mod=admin&act=tradein"
               style="padding:10px 20px; background:#ccc; color:#333; border-radius:4px; line-height:1.5;">
                Hủy
            </a>
        </div>
    </form>
</div>

<?php get_footer(); ?>
