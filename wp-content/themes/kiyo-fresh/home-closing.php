<?php
$closing_kit = $args['kit'] ?? null;
$kit_price = $closing_kit && $closing_kit->is_visible() && $closing_kit->get_price() !== ''
    ? wc_price($closing_kit->get_price())
    : '';
?>
<section class="shell section kiyo-home-closing">
    <p class="eyebrow" lang="en">CARE IN EVERY DETAIL</p>
    <h2><?php kiyo_out('Your shoes deserve care in every detail.', 'كوتشك يستاهل عناية في كل تفصيلة.'); ?></h2>
    <p class="kiyo-home-closing-copy"><?php kiyo_out('Start with Core Kit: KIYO Clean foam, shoe cleaning brush and microfiber towel in one box.', 'ابدأ بكيت كور: فوم كيو كلين وفرشة تنظيف الكوتشي وفوطة ميكروفايبر في علبة واحدة.'); ?></p>
    <a class="kiyo-home-button" href="<?php echo esc_url($args['kit_url']); ?>">
        <span><?php kiyo_out('See Core Kit', 'شوف كيت كور'); ?><?php if ($kit_price !== '') : ?>
            <?php kiyo_out('for', 'بـ'); ?> <bdi><?php echo wp_kses_post($kit_price); ?></bdi>
        <?php endif; ?></span>
    </a>
    <?php if ($social_links = kiyo_social_links()) : ?>
        <div class="kiyo-home-closing-social">
            <span><?php kiyo_out('Follow us', 'تابعنا'); ?></span>
            <div class="kiyo-home-closing-social-links">
                <?php foreach ($social_links as $label => $url) : ?>
                    <a lang="en" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
<div class="kiyo-home-mobile-actions">
    <a class="kiyo-home-button" href="<?php echo esc_url($args['kit_url']); ?>"><?php kiyo_out('Core Kit', 'كيت كور'); ?><?php if ($kit_price !== '') : ?> · <?php echo wp_kses_post($kit_price); ?><?php endif; ?></a>
    <?php if ($args['whatsapp']) : ?>
        <a class="kiyo-home-button" href="<?php echo esc_url($args['whatsapp']); ?>"><?php kiyo_out('WhatsApp', 'واتساب'); ?></a>
    <?php endif; ?>
</div>
