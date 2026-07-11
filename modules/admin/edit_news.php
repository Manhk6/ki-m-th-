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
    $thumbnail   = trim($_POST['thumbnail'] ?? ''); // link URL mới nếu có
    $short_desc  = trim($_POST['short_desc']);
    $content     = trim($_POST['content']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $has_file    = isset($_FILES['thumbnail_file']) && $_FILES['thumbnail_file']['error'] === 0;

    if (empty($title) || (empty($thumbnail) && !$has_file && empty($news['thumbnail']))) {
        $error = "Vui lòng điền tiêu đề và ảnh đại diện!";
    } else {

        // Xử lý upload ảnh mới nếu có chọn file
        if ($has_file) {
            $file    = $_FILES['thumbnail_file'];
            $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

            if (!in_array($ext, $allowed)) {
                $error = "Chỉ chấp nhận file ảnh: jpg, jpeg, png, webp, gif!";
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                $error = "Ảnh không được vượt quá 5MB!";
            } else {
                $upload_dir = 'public/images/news/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $filename = time() . '_' . uniqid() . '.' . $ext;
                $dest     = $upload_dir . $filename;
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $thumbnail = $dest; // ưu tiên ảnh vừa upload
                } else {
                    $error = "Upload ảnh thất bại, thử lại!";
                }
            }
        }

        // Không upload file mới và không dán link mới -> giữ nguyên ảnh cũ
        if (empty($error) && empty($thumbnail)) {
            $thumbnail = $news['thumbnail'];
        }

        if (empty($error)) {
            if ($is_featured) {
                $pdo->prepare("UPDATE news SET is_featured = 0 WHERE id != ?")->execute([$id]);
            }

            $stmt = $pdo->prepare("UPDATE news SET title=?, thumbnail=?, short_desc=?, content=?, is_featured=? WHERE id=?");
            $stmt->execute([$title, $thumbnail, $short_desc, $content, $is_featured, $id]);
            redirect('?mod=admin&act=news&msg=updated');
        }
    }
}
?>

<div id="content" style="max-width:700px; margin:30px auto; padding:0 20px;">
    <h2 style="margin-bottom:20px;">Sửa tin tức</h2>

    <?php if ($error): ?>
        <p style="color:red; margin-bottom:15px;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:12px;">

        <label>Tiêu đề bài viết <span style="color:red">*</span></label>
        <input type="text" name="title"
               value="<?php echo htmlspecialchars($_POST['title'] ?? $news['title']); ?>"
               style="padding:10px; border:1px solid #ccc; border-radius:4px;">

        <label>Ảnh đại diện <span style="color:red">*</span></label>
        <div style="border:1px solid #ccc; border-radius:4px; padding:15px; background:#fafafa;">
            <p style="margin-bottom:8px; font-size:13px; color:#666;">Để trống cả hai mục dưới để giữ ảnh hiện tại.</p>

            <!-- Cách 1: Upload từ máy -->
            <label style="font-weight:bold; font-size:13px;">📁 Upload ảnh mới từ máy tính:</label>
            <input type="file" name="thumbnail_file" accept="image/*"
                   style="display:block; margin:6px 0 12px; padding:6px; border:1px solid #ddd; border-radius:4px; width:100%;"
                   onchange="previewImage(this)">

            <!-- Preview ảnh: mặc định hiển thị ảnh hiện tại -->
            <img id="preview" src="<?php echo $news['thumbnail'] ? htmlspecialchars($news['thumbnail']) : ''; ?>" alt=""
                 style="<?php echo $news['thumbnail'] ? '' : 'display:none;'; ?> max-width:150px; border-radius:4px; margin-bottom:10px;">

            <!-- Cách 2: Dán link URL mới -->
            <label style="font-weight:bold; font-size:13px;">🔗 Hoặc dán link URL ảnh mới:</label>
            <input type="text" name="thumbnail" placeholder="https://example.com/image.jpg"
                   value="<?php echo htmlspecialchars($_POST['thumbnail'] ?? ''); ?>"
                   style="display:block; width:100%; padding:8px; border:1px solid #ddd; border-radius:4px; margin-top:6px;"
                   oninput="previewUrl(this.value)">
        </div>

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

<script>
function previewImage(input) {
    const preview = document.getElementById('preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function previewUrl(url) {
    const preview = document.getElementById('preview');
    if (url) {
        preview.src = url;
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}
</script>

<?php get_footer(); ?>
