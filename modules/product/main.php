<?php
get_header();

?>
<style>
    .list-item li { position: relative; padding-bottom: 40px; }
    .btn-compare {
        position: absolute; left: 0; right: 0; bottom: 6px; text-align: center;
        font-size: 12px; color: #555; text-decoration: none;
    }
    .btn-compare:hover { color: #e22929; }
    #brand-tabs { list-style: none; margin: 0 0 15px; padding: 0; display: flex; flex-wrap: wrap; gap: 8px; border-bottom: 1px solid #eee; padding-bottom: 12px; }
    #brand-tabs li { margin: 0; }
    #brand-tabs a {
        display: inline-block; padding: 6px 16px; border: 1px solid #ddd; border-radius: 20px;
        color: #555; text-decoration: none; font-size: 13px; font-weight: 600;
    }
    #brand-tabs a:hover { border-color: #e22929; color: #e22929; }
    #brand-tabs a.active { background: #e22929; border-color: #e22929; color: #fff; }
</style>

<?php
$id_cat = (int) $_GET['id_cat'];
$brand = isset($_GET['brand']) ? trim($_GET['brand']) : '';
$cat_name = get_cat_byId($id_cat);
$list_brands = get_distinct_brands_by_catId($id_cat);
$list_product_byId = get_list_product_by_catId($id_cat, $brand);
?>

<div id="main-content-wp" class="category-product-page">
    <div class="wp-inner clearfix">
        <?php get_sidebar(); ?>
        <div id="content" class="fl-right">
            <div class="section list-cat">
                <div class="section-head">
                    <h3 class="section-title">
                        <?php echo $cat_name['name_cat']; ?>
                    </h3>
                    <p class="section-desc">Có <?php echo count($list_product_byId); ?> sản phẩm trong mục này</p>
                </div>
                <div class="section-detail">
                    <?php if (!empty($list_brands)): ?>
                    <ul id="brand-tabs">
                        <li><a href="?mod=product&act=main&id_cat=<?php echo $id_cat; ?>" class="<?php echo $brand === '' ? 'active' : ''; ?>">Tất cả</a></li>
                        <?php foreach ($list_brands as $b): ?>
                        <li><a href="?mod=product&act=main&id_cat=<?php echo $id_cat; ?>&brand=<?php echo urlencode($b); ?>" class="<?php echo $brand === $b ? 'active' : ''; ?>"><?php echo htmlspecialchars($b); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                    <ul class="list-item clearfix">
                        <?php
                        // show_array($list_product_byId);
                        foreach ($list_product_byId as $value) {
                            
                                ?>
                                <li>
                                    <a href="<?php echo $value['url'] ?>" title="" class="thumb">
                                        <img src=" <?php echo $value['avt']; ?>" alt="">
                                    </a>
                                    <a href="<?php echo $value['url'] ?>" title="" class="title"><?php echo $value['name_product'] ?></a>
                                    <p class="price"><?php echo number_format($value['price'], 0, ',', '.'); ?>đ</p>
                                    <a href="?mod=compare&act=add&id=<?php echo $value['id']; ?>" title="So sánh" class="btn-compare"><i class="fa fa-exchange"></i> So sánh</a>
                                </li>
                                <?php
                            }
                        ?>

                    </ul>
                </div>
            </div>
            <div class="section" id="pagenavi-wp">
                <div class="section-detail">
                    <ul id="list-pagenavi">
                        <li class="active">
                            <a href="" title="">1</a>
                        </li>
                        <li>
                            <a href="" title="">2</a>
                        </li>
                        <li>
                            <a href="" title="">3</a>
                        </li>
                    </ul>
                    <a href="" title="" class="next-page"><i class="fa fa-angle-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();
?>