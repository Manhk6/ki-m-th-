<?php get_header(); get_sidebar(); ?>

<div id="content" class="fl-right">
    <div id="news-detail-wp" style="padding: 0 10px;">

        <?php
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $news = get_news_detail($id);

        if (!$news) {
            echo "<p>Bài viết không tồn tại.</p>";
            get_footer();
            exit;
        }
        ?>

        <div class="breadcrumb" style="font-size:14px; color:#666; margin-bottom:10px;">
            <a href="?mod=news&act=main" style="color:#666; text-decoration:none;">Tin tức</a> /
            <?php echo $news['title']; ?>
        </div>

        <h1 style="font-size:24px; margin-bottom:14px; color:#222; line-height:1.4;">
            <?php echo $news['title']; ?>
        </h1>

        <div style="font-size:13px; color:#999; display:flex; gap:16px; align-items:center; margin-bottom:20px; border-bottom:1px solid #eee; padding-bottom:16px;">
            <span><?php echo format_news_date($news['created_at']); ?></span>
            <span><i class="fa fa-comment-o"></i> <?php echo $news['comments']; ?> bình luận</span>
            <span><i class="fa fa-eye"></i> <?php echo format_views($news['views']); ?> lượt xem</span>
        </div>

        <div class="news-content" style="font-size:16px; line-height:1.8; color:#333; max-width:800px;">
            <?php echo $news['content']; ?>
        </div>

        <div style="margin-top:30px;">
            <a href="?mod=news&act=main"
               style="display:inline-block; padding:10px 20px; background:#c0392b; color:#fff; border-radius:4px; text-decoration:none;">
                ← Quay lại Tin tức
            </a>
        </div>

    </div>
</div>

<?php get_footer(); ?>
