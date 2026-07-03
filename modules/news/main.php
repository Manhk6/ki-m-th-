<?php get_header(); get_sidebar(); ?>

<div id="content" class="fl-right">
    <div id="news-page-wp" style="padding: 0 10px;">

        <!-- Breadcrumb -->
        <div class="breadcrumb" style="font-size:14px; color:#666; margin-bottom:10px;">
            Tin tức
        </div>
        <h1 style="font-size:26px; margin-bottom:20px; color:#222;">Tin tức</h1>

        <div style="display:flex; gap:24px; align-items:flex-start; flex-wrap:wrap;">

            <!-- CỘT TRÁI: Bài nổi bật + danh sách bài viết -->
            <div style="flex:1; min-width:320px;">

                <?php
                $featured = get_featured_news();
                $list_news = get_list_news(8);
                ?>

                <div style="display:flex; gap:20px; margin-bottom:30px; flex-wrap:wrap;">

                    <!-- Bài nổi bật bên trái -->
                    <?php if ($featured): ?>
                    <div style="flex: 0 0 280px;">
                        <a href="<?php echo $featured['url']; ?>" style="display:block;">
                            <img src="<?php echo $featured['thumbnail']; ?>" alt=""
                                 style="width:100%; height:220px; object-fit:cover; border-radius:6px;">
                        </a>
                        <h3 style="margin-top:12px; font-size:16px; line-height:1.4;">
                            <a href="<?php echo $featured['url']; ?>" style="color:#222; text-decoration:none;">
                                <?php echo $featured['title']; ?>
                            </a>
                        </h3>
                        <p style="font-size:13px; color:#666; margin-top:6px;">
                            <?php echo mb_substr($featured['short_desc'], 0, 100, 'UTF-8'); ?>...
                        </p>
                    </div>
                    <?php endif; ?>

                    <!-- Danh sách bài viết bên phải bài nổi bật -->
                    <div style="flex:1; min-width:280px;">
                        <?php foreach (array_slice($list_news, 0, 1) as $item): ?>
                        <div style="margin-bottom:20px;">
                            <h3 style="font-size:18px; margin-bottom:10px;">
                                <a href="<?php echo $item['url']; ?>" style="color:#c0392b; text-decoration:none; font-weight:bold;">
                                    <?php echo $item['title']; ?>
                                </a>
                            </h3>
                            <div style="display:flex; gap:14px;">
                                <a href="<?php echo $item['url']; ?>" style="flex:0 0 160px;">
                                    <img src="<?php echo $item['thumbnail']; ?>" alt=""
                                         style="width:100%; height:100px; object-fit:cover; border-radius:4px;">
                                </a>
                                <div style="flex:1;">
                                    <p style="font-size:14px; color:#444; margin:0 0 10px;">
                                        <?php echo mb_substr($item['short_desc'], 0, 130, 'UTF-8'); ?>...
                                    </p>
                                    <div style="font-size:13px; color:#999; display:flex; gap:14px; align-items:center;">
                                        <span><?php echo format_news_date($item['created_at']); ?></span>
                                        <span><i class="fa fa-comment-o"></i> <?php echo $item['comments']; ?></span>
                                        <span><i class="fa fa-eye"></i> <?php echo format_views($item['views']); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Danh sách bài viết còn lại (full width) -->
                <?php foreach (array_slice($list_news, 1) as $item): ?>
                <div style="display:flex; gap:14px; margin-bottom:24px; border-bottom:1px solid #eee; padding-bottom:20px;">
                    <a href="<?php echo $item['url']; ?>" style="flex:0 0 180px;">
                        <img src="<?php echo $item['thumbnail']; ?>" alt=""
                             style="width:100%; height:110px; object-fit:cover; border-radius:4px;">
                    </a>
                    <div style="flex:1;">
                        <h3 style="font-size:17px; margin:0 0 8px;">
                            <a href="<?php echo $item['url']; ?>" style="color:#222; text-decoration:none;">
                                <?php echo $item['title']; ?>
                            </a>
                        </h3>
                        <p style="font-size:14px; color:#444; margin:0 0 10px;">
                            <?php echo mb_substr($item['short_desc'], 0, 130, 'UTF-8'); ?>...
                        </p>
                        <div style="font-size:13px; color:#999; display:flex; gap:14px; align-items:center;">
                            <span><?php echo format_news_date($item['created_at']); ?></span>
                            <span><i class="fa fa-comment-o"></i> <?php echo $item['comments']; ?></span>
                            <span><i class="fa fa-eye"></i> <?php echo format_views($item['views']); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>

            <!-- CỘT PHẢI: Sản phẩm hot -->
            <div style="flex: 0 0 280px;">
                <h3 style="font-size:16px; color:#c0392b; border-bottom:2px solid #c0392b; padding-bottom:10px; margin-bottom:16px;">
                    SẢN PHẨM HOT
                </h3>
                <?php
                $hot_products = get_all_products();
                $hot_products = array_slice($hot_products, 0, 4);
                foreach ($hot_products as $product):
                    $detail = get_detail_product_byID($product['id']);
                ?>
                <div style="display:flex; gap:12px; margin-bottom:16px; align-items:center;">
                    <a href="<?php echo $detail['url_detailCart']; ?>" style="flex:0 0 60px;">
                        <img src="<?php echo $detail['avt']; ?>" alt=""
                             style="width:100%; height:60px; object-fit:cover; border-radius:4px;">
                    </a>
                    <div>
                        <a href="<?php echo $detail['url_detailCart']; ?>"
                           style="font-size:14px; color:#222; text-decoration:none; font-weight:500; display:block; margin-bottom:4px;">
                            <?php echo $detail['name_product']; ?>
                        </a>
                        <span style="color:#c0392b; font-weight:bold; font-size:14px;">
                            <?php echo number_format($detail['price'], 0, ',', '.'); ?> đ
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</div>

<?php get_footer(); ?>
