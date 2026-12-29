<section class="kiyo-approved-story-band" aria-labelledby="kiyo-story-heading">
    <div class="shell kiyo-home-why">
        <div>
            <p class="eyebrow"><?php kiyo_out('Why KIYO', 'ليه KIYO؟'); ?></p>
            <h2 id="kiyo-story-heading">
                <?php kiyo_out('Your shoes say something about you.', 'كوتشك بيحكي عنك.'); ?>
                <span><?php kiyo_out('Care about the details.', 'اهتم بالتفاصيل.'); ?></span>
            </h2>
        </div>
        <div class="kiyo-home-why-copy">
            <p><?php kiyo_out('We made KIYO to keep shoe care simple. KIYO Clean foam, a Shoe Cleaning Brush, a Microfiber Towel, and a little patience.', 'KIYO اتعمل علشان العناية بالكوتشي تبقى بسيطة. فوم كيو كلين، وفرشة تنظيف الكوتشي، وفوطة ميكروفايبر، وشوية صبر.'); ?></p>
            <?php if ($args['about_url']) : ?>
                <a class="kiyo-home-button" href="<?php echo esc_url($args['about_url']); ?>"><?php kiyo_out('Read our story', 'اقرا حكايتنا'); ?></a>
            <?php endif; ?>
        </div>
    </div>
</section>
