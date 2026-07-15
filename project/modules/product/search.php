<?php
get_header();

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$list_product = $keyword !== '' ? search_products($keyword) : array();
?>
<style>
    .list-item li { position: relative; padding-bottom: 40px; }
    .btn-compare {
        position: absolute; left: 0; right: 0; bottom: 6px; text-align: center;
        font-size: 12px; color: #555; text-decoration: none;
    }
    .btn-compare:hover { color: #e22929; }
    #search-empty { padding: 30px 0; color: #777; font-size: 14px; }
</style>

<div id="main-content-wp" class="category-product-page">
    <div class="wp-inner clearfix">
        <?php get_sidebar(); ?>
        <div id="content" class="fl-right">
            <div class="section list-cat">
                <div class="section-head">
                    <h3 class="section-title">
                        Kết quả tìm kiếm cho "<?php echo htmlspecialchars($keyword); ?>"
                    </h3>
                    <p class="section-desc">Có <?php echo count($list_product); ?> sản phẩm phù hợp</p>
                </div>
                <div class="section-detail">
                    <?php if (empty($list_product)): ?>
                        <p id="search-empty">Không tìm thấy sản phẩm nào phù hợp với từ khóa của bạn. Vui lòng thử từ khóa khác.</p>
                    <?php else: ?>
                    <ul class="list-item clearfix">
                        <?php foreach ($list_product as $value): ?>
                        <li>
                            <a href="<?php echo $value['url']; ?>" title="" class="thumb">
                                <img src=" <?php echo $value['avt']; ?>" alt="">
                            </a>
                            <a href="<?php echo $value['url']; ?>" title="" class="title"><?php echo $value['name_product']; ?></a>
                            <p class="price"><?php echo number_format($value['price'], 0, ',', '.'); ?>đ</p>
                            <a href="?mod=compare&act=add&id=<?php echo $value['id']; ?>" title="So sánh" class="btn-compare"><i class="fa fa-exchange"></i> So sánh</a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
