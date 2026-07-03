<?php
if (!isset($_SESSION['user'])) {
    redirect('?mod=auth&act=login');
}
get_header();

global $pdo;
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    echo "<p style='padding:20px'>Bài viết không tồn tại.</p>";
    get_footer(); exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']);
    $thumbnail   = trim($_POST['thumbnail']);
    $short_desc  = trim($_POST['short_desc']);
    $content     = trim($_POST['content']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (empty($title) || empty($thumbnail)) {
        $error = "Vui lòng điền tiêu đề và ảnh đại diện!";
    } else {
        if ($is_featured) {
            $pdo->prepare("UPDATE news SET is_featured = 0 WHERE id != ?")->execute([$id]);
        }

        $stmt = $pdo->prepare("UPDATE news SET title=?, thumbnail=?, short_desc=?, content=?, is_featured=? WHERE id=?");
        $stmt->execute([$title, $thumbnail, $short_desc, $content, $is_featured, $id]);
        redirect('?mod=admin&act=news&msg=updated');
    }
}
?>

<div id="content" style="max-width:700px; margin:30px auto; padding:0 20px;">
    <h2 style="margin-bottom:20px;">Sửa tin tức</h2>

    <?php if ($error): ?>
        <p style="color:red; margin-bottom:15px;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" style="display:flex; flex-direction:column; gap:12px;">

        <label>Tiêu đề bài viết <span style="color:red">*</span></label>
        <input type="text" name="title"
               value="<?php echo htmlspecialchars($_POST['title'] ?? $news['title']); ?>"
               style="padding:10px; border:1px solid #ccc; border-radius:4px;">

        <label>Link ảnh đại diện <span style="color:red">*</span></label>
        <input type="text" name="thumbnail"
               value="<?php echo htmlspecialchars($_POST['thumbnail'] ?? $news['thumbnail']); ?>"
               style="padding:10px; border:1px solid #ccc; border-radius:4px;">

        <?php if ($news['thumbnail']): ?>
        <img src="<?php echo $news['thumbnail']; ?>" width="120" style="border-radius:4px;">
        <?php endif; ?>

        <label>Mô tả ngắn</label>
        <textarea name="short_desc" rows="3"
                  style="padding:10px; border:1px solid #ccc; border-radius:4px;"><?php echo htmlspecialchars($_POST['short_desc'] ?? $news['short_desc']); ?></textarea>

        <label>Nội dung chi tiết (hỗ trợ HTML)</label>
        <textarea name="content" rows="8"
                  style="padding:10px; border:1px solid #ccc; border-radius:4px;"><?php echo htmlspecialchars($_POST['content'] ?? $news['content']); ?></textarea>

        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
            <input type="checkbox" name="is_featured" value="1"
                   <?php echo (isset($_POST['is_featured']) || (!isset($_POST['title']) && $news['is_featured'])) ? 'checked' : ''; ?>>
            Đặt làm bài viết nổi bật (hiển thị to ở đầu trang Tin tức)
        </label>

        <div style="display:flex; gap:10px;">
            <button type="submit"
                    style="padding:10px 20px; background:#f0ad4e; color:#fff; border:none; border-radius:4px; cursor:pointer; font-size:15px;">
                Lưu thay đổi
            </button>
            <a href="?mod=admin&act=news"
               style="padding:10px 20px; background:#ccc; color:#333; border-radius:4px; line-height:1.5;">
                Hủy
            </a>
        </div>
    </form>
</div>

<?php get_footer(); ?>
