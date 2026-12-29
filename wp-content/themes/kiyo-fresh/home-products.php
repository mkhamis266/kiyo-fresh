<?php
defined('ABSPATH') || exit;
$keys = kiyo_catalog_display_keys();
$captions = [
    'kit' => ['Foam + brush + towel', 'فوم + فرشة + فوطة'],
    'kit-fresh' => ['Core Kit + spray', 'كيت كور + سبراي'],
    'kit-complete' => ['Core Kit + Shield + spray', 'كيت كور + شيلد + سبراي'],
    'foam' => ['150 ml', '150 مل'],
    'towel' => ['Microfiber', 'ميكروفايبر'],
    'protection' => ['30 ml', '30 مل'],
    'fresh' => ['100 ml', '100 مل'],
];
?>
<section class="shell section kiyo-home-products" id="products" aria-labelledby="kiyo-products-heading">
    <header class="kiyo-products-heading">
        <h2 id="kiyo-products-heading"><?php kiyo_out('Products', 'المنتجات'); ?></h2>
        <?php if (class_exists('WooCommerce')) : ?>
            <a class="kiyo-products-link" href="<?php echo esc_url(kiyo_shop()); ?>"><?php kiyo_out('All products', 'كل المنتجات'); ?></a>
        <?php endif; ?>
    </header>
    <ul class="kiyo-catalog-grid">
        <?php foreach ($keys as $key) :
            $product = kiyo_catalog_product($key);
            if ($product && !$product->is_visible()) continue;
            $copy = kiyo_store_product_copy($key);
            $name = $product ? $product->get_name() : kiyo_text(...$copy['name']);
            $tag = $product ? 'a' : 'div';
            $is_kit = str_starts_with($key, 'kit');
            ?>
            <li id="kiyo-catalog-<?php echo esc_attr($key); ?>">
                <<?php echo $tag; ?> class="kiyo-catalog-card"<?php if ($product) : ?> href="<?php echo esc_url($product->get_permalink()); ?>"<?php endif; ?>>
                    <span class="kiyo-catalog-image">
                        <?php if ($is_kit) : ?><span class="kiyo-catalog-badge"><?php kiyo_out('Kit', 'كيت'); ?></span><?php endif; ?>
                        <?php if ($product && $product->get_image_id()) : ?>
                            <?php echo wp_get_attachment_image($product->get_image_id(), 'woocommerce_thumbnail', false, ['loading' => 'lazy', 'alt' => '']); ?>
                        <?php else : ?>
                            <span><?php kiyo_out('[Product photo]', '[صورة المنتج]'); ?></span>
                        <?php endif; ?>
                    </span>
                    <strong><?php echo esc_html($name); ?></strong>
                    <?php if (isset($captions[$key])) : ?><span class="kiyo-catalog-caption"><?php kiyo_out(...$captions[$key]); ?></span><?php endif; ?>
                    <?php if ($product && $product->get_price() !== '') : ?>
                        <span><?php echo wp_kses_post($product->get_price_html()); ?></span>
                    <?php elseif ($key === 'kit') : ?>
                        <span><?php kiyo_out('EGP 275', '275 جنيه'); ?></span>
                    <?php else : ?>
                        <span><?php kiyo_out('Price coming soon', 'السعر قريبًا'); ?></span>
                    <?php endif; ?>
                </<?php echo $tag; ?>>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
