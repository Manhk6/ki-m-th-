<?php
if (!isset($_SESSION['user'])) {
    redirect('?mod=auth&act=login');
}
get_header();
$rows = get_all_tradein_rows();
?>

<div id="content" style="padding: 20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>Quản lý bảng giá thu mua máy cũ</h2>
        <div style="display:flex; gap:10px;">
            <a href="?mod=admin&act=main"
               style="background:#5bc0de; color:#fff; padding:8px 16px; border-radius:4px;">
                ← Quản lý sản phẩm
            </a>
            <a href="?mod=admin&act=add_tradein"
               style="background:#e22929; color:#fff; padding:8px 16px; border-radius:4px;">
                + Thêm dòng giá
            </a>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <p style="color:green; background:#f0fff0; padding:10px; border-radius:4px; margin-bottom:15px;">
            <?php
            $msgs = [
                'added'   => '✅ Thêm dòng giá thành công!',
                'updated' => '✅ Cập nhật dòng giá thành công!',
                'deleted' => '✅ Xóa dòng giá thành công!',
            ];
            echo $msgs[$_GET['msg']] ?? '';
            ?>
        </p>
    <?php endif; ?>

    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <thead>
            <tr style="background:#f5f5f5;">
                <th style="padding:10px; border:1px solid #ddd;">ID</th>
                <th style="padding:10px; border:1px solid #ddd;">Model</th>
                <th style="padding:10px; border:1px solid #ddd;">Dung lượng</th>
                <th style="padding:10px; border:1px solid #ddd;">Giá thu (đồng)</th>
                <th style="padding:10px; border:1px solid #ddd;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
            <tr>
                <td style="padding:8px; border:1px solid #ddd; text-align:center;"><?php echo $r['id']; ?></td>
                <td style="padding:8px; border:1px solid #ddd;"><?php echo htmlspecialchars($r['model']); ?></td>
                <td style="padding:8px; border:1px solid #ddd;"><?php echo htmlspecialchars($r['storage']); ?></td>
                <td style="padding:8px; border:1px solid #ddd; color:#e22929;">
                    <?php echo number_format($r['price'], 0, ',', '.'); ?> đ
                </td>
                <td style="padding:8px; border:1px solid #ddd; text-align:center;">
                    <a href="?mod=admin&act=edit_tradein&id=<?php echo $r['id']; ?>"
                       style="color:#fff; background:#f0ad4e; padding:4px 10px; border-radius:3px; margin-right:5px;">Sửa</a>
                    <a href="?mod=admin&act=delete_tradein&id=<?php echo $r['id']; ?>"
                       style="color:#fff; background:#d9534f; padding:4px 10px; border-radius:3px;"
                       onclick="return confirm('Bạn có chắc muốn xóa dòng giá này?')">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($rows)): ?>
            <tr>
                <td colspan="5" style="padding:16px; text-align:center; color:#888;">Chưa có dòng giá nào.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php get_footer(); ?>
