<?php get_header(); ?>
<main>
    <?php if (is_shop()) : ?>
        <header class="kiyo-page-header kiyo-store-hero">
            <div class="shell">
                <?php kiyo_store_hero_heading(
                    'Shop', 'All Products', 'كل', 'المنتجات',
                    kiyo_text('Ready-made kits, or single products. Pick what suits your shoes.', 'كيتات جاهزة، أو منتجات لوحدها. اختار اللي يناسب كوتشك.')
                ); ?>
                <?php kiyo_store_render_shop_filters(); ?>
                <?php woocommerce_result_count(); ?>
            </div>
        </header>
    <?php endif; ?>
    <div class="shell section"><?php woocommerce_content(); ?></div>
</main>
<?php get_footer(); ?>
