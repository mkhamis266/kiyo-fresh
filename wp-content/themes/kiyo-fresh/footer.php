<?php
$help_links = kiyo_footer_help_links();
$social_links = kiyo_social_links();
$shop_url = kiyo_store_shop_archive_url();
$guide_url = function_exists('kiyo_guide_url') ? kiyo_guide_url() : '';
$footer_links = [
    ['url' => $shop_url, 'label' => kiyo_text('All Products', 'كل المنتجات')],
    ['url' => add_query_arg('kiyo_group', 'kits', $shop_url), 'label' => kiyo_text('Kits', 'الكيتات')],
    ['url' => $guide_url, 'label' => kiyo_text('How to Use', 'خطوات الاستخدام')],
];
$footer_links = array_merge($footer_links, array_intersect_key($help_links, array_flip(['shipping-policy', 'returns-exchange-policy', 'contact'])));
$legal_links = array_intersect_key($help_links, array_flip(['privacy-policy', 'terms']));
?>
<footer id="contact" class="site-footer">
    <div class="shell">
        <div class="kiyo-footer-brand">
            <a class="kiyo-footer-wordmark" href="<?php echo esc_url(home_url('/')); ?>" lang="en" dir="ltr">KIYO</a>
            <p><?php kiyo_out('Care In Every Detail.', 'العناية في كل تفصيلة.'); ?></p>
        </div>
        <nav aria-label="<?php kiyo_out('Footer navigation', 'روابط الفوتر'); ?>">
            <ul class="kiyo-footer-links">
                <?php foreach ($footer_links as $link) : ?>
                    <?php if ($link['url']) : ?>
                        <li><a href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($link['label']); ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
            <?php if (!array_diff_key($help_links, ['contact' => true]) && has_nav_menu('footer')) : ?>
                <?php wp_nav_menu(['theme_location' => 'footer', 'fallback_cb' => false, 'menu_class' => 'kiyo-footer-links', 'container' => false]); ?>
            <?php endif; ?>
        </nav>
        <?php kiyo_newsletter_form(); ?>
        <?php if ($social_links) : ?>
            <ul class="kiyo-footer-social" aria-label="<?php kiyo_out('Social media', 'مواقع التواصل الاجتماعي'); ?>">
                <?php foreach ($social_links as $label => $url) : ?>
                    <li><a lang="en" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <div class="kiyo-footer-signoff">
            <small><bdi dir="ltr">&copy; KIYO <?php echo esc_html(wp_date('Y')); ?></bdi> <span aria-hidden="true">·</span> <?php kiyo_out('Cash on delivery', 'الدفع عند الاستلام'); ?></small>
            <?php foreach ($legal_links as $link) : ?>
                <a href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($link['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</footer>

<?php if(function_exists('WC') && WC()->cart) : ?><dialog id="shopping-bag" aria-labelledby="shopping-bag-title">
  <header class="bag-header">
    <h2 id="shopping-bag-title"><?php kiyo_out('Your bag','حقيبتك'); ?></h2>
    <form method="dialog">
      <button class="bag-close" aria-label="<?php kiyo_out('Close bag','إغلاق الحقيبة'); ?>" autofocus><span class="bag-close-icon" aria-hidden="true"></span></button>
    </form>
  </header>
  <div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div>
  <div class="bag-empty">
    <div class="bag-empty-icon" aria-hidden="true"><span></span></div>
    <h3><?php kiyo_out('Your bag is empty','حقيبتك فارغة'); ?></h3>
    <a class="button" href="<?php echo esc_url(kiyo_shop()); ?>"><?php kiyo_out('Shop shoe care','تسوق منتجات العناية بالأحذية'); ?></a>
  </div>
</dialog><?php endif; ?>
<?php wp_footer(); ?></body></html>

