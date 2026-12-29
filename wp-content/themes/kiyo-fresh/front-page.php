<?php
wp_enqueue_style('kiyo-fresh-home', get_theme_file_uri('home.css'), ['kiyo-fresh'], filemtime(get_theme_file_path('home.css')));
get_header();
$kit = function_exists('kiyo_catalog_product') ? kiyo_catalog_product('kit') : null;
$kit_url = $kit && $kit->is_visible() ? $kit->get_permalink() : '#products';
$guide_url = function_exists('kiyo_guide_url') ? kiyo_guide_url() : '';
$about_url = function_exists('kiyo_page_url') ? kiyo_page_url('about') : '';
$whatsapp = function_exists('kiyo_whatsapp_url') ? kiyo_whatsapp_url() : get_theme_mod('kiyo_whatsapp');
$kit_image = $kit && $kit->is_visible() && $kit->get_image_id();
?>
<main id="main" class="kiyo-home">
<section class="shell kiyo-approved-hero" dir="<?php kiyo_out('ltr', 'rtl'); ?>" aria-labelledby="kiyo-home-heading">
    <div class="kiyo-hero-content">
        <div class="kiyo-approved-hero-copy">
            <p class="eyebrow" lang="en" dir="ltr">SHOE CARE · EGYPT</p>
            <h1 id="kiyo-home-heading">
                <?php kiyo_out('Care In', 'العناية في'); ?><br>
                <?php kiyo_out('Every', 'كل'); ?> <span><?php kiyo_out('Detail.', 'تفصيلة.'); ?></span>
            </h1>
            <p><?php kiyo_out('Ready-to-use shoe cleaning foam. No preparation or mixing.', 'فوم تنظيف جاهز للكوتشي، من غير تحضير ولا خلط.'); ?></p>
        </div>
        <div class="kiyo-approved-hero-actions">
            <a class="kiyo-home-button" href="<?php echo esc_url($kit_url); ?>"><?php kiyo_out('See Core Kit', 'شوف كيت كور'); ?><?php if ($kit && $kit->is_visible() && $kit->get_price() !== '') : ?> <?php kiyo_out('for', 'بـ'); ?> <?php echo wp_kses_post(wc_price($kit->get_price())); ?><?php endif; ?></a>
            <?php if ($about_url) : ?><a class="kiyo-home-button kiyo-approved-hero-story" href="<?php echo esc_url($about_url); ?>"><?php kiyo_out('Our story', 'حكايتنا'); ?></a><?php endif; ?>
        </div>
        <ul class="kiyo-hero-contents">
            <li><?php kiyo_out('KIYO Clean foam 150 ml', 'فوم كيو كلين 150 مل'); ?></li>
            <li><?php kiyo_out('Shoe Cleaning Brush', 'فرشة تنظيف الكوتشي'); ?></li>
            <li><?php kiyo_out('Microfiber Towel', 'فوطة ميكروفايبر'); ?></li>
        </ul>
    </div>
    <div class="kiyo-approved-hero-media">
        <div class="kiyo-hero-foam-label" lang="en" dir="ltr" role="img" aria-label="<?php kiyo_out('KIYO Foam Cleaner, 150 ml', 'لابل فوم كيو كلين، 150 مل'); ?>">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/kiyo-wordmark.svg')); ?>" width="1604" height="480" alt="">
            <div>
                <small>Premium Ready to Use Shoe Cleaner</small>
                <strong>FOAM <b>CLEANER</b></strong>
                <small>Tough on Dirt. Safe on Shoes</small>
            </div>
            <small class="kiyo-hero-foam-size">150 ml</small>
        </div>
        <div class="kiyo-hero-kit-preview">
            <?php if ($kit_image) : ?>
                <?php echo wp_get_attachment_image($kit->get_image_id(), 'large', false, ['fetchpriority' => 'high', 'sizes' => '(max-width: 760px) 42vw, 20vw']); ?>
            <?php else : ?>
                <span><?php kiyo_out('[Core Kit photo]', '[صورة الكيت الحقيقية]'); ?></span>
            <?php endif; ?>
        </div>
        <span class="kiyo-hero-ready"><?php kiyo_out('Ready to use', 'جاهز للاستخدام'); ?></span>
    </div>
</section>
<?php get_template_part('home', 'products', compact('kit', 'kit_url')); ?>

<div class="kiyo-approved-results"><div class="shell section"><?php kiyo_render_before_after([], [
    'heading' => kiyo_text('Drag and judge for yourself', 'اسحب وإنت اللي تحكم'),
    'highlight' => kiyo_text('for yourself', 'اللي تحكم'),
    'eyebrow' => kiyo_text('Before · After', 'قبل · بعد'),
    'description' => kiyo_text('Compare six materials before and after cleaning. Swipe left or right to explore.', 'تجربة حقيقية على ست خامات بنفس الخطوات الخمس، والصور من غير فلتر. اسحب يمين وشمال.'),
    'id' => 'results',
    'autoplay' => true,
]); ?>
</div></div>
<?php get_template_part('home', 'sections', compact('guide_url', 'about_url')); ?>
<?php get_template_part('home', 'expectations'); ?>
<?php get_template_part('videos'); ?>
<div class="shell section kiyo-home-faq-wrap">
    <?php get_template_part('home', 'faq'); ?>
</div>
<?php get_template_part('home', 'closing', compact('kit', 'kit_url', 'whatsapp')); ?>
</main><?php get_footer(); ?>


