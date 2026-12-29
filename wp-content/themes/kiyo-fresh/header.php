<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<?php if (is_front_page()) :
    $sale_text = trim(get_theme_mod(
        kiyo_text('kiyo_sale_bar_text', 'kiyo_sale_bar_text_ar'),
        kiyo_text(KIYO_DEFAULT_SALE_TEXT, KIYO_DEFAULT_SALE_TEXT_AR)
    ));
    if (get_theme_mod('kiyo_sale_bar_visible', true) && $sale_text !== '') :
?>
<div class="announcement sale-bar">
    <span class="sale-bar-message" dir="auto"><?php echo esc_html($sale_text); ?></span>
    <div class="sale-bar-track" aria-hidden="true">
        <?php for ($group = 0; $group < 2; $group++) : ?>
            <div class="sale-bar-group">
                <?php for ($repeat = 0; $repeat < 5; $repeat++) : ?>
                    <span dir="auto"><?php echo esc_html($sale_text); ?></span>
                <?php endfor; ?>
            </div>
        <?php endfor; ?>
    </div>
</div>
<?php endif; else : ?>
<div class="announcement"><?php echo esc_html(get_theme_mod('kiyo_'.kiyo_text('announcement_en','announcement_ar')) ?: kiyo_text('Care In Every Detail','العناية في كل تفصيلة')); ?></div>
<?php endif; ?>
<?php
$home_url = home_url('/');
$language_link = kiyo_language_link();
$has_woocommerce = function_exists('wc_get_cart_url');
?>
<header class="site-header">
    <div class="shell header-inner">
        <a class="header-brand" href="<?php echo esc_url($home_url); ?>">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/kiyo-wordmark.svg')); ?>" alt="KIYO" width="1604" height="480">
        </a>
        <button type="button" class="header-icon header-menu-toggle" aria-label="<?php kiyo_out('Open menu', 'افتح القائمة'); ?>" aria-controls="mobile-navigation" aria-expanded="false" aria-haspopup="dialog" hidden>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
        </button>
        <nav class="header-nav" aria-label="<?php kiyo_out('Main navigation', 'التنقل الرئيسي'); ?>">
            <ul class="kiyo-default-menu"><?php kiyo_nav_links(); ?></ul>
        </nav>
        <div class="utility">
            <?php if ($language_link) : ?>
                <div class="header-language">
                    <a class="kiyo-language-link" href="<?php echo esc_url($language_link['url']); ?>"
                        hreflang="<?php echo esc_attr($language_link['code']); ?>" lang="<?php echo esc_attr($language_link['code']); ?>">
                        <?php echo esc_html($language_link['label']); ?>
                    </a>
                </div>
            <?php endif; ?>
            <details class="header-disclosure header-search">
                <summary class="header-icon" aria-label="<?php kiyo_out('Search', 'بحث'); ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.75"/><path d="m16 16 5 5"/></svg>
                </summary>
                <form role="search" action="<?php echo esc_url($home_url); ?>" method="get">
                    <input type="search" name="s" required aria-label="<?php kiyo_out('Search', 'بحث'); ?>" placeholder="<?php kiyo_out('Search', 'بحث'); ?>">
                    <?php if ($has_woocommerce) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
                    <button type="submit" class="button"><?php kiyo_out('Search', 'بحث'); ?></button>
                </form>
            </details>
            <?php if ($has_woocommerce) : ?>
                <a class="header-icon" href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" aria-label="<?php kiyo_out('Account', 'حسابي'); ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="6.5" r="3.5"/><path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2Z"/></svg>
                </a>
                <a class="header-icon" data-bag aria-haspopup="dialog" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="<?php kiyo_out('Bag', 'الحقيبة'); ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 4h15L21 18a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3Z"/><path d="M8 4v2a4 4 0 0 0 8 0V4"/></svg>
                    <?php echo kiyo_cart_badge(); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>
<dialog id="mobile-navigation" class="mobile-navigation" aria-labelledby="mobile-navigation-title">
    <div class="mobile-navigation-header">
        <h2 id="mobile-navigation-title"><?php kiyo_out('Menu', 'القائمة'); ?></h2>
        <form method="dialog">
            <button type="submit" class="header-icon" aria-label="<?php kiyo_out('Close menu', 'أغلق القائمة'); ?>" autofocus>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </form>
    </div>
</dialog>

