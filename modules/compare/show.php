<?php
get_header();
?>

<?php
$list_compare = get_list_compare();
?>

<style>
    #compare-wp .section-detail { overflow-x: auto; }
    table.table-compare { width: 100%; border-collapse: collapse; background: #fff; }
    table.table-compare td, table.table-compare th {
        border: 1px solid #e5e5e5; padding: 12px; text-align: center; vertical-align: top; min-width: 220px;
    }
    table.table-compare td.label-col, table.table-compare th.label-col {
        text-align: left; font-weight: 600; background: #f7f7f7; min-width: 140px; white-space: nowrap;
    }
    table.table-compare .compare-thumb { width: 120px; height: 120px; object-fit: contain; margin: 0 auto 10px; display: block; }
    table.table-compare .compare-name { display: block; font-weight: 600; color: #333; margin-bottom: 8px; text-decoration: none; }
    table.table-compare .compare-name:hover { color: #e22929; }
    table.table-compare .compare-price { color: #e22929; font-weight: 700; }
    table.table-compare .btn-remove-compare {
        display: inline-block; margin-top: 10px; padding: 4px 10px; font-size: 13px;
        color: #e22929; border: 1px solid #e22929; border-radius: 3px; text-decoration: none;
    }
    table.table-compare .btn-remove-compare:hover { background: #e22929; color: #fff; }
    #compare-alert { padding: 10px 15px; background: #fff3cd; border: 1px solid #ffe08a; color: #7a5b00; margin-bottom: 15px; border-radius: 3px; }
    #compare-empty { padding: 20px; text-align: center; color: #777; }
    #compare-actions { margin-top: 15px; }
    #compare-actions a {
        display: inline-block; padding: 8px 16px; background: #e22929; color: #fff;
        text-decoration: none; border-radius: 3px; font-size: 14px;
    }
</style>

<div id="main-content-wp" class="compare-page">
    <div class="section" id="breadcrumb-wp">
        <div class="wp-inner">
            <div class="section-detail">
                <h3 class="title">So sánh sản phẩm</h3>
            </div>
        </div>
    </div>
    <div id="wrapper" class="wp-inner clearfix">
        <div class="section" id="compare-wp">
            <div class="section-detail">

                <?php if (empty($list_compare)): ?>
                    <div id="compare-empty">
                        <p>Chưa có sản phẩm nào trong danh sách so sánh.</p>
                        <p>Hãy chọn "So sánh" tại các sản phẩm bạn quan tâm để bắt đầu (tối đa <?php echo COMPARE_MAX; ?> sản phẩm cùng danh mục).</p>
                    </div>
                <?php else: ?>
                    <table class="table-compare">
                        <tr>
                            <td class="label-col">Sản phẩm</td>
                            <?php foreach ($list_compare as $p): ?>
                                <td>
                                    <img class="compare-thumb" src="<?php echo $p['avt']; ?>" alt="">
                                    <a class="compare-name" href="<?php echo $p['url_detail']; ?>"><?php echo $p['name_product']; ?></a>
                                    <a href="<?php echo $p['url_delete']; ?>" class="btn-remove-compare" title="Xóa khỏi so sánh"><i class="fa fa-trash-o"></i> Xóa</a>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td class="label-col">Giá</td>
                            <?php foreach ($list_compare as $p): ?>
                                <td class="compare-price"><?php echo number_format($p['price'], 0, ',', '.'); ?>đ</td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td class="label-col">Mã sản phẩm</td>
                            <?php foreach ($list_compare as $p): ?>
                                <td><?php echo $p['code']; ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td class="label-col">Mô tả ngắn</td>
                            <?php foreach ($list_compare as $p): ?>
                                <td><?php echo $p['product_decs']; ?></td>
                            <?php endforeach; ?>
                        </tr>
                    </table>

                    <div id="compare-actions">
                        <a href="?mod=compare&act=delete_all" onclick="return confirm('Xóa toàn bộ danh sách so sánh?');">Xóa tất cả</a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php
get_footer();
?>
