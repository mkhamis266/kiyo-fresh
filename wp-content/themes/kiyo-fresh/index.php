<?php get_header(); ?>
<main>
    <?php while (have_posts()) : the_post(); ?>
        <article>
            <?php if (function_exists('is_checkout') && (is_cart() || is_checkout()) && !is_wc_endpoint_url()) : ?>
                <header class="kiyo-page-header">
                    <div class="shell">
                        <?php kiyo_store_hero_heading(
                            'Cart & Checkout', 'Cart & Checkout', 'السلة', 'والدفع',
                            is_checkout() ? kiyo_text('Review your order and send your delivery details. You pay cash to the courier on delivery.', 'راجع طلبك، وابعت بيانات التوصيل. الدفع كاش للمندوب عند الاستلام.') : ''
                        ); ?>
                    </div>
                </header>
                <div class="shell section"><?php the_content(); ?></div>
            <?php elseif (is_page()) : ?>
                <header class="kiyo-page-header">
                    <div class="shell">
                        <?php get_template_part('template-parts/page-heading', null, ['title' => get_the_title()]); ?>
                    </div>
                </header>
                <div class="shell section"><?php the_content(); ?></div>
            <?php else : ?>
                <div class="shell section">
                    <h1><?php the_title(); ?></h1>
                    <?php the_content(); ?>
                </div>
            <?php endif; ?>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
