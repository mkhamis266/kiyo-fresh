<?php
defined('ABSPATH') || exit;

function kiyo_localized_page_link($page_id, $allow_preview = false) {
    if ($page_id && function_exists('pll_get_post')) {
        $page_id = pll_get_post($page_id);
    } elseif ($page_id) {
        $page_id = apply_filters('wpml_object_id', $page_id, 'page', false);
    }
    if (!$page_id || post_password_required($page_id)) {
        return '';
    }
    $status = get_post_status($page_id);
    if ($status === 'publish') {
        return get_permalink($page_id);
    }
    return $allow_preview && in_array($status, ['draft', 'pending'], true) && current_user_can('edit_post', $page_id)
        ? get_preview_post_link($page_id)
        : '';
}

function kiyo_page_url($slug, $allow_preview = false) {
    $page = get_page_by_path($slug);
    $url = kiyo_localized_page_link($page ? $page->ID : 0, $allow_preview);
    $templates = [
        'about' => 'page-kiyo-about.php',
        'how-to-use' => 'page-how-to-use.php',
        'contact' => 'page-kiyo-contact.php',
    ];
    if ($url || !isset($templates[$slug])) {
        return $url;
    }
    $pages = get_posts([
        'post_type' => 'page',
        'post_status' => $allow_preview && current_user_can('edit_pages') ? ['publish', 'draft', 'pending'] : 'publish',
        'numberposts' => -1,
        'fields' => 'ids',
        'meta_key' => '_wp_page_template',
        'meta_value' => $templates[$slug],
        'suppress_filters' => false,
    ]);
    foreach ($pages as $id) {
        $url = kiyo_localized_page_link($id, $allow_preview);
        if ($url) {
            return $url;
        }
    }
    return '';
}

function kiyo_whatsapp_url() {
    return get_theme_mod('kiyo_whatsapp', '');
}

function kiyo_nav_links() {
    $about_url = kiyo_page_url('about', current_user_can('edit_pages'));
    $guide_url = kiyo_guide_url();
    $products_url = function_exists('wc_get_page_permalink') ? kiyo_shop() : home_url('/#products');
    $links = [
        [$products_url, kiyo_text('Products', 'المنتجات'), function_exists('is_shop') && is_shop()],
        [$guide_url, kiyo_text('How to Use', 'خطوات الاستخدام'), is_page() && $guide_url === get_permalink()],
        [$about_url, kiyo_text('About Us', 'من نحن'), is_page() && $about_url === get_permalink()],
        [kiyo_contact_url() ?: '#contact', kiyo_text('Contact Us', 'تواصل معانا'), false],
    ];

    foreach ($links as [$url, $label, $current]) {
        if ($url) {
            printf('<li><a href="%s"%s>%s</a></li>', esc_url($url), $current ? ' aria-current="page"' : '', esc_html($label));
        }
    }
}

function kiyo_footer_help_labels(): array {
    return [
        'shipping-policy' => ['Shipping & Delivery', 'الشحن والتوصيل'],
        'returns-exchange-policy' => ['Returns & Exchanges', 'الاسترجاع والاستبدال'],
        'privacy-policy' => ['Privacy', 'الخصوصية'],
        'terms' => ['Terms & Conditions', 'الشروط والأحكام'],
        'contact' => ['Contact Us', 'تواصل معانا'],
    ];
}

function kiyo_footer_help_links(): array {
    $policies = kiyo_content_policy_urls();
    $links = [];
    foreach (kiyo_footer_help_labels() as $key => $labels) {
        $url = trim((string) get_theme_mod('kiyo_footer_' . $key, ''));
        $local = kiyo_locale_url_parts($url);
        if ($key === 'shipping-policy' && ($local || str_starts_with($url, '/') && !str_starts_with($url, '//'))) {
            $url = $policies[$key]['url'] ?? $url;
        }
        $query = [];
        parse_str($local[0]['query'] ?? '', $query);
        if ($key !== 'shipping-policy' && (isset($query['page_id']) || isset($query['p']))) {
            $url = '';
        }
        if ($url === '' || $url === '#') {
            $url = $key === 'contact' ? kiyo_contact_url() : ($policies[$key]['url'] ?? '');
            if ($key === 'returns-exchange-policy' && $url === '') {
                // The published Returns template has bilingual policy copy when the editor is empty.
                $page = kiyo_content_find_policy_page($key);
                $url = $page ? kiyo_localized_page_link($page->ID) : '';
            }
        }
        if ($url) {
            $links[$key] = ['label' => kiyo_text(...$labels), 'url' => $url];
        }
    }
    return $links;
}

function kiyo_social_links() {
    return array_filter([
        'Instagram' => get_theme_mod('kiyo_instagram', ''),
        'TikTok' => get_theme_mod('kiyo_tiktok', ''),
        'Facebook' => get_theme_mod('kiyo_facebook', ''),
    ]);
}

function kiyo_language_link() {
    $target = is_rtl() ? 'en' : 'ar';
    $languages = function_exists('pll_the_languages')
        ? pll_the_languages(['raw' => 1, 'hide_if_no_translation' => 1])
        : apply_filters('wpml_active_languages', null, ['skip_missing' => 1]);

    foreach ((array) $languages as $language) {
        $code = $language['slug'] ?? $language['language_code'] ?? '';
        if ($code === $target && !empty($language['url'])) {
            return [
                'code' => $target,
                'label' => $target === 'en' ? 'EN' : 'عربي',
                'url' => $language['url'],
            ];
        }
    }

    return function_exists('kiyo_fallback_language_link') ? kiyo_fallback_language_link() : null;
}

function kiyo_cart_badge() {
    $count = function_exists('WC') && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    $label = sprintf(kiyo_text('Items in bag: %s', 'عدد المنتجات في الحقيبة: %s'), number_format_i18n($count));

    return sprintf(
        '<span class="kiyo-cart-count" aria-label="%s"%s>%s</span>',
        esc_attr($label),
        $count ? '' : ' hidden',
        esc_html(number_format_i18n($count))
    );
}

add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
    $fragments['.kiyo-cart-count'] = kiyo_cart_badge();
    return $fragments;
});

function kiyo_render_faq(array $entries, array $args = []) {
    $entries = array_filter($entries, static function ($entry) {
        return !empty($entry['question']) && !empty($entry['answer']);
    });
    if (!$entries) {
        return;
    }
    $id = $args['id'] ?? wp_unique_id('kiyo-faq-');
    $heading = $args['heading'] ?? kiyo_text('FAQ', 'أسئلة شائعة');
    ?>
    <section class="kiyo-faq" id="<?php echo esc_attr($id); ?>" aria-labelledby="<?php echo esc_attr($id . '-heading'); ?>">
        <h2 id="<?php echo esc_attr($id . '-heading'); ?>"><?php echo esc_html($heading); ?></h2>
        <div class="kiyo-faq-list">
            <?php foreach (array_values($entries) as $index => $entry) : ?>
                <details name="<?php echo esc_attr($id); ?>"<?php if ($index === 0 && !empty($args['open_first'])) echo ' open'; ?>>
                    <summary>
                        <?php echo esc_html($entry['question']); ?>
                        <span class="kiyo-faq-icon" aria-hidden="true"></span>
                    </summary>
                    <div class="kiyo-faq-answer">
                        <?php echo wpautop(esc_html($entry['answer'])); ?>
                        <?php if (!empty($entry['link'][0]) && !empty($entry['link'][1])) : ?>
                            <p><a href="<?php echo esc_url($entry['link'][0]); ?>"><?php echo esc_html($entry['link'][1]); ?></a></p>
                        <?php endif; ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
    if (($args['schema'] ?? true) && function_exists('kiyo_seo_faq')) {
        kiyo_seo_faq($entries);
    }
}

function kiyo_comparison_materials() {
    return [
        'canvas' => kiyo_text('Canvas', 'قماش'),
        'mesh' => kiyo_text('Mesh', 'شبك'),
        'synthetic-leather' => kiyo_text('Synthetic leather', 'جلد صناعي'),
        'white-sole' => kiyo_text('White sole', 'نعل أبيض'),
        'flyknit' => kiyo_text('Flyknit', 'فلاي نيت'),
        'rubber' => kiyo_text('Rubber', 'مطاط'),
    ];
}

function kiyo_render_before_after(array $pairs = [], array $args = []) {
    $id = $args['id'] ?? wp_unique_id('kiyo-before-after-');
    $heading = $args['heading'] ?? kiyo_text('Before and after on each material', 'قبل وبعد على كل خامة');
    $highlight = $args['highlight'] ?? '';
    $emphasize_end = $highlight !== '' && str_ends_with($heading, $highlight);
    $sides = ['before' => kiyo_text('Before', 'قبل'), 'after' => kiyo_text('After', 'بعد')];
    ?>
    <section class="kiyo-before-after" data-kiyo-carousel id="<?php echo esc_attr($id); ?>" aria-labelledby="<?php echo esc_attr($id . '-heading'); ?>">
        <header class="kiyo-comparison-heading">
            <?php if (!empty($args['eyebrow'])) : ?>
                <p class="eyebrow"><?php echo esc_html($args['eyebrow']); ?></p>
            <?php endif; ?>
            <h2 id="<?php echo esc_attr($id . '-heading'); ?>"><?php if ($emphasize_end) : ?><?php echo esc_html(substr($heading, 0, -strlen($highlight))); ?><span><?php echo esc_html($highlight); ?></span><?php else : ?><?php echo esc_html($heading); ?><?php endif; ?></h2>
            <?php if (!empty($args['description'])) : ?>
                <p class="kiyo-comparison-description"><?php echo esc_html($args['description']); ?></p>
            <?php endif; ?>
        </header>
        <ul class="kiyo-comparison-track" id="<?php echo esc_attr($id . '-track'); ?>" tabindex="0" aria-label="<?php echo esc_attr($heading); ?>">
            <?php foreach (kiyo_comparison_materials() as $key => $material) : ?>
                <li class="kiyo-comparison-card">
                    <h3><?php echo esc_html($material); ?></h3>
                    <div class="kiyo-comparison-pair">
                        <?php foreach ($sides as $side => $label) :
                            $image = $pairs[$key][$side] ?? get_theme_mod("kiyo_comparison_{$key}_{$side}");
                            $url = is_string($image) && !ctype_digit($image) ? esc_url($image) : '';
                            $alt = sprintf(kiyo_text('%1$s — %2$s cleaning', '%1$s — %2$s التنظيف'), $material, $label);
                            $attachment = is_numeric($image) ? wp_get_attachment_image((int) $image, 'medium', false, ['alt' => $alt, 'loading' => 'lazy']) : '';
                            ?>
                            <figure class="kiyo-comparison-photo kiyo-comparison-photo--<?php echo esc_attr($side); ?>">
                                <?php if ($attachment) : ?>
                                    <?php echo $attachment; ?>
                                <?php elseif ($url) : ?>
                                    <img src="<?php echo $url; ?>" loading="lazy" alt="<?php echo esc_attr($alt); ?>">
                                <?php else : ?>
                                    <span class="kiyo-comparison-placeholder" dir="auto">[<?php echo esc_html($label); ?>]</span>
                                <?php endif; ?>
                                <figcaption dir="auto"><?php echo esc_html($label); ?></figcaption>
                            </figure>
                        <?php endforeach; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="kiyo-comparison-controls" hidden>
              <?php if (!empty($args['autoplay'])) : ?>
                  <button type="button" data-kiyo-autoplay aria-pressed="false" aria-controls="<?php echo esc_attr($id . '-track'); ?>" aria-label="<?php kiyo_out('Pause autoplay', 'إيقاف التشغيل التلقائي مؤقتًا'); ?>">
                      <svg class="kiyo-autoplay-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5v14m6-14v14"/></svg>
                      <svg class="kiyo-autoplay-play" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 10 7-10 7z"/></svg>
                  </button>
              <?php endif; ?>
            <button type="button" data-kiyo-previous aria-controls="<?php echo esc_attr($id . '-track'); ?>" aria-label="<?php kiyo_out('Previous materials', 'الخامات السابقة'); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg>
            </button>
            <button type="button" data-kiyo-next aria-controls="<?php echo esc_attr($id . '-track'); ?>" aria-label="<?php kiyo_out('Next materials', 'الخامات التالية'); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
            </button>
        </div>
    </section>
    <?php
}

add_action('customize_register', function ($customizer) {
    $customizer->add_section('kiyo_comparison', ['title' => 'KIYO before and after photos']);
    foreach (kiyo_comparison_materials() as $key => $material) {
        foreach (['before' => 'Before', 'after' => 'After'] as $side => $label) {
            $setting = "kiyo_comparison_{$key}_{$side}";
            $customizer->add_setting($setting, ['sanitize_callback' => 'absint']);
            $customizer->add_control(new WP_Customize_Media_Control($customizer, $setting, [
                'section' => 'kiyo_comparison',
                'label' => "{$material} — {$label}",
                'mime_type' => 'image',
            ]));
        }
    }
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'kiyo-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap',
        [],
        null
    );
    wp_enqueue_style(
        'kiyo-shared',
        get_theme_file_uri('assets/kiyo-shared.css'),
        ['kiyo-fresh', 'kiyo-fonts'],
        filemtime(get_theme_file_path('assets/kiyo-shared.css'))
    );
    wp_enqueue_script(
        'kiyo-shared',
        get_theme_file_uri('assets/kiyo-shared.js'),
        [],
        filemtime(get_theme_file_path('assets/kiyo-shared.js')),
        true
    );
});
