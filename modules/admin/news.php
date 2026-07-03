<?php
if (!isset($_SESSION['user'])) {
    redirect('?mod=auth&act=login');
}
get_header();
global $pdo;

$stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC");
$news_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="content" style="padding: 20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>Quản lý tin tức</h2>
        <div style="display:flex; gap:10px;">
            <a href="?mod=admin&act=main"
               style="background:#555; color:#fff; padding:8px 16px; border-radius:4px;">
                ← Quản lý sản phẩm
            </a>
            <a href="?mod=admin&act=add_news"
               style="background:#e22929; color:#fff; padding:8px 16px; border-radius:4px;">
                + Thêm tin tức
            </a>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <p style="color:green; background:#f0fff0; padding:10px; border-radius:4px; margin-bottom:15px;">
            <?php
            $msgs = [
                'added'   => '✅ Thêm tin tức thành công!',
                'updated' => '✅ Cập nhật tin tức thành công!',
                'deleted' => '✅ Xóa tin tức thành công!',
            ];
            echo $msgs[$_GET['msg']] ?? '';
            ?>
        </p>
    <?php endif; ?>

    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <thead>
            <tr style="background:#f5f5f5;">
                <th style="padding:10px; border:1px solid #ddd;">ID</th>
                <th style="padding:10px; border:1px solid #ddd;">Ảnh</th>
                <th style="padding:10px; border:1px solid #ddd;">Tiêu đề</th>
                <th style="padding:10px; border:1px solid #ddd;">Nổi bật</th>
                <th style="padding:10px; border:1px solid #ddd;">Lượt xem</th>
                <th style="padding:10px; border:1px solid #ddd;">Ngày đăng</th>
                <th style="padding:10px; border:1px solid #ddd;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($news_list as $n): ?>
            <tr>
                <td style="padding:8px; border:1px solid #ddd; text-align:center;"><?php echo $n['id']; ?></td>
                <td style="padding:8px; border:1px solid #ddd; text-align:center;">
                    <img src="<?php echo $n['thumbnail']; ?>" width="60" alt="" style="border-radius:4px;">
                </td>
                <td style="padding:8px; border:1px solid #ddd;"><?php echo htmlspecialchars($n['title']); ?></td>
                <td style="padding:8px; border:1px solid #ddd; text-align:center;">
                    <?php if ($n['is_featured']): ?>
                        <span style="background:#e22929; color:#fff; padding:3px 10px; border-radius:10px; font-size:12px;">Nổi bật</span>
                    <?php else: ?>
                        <span style="color:#999;">-</span>
                    <?php endif; ?>
                </td>
                <td style="padding:8px; border:1px solid #ddd; text-align:center;"><?php echo number_format($n['views'], 0, ',', '.'); ?></td>
                <td style="padding:8px; border:1px solid #ddd; text-align:center; white-space:nowrap;">
                    <?php echo date('d/m/Y', strtotime($n['created_at'])); ?>
                </td>
                <td style="padding:8px; border:1px solid #ddd; text-align:center; white-space:nowrap;">
                    <a href="?mod=admin&act=edit_news&id=<?php echo $n['id']; ?>"
                       style="color:#fff; background:#f0ad4e; padding:4px 10px; border-radius:3px; margin-right:5px;">Sửa</a>
                    <a href="?mod=admin&act=delete_news&id=<?php echo $n['id']; ?>"
                       style="color:#fff; background:#d9534f; padding:4px 10px; border-radius:3px;"
                       onclick="return confirm('Bạn có chắc muốn xóa bài viết này?')">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php get_footer(); ?>
