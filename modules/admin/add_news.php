<?php
if (!isset($_SESSION['user'])) {
    redirect('?mod=auth&act=login');
}
get_header();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $pdo;

    $title       = trim($_POST['title']);
    $thumbnail   = trim($_POST['thumbnail']);
    $short_desc  = trim($_POST['short_desc']);
    $content     = trim($_POST['content']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (empty($title) || empty($thumbnail)) {
        $error = "Vui lòng điền tiêu đề và ảnh đại diện!";
    } else {
        // Nếu chọn nổi bật, bỏ nổi bật của bài cũ (chỉ 1 bài nổi bật)
        if ($is_featured) {
            $pdo->exec("UPDATE news SET is_featured = 0");
        }

        $stmt = $pdo->prepare("INSERT INTO news (title, thumbnail, short_desc, content, is_featured) VALUES (?,?,?,?,?)");
        $stmt->execute([$title, $thumbnail, $short_desc, $content, $is_featured]);
        redirect('?mod=admin&act=news&msg=added');
    }
}
?>

<div id="content" style="max-width:700px; margin:30px auto; padding:0 20px;">
    <h2 style="margin-bottom:20px;">Thêm tin tức mới</h2>

    <?php if ($error): ?>
        <p style="color:red; margin-bottom:15px;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" style="display:flex; flex-direction:column; gap:12px;">

        <label>Tiêu đề bài viết <span style="color:red">*</span></label>
        <input type="text" name="title" placeholder="Tiêu đề tin tức"
               value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>"
               style="padding:10px; border:1px solid #ccc; border-radius:4px;">

        <label>Link ảnh đại diện <span style="color:red">*</span></label>
        <input type="text" name="thumbnail" placeholder="https://..."
               value="<?php echo isset($_POST['thumbnail']) ? htmlspecialchars($_POST['thumbnail']) : ''; ?>"
               style="padding:10px; border:1px solid #ccc; border-radius:4px;">

        <label>Mô tả ngắn</label>
        <textarea name="short_desc" rows="3" placeholder="Mô tả ngắn hiển thị trong danh sách..."
                  style="padding:10px; border:1px solid #ccc; border-radius:4px;"><?php echo isset($_POST['short_desc']) ? htmlspecialchars($_POST['short_desc']) : ''; ?></textarea>

        <label>Nội dung chi tiết (hỗ trợ HTML)</label>
        <textarea name="content" rows="8" placeholder="Nội dung chi tiết bài viết, có thể dùng thẻ <p>, <img>..."
                  style="padding:10px; border:1px solid #ccc; border-radius:4px;"><?php echo isset($_POST['content']) ? htmlspecialchars($_POST['content']) : ''; ?></textarea>

        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
            <input type="checkbox" name="is_featured" value="1"
                   <?php echo isset($_POST['is_featured']) ? 'checked' : ''; ?>>
            Đặt làm bài viết nổi bật (hiển thị to ở đầu trang Tin tức)
        </label>

        <div style="display:flex; gap:10px;">
            <button type="submit"
                    style="padding:10px 20px; background:#e22929; color:#fff; border:none; border-radius:4px; cursor:pointer; font-size:15px;">
                Thêm tin tức
            </button>
            <a href="?mod=admin&act=news"
               style="padding:10px 20px; background:#ccc; color:#333; border-radius:4px; line-height:1.5;">
                Hủy
            </a>
        </div>
    </form>
</div>

<?php get_footer(); ?>
