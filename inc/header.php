<!DOCTYPE html>
<html>
    <head>
        <title>WA Store</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="public/css/bootstrap/bootstrap-theme.min.css" rel="stylesheet" type="text/css"/>
        <link href="public/css/bootstrap/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="public/reset.css" rel="stylesheet" type="text/css"/>
        <link href="public/css/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
        <link href="public/style.css" rel="stylesheet" type="text/css"/>
        <link href="public/responsive.css" rel="stylesheet" type="text/css"/>
        <script src="public/js/jquery-2.2.4.min.js" type="text/javascript"></script>
        <script src="public/js/bootstrap/bootstrap.min.js" type="text/javascript"></script>
        <script src="public/js/main.js" type="text/javascript"></script>
        <style>
            #user-nav { float: right; padding: 18px 10px; font-size: 14px; }
            #user-nav a { color: #e22929; margin-left: 10px; }
            #user-nav span { color: #555; }
            #top-link-nav { float: right; padding: 18px 16px; font-size: 14px; }
            #top-link-nav a { color: #555; margin-left: 18px; text-decoration: none; font-weight: 600; }
            #top-link-nav a:hover { color: #e22929; }
            #top-link-nav a.active { color: #e22929; }
            #compare-wp-icon { float: right; padding: 18px 10px; font-size: 14px; }
            #compare-wp-icon a { color: #555; text-decoration: none; }
            #compare-wp-icon a:hover { color: #e22929; }
            #compare-wp-icon i { font-size: 18px; margin-right: 4px; }
            #compare-wp-icon .compare-count {
                display: inline-block; min-width: 16px; padding: 0 4px; background: #e22929; color: #fff;
                border-radius: 8px; font-size: 11px; text-align: center; vertical-align: top;
            }
        </style>
    </head>
    <body>
        <div id="site">
            <?php if (!empty($_SESSION['compare_msg'])): ?>
                <div id="global-flash-msg" style="background:#fff3cd;border-bottom:1px solid #ffe08a;color:#7a5b00;padding:10px 20px;text-align:center;font-size:14px;">
                    <?php echo htmlspecialchars($_SESSION['compare_msg']); unset($_SESSION['compare_msg']); ?>
                </div>
            <?php endif; ?>
            <div id="container">
                <div id="header-wp" class="clearfix">
                    <div class="wp-inner">
                        <a href="?" title="" id="logo" class="fl-left">WA STORE</a>
                        <div id="btn-respon" class="fl-right"><i class="fa fa-bars" aria-hidden="true"></i></div>

                        <!-- Giỏ hàng -->
                        <div id="cart-wp" class="fl-right">
                            <a href="?mod=cart&act=show" title="" id="btn-cart">
                                <span id="icon"><img src="public/images/icon-cart.png" alt=""></span>
                                <span id="num"><?php if (isset($_SESSION['cart']['buy'])) {
                                    echo $_SESSION['cart']['infor']['num_order'];
                                } ?></span>
                            </a>
                        </div>

                        <!-- So sánh sản phẩm -->
                        <div id="compare-wp-icon">
                            <a href="?mod=compare&act=show" title="So sánh sản phẩm">
                                <i class="fa fa-exchange" aria-hidden="true"></i>So sánh
                                <?php if (function_exists('count_compare') && count_compare() > 0): ?>
                                    <span class="compare-count"><?php echo count_compare(); ?></span>
                                <?php endif; ?>
                            </a>
                        </div>

                        <!-- Link Tin tức -->
                        <div id="top-link-nav" class="fl-right">
                            <a href="?mod=tradein&act=main" title="Thu mua máy cũ">THU MUA MÁY CŨ</a>
                            <a href="?mod=news&act=main" title="Tin tức">TIN TỨC</a>
                        </div>

                        <!-- Đăng nhập / Đăng xuất -->
                        <div id="user-nav" class="fl-right">
                            <?php if (isset($_SESSION['user'])): ?>
                                <span>Xin chào, <strong><?php echo htmlspecialchars($_SESSION['user']['full_name']); ?></strong></span>
                                <a href="?mod=auth&act=logout">Đăng xuất</a>
                            <?php else: ?>
                                <a href="?mod=auth&act=login">Đăng nhập</a>
                                <a href="?mod=auth&act=register">Đăng ký</a>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
