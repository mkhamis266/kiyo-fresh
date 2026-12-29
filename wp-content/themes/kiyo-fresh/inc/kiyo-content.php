<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/kiyo-policy-copy.php';

if (is_admin()) {
    require_once __DIR__ . '/kiyo-content-admin.php';
}

add_action('init', function () {
    add_post_type_support('page', 'excerpt');
});

function kiyo_is_shipping_policy(): bool {
    $page = get_queried_object();
    return is_page() && $page instanceof WP_Post && kiyo_policy_key($page) === 'shipping-policy';
}

add_filter('template_include', function ($template) {
    return kiyo_is_shipping_policy() ? get_theme_file_path('page-kiyo-policy.php') : $template;
});

add_action('wp_enqueue_scripts', function () {
    $policy = is_page_template('page-kiyo-policy.php') || kiyo_is_shipping_policy();
    if (!$policy && !is_page_template('page-kiyo-about.php')) {
        return;
    }

    $style = 'assets/kiyo-content.css';
    wp_enqueue_style('kiyo-content', get_theme_file_uri($style), ['kiyo-fresh'], filemtime(get_theme_file_path($style)));

    if ($policy) {
        $script = 'assets/kiyo-policy.js';
        wp_enqueue_script('kiyo-policy', get_theme_file_uri($script), [], filemtime(get_theme_file_path($script)), true);
    }
});

add_action('customize_register', function ($customizer) {
    $customizer->add_section('kiyo_about', ['title' => 'KIYO About Us']);
    foreach (['first' => 'First photo', 'second' => 'Second photo'] as $key => $label) {
        $setting = 'kiyo_about_photo_' . $key;
        $customizer->add_setting($setting, ['sanitize_callback' => 'absint']);
        $customizer->add_control(new WP_Customize_Media_Control($customizer, $setting, [
            'label' => $label,
            'section' => 'kiyo_about',
            'mime_type' => 'image',
        ]));
    }

    foreach (['vision' => 'Vision', 'mission' => 'Mission', 'founder_line' => 'Founder line'] as $type => $title) {
        foreach (['ar' => 'Arabic', 'en' => 'English'] as $language => $label) {
            $setting = "kiyo_about_{$type}_{$language}";
            $customizer->add_setting($setting, ['sanitize_callback' => 'sanitize_textarea_field']);
            $customizer->add_control($setting, [
                'label' => "$title ($label)",
                'section' => 'kiyo_about',
                'type' => 'textarea',
            ]);
        }
    }
});

function kiyo_content_policy_definitions(): array {
    return [
        'returns-exchange-policy' => ['Returns & Exchanges', 'الاسترجاع والاستبدال'],
        'shipping-policy' => ['Shipping & Delivery', 'الشحن والتوصيل'],
        'privacy-policy' => ['Privacy Policy', 'سياسة الخصوصية'],
        'terms' => ['Terms & Conditions', 'الشروط والأحكام'],
    ];
}

function kiyo_content_find_policy_page(string $slug): ?WP_Post {
    $legacy = [
        'returns-exchange-policy' => 'returns-exchanges',
        'shipping-policy' => 'shipping-delivery',
        'terms' => 'terms-conditions',
    ];
    $privacy_id = $slug === 'privacy-policy' ? (int) get_option('wp_page_for_privacy_policy') : 0;
    $page = $privacy_id ? get_post($privacy_id) : null;
    if (!$page || $page->post_type !== 'page' || $page->post_status === 'trash') {
        $page = get_page_by_path($slug);
    }
    if ((!$page || $page->post_status === 'trash') && isset($legacy[$slug])) {
        $page = get_page_by_path($legacy[$slug]);
    }
    return $page && $page->post_status !== 'trash' ? $page : null;
}

function kiyo_content_policy_urls($allow_preview = false): array {
    $urls = [];
    foreach (kiyo_content_policy_definitions() as $slug => [$english, $arabic]) {
        $page = kiyo_content_find_policy_page($slug);
        if (!$page) {
            continue;
        }
        if (!$allow_preview && !kiyo_locale_policy_available($page->ID, kiyo_fallback_locale())) {
            continue;
        }

        $url = kiyo_localized_page_link($page->ID, $allow_preview);
        if ($url) {
            $urls[$slug] = ['label' => kiyo_text($english, $arabic), 'url' => $url];
        }
    }

    return $urls;
}

/** Give existing storefront pages their public slugs without replacing the pages. */
add_action('wp_loaded', function () {
    if (get_option('kiyo_storefront_permalinks')) {
        return;
    }

    $terms_id = (int) get_option('woocommerce_terms_page_id');
    $shop_id = (int) get_option('woocommerce_shop_page_id');
    $pages = [
        'returns-exchange-policy' => kiyo_content_find_policy_page('returns-exchange-policy'),
        'privacy-policy' => kiyo_content_find_policy_page('privacy-policy'),
        'terms' => kiyo_content_find_policy_page('terms') ?: ($terms_id ? get_post($terms_id) : null),
        'shop' => ($shop_id ? get_post($shop_id) : null) ?: get_page_by_path('shop'),
        'contact' => get_page_by_path('contact'),
    ];
    if (!$pages['contact']) {
        $contacts = get_posts([
            'post_type' => 'page',
            'post_status' => 'publish',
            'numberposts' => 2,
            'meta_key' => '_wp_page_template',
            'meta_value' => 'page-kiyo-contact.php',
        ]);
        $pages['contact'] = count($contacts) === 1 ? $contacts[0] : null;
    }

    $complete = true;
    foreach ($pages as $slug => $page) {
        if (!$page || $page->post_type !== 'page' || $page->post_status !== 'publish') {
            continue;
        }
        if ($page->post_name === $slug && !$page->post_parent) {
            continue;
        }
        $owner = get_page_by_path($slug);
        if (($owner && $owner->ID !== $page->ID)
            || wp_unique_post_slug($slug, $page->ID, $page->post_status, 'page', 0) !== $slug) {
            $complete = false;
            continue;
        }
        $result = wp_update_post(['ID' => $page->ID, 'post_name' => $slug, 'post_parent' => 0], true);
        if (is_wp_error($result) || !$result) {
            $complete = false;
        }
    }

    if (!get_option('permalink_structure')) {
        global $wp_rewrite;
        $wp_rewrite->set_permalink_structure('/%postname%/');
        flush_rewrite_rules();
    }

    if ($complete) {
        update_option('kiyo_storefront_permalinks', true, false);
    }
}, 20);

/** Add a table of contents to the rendered heading markup while preserving editor-defined anchors. */
function kiyo_content_policy_sections(string $content): array {
    $anchors = new WP_HTML_Tag_Processor($content);
    $used_ids = [];
    while ($anchors->next_tag()) {
        $id = $anchors->get_attribute('id');
        if (is_string($id) && $id !== '') {
            $used_ids[$id] = true;
        }
    }

    $sections = [];
    $content = preg_replace_callback('/(<h2\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*>)(.*?)<\/h2\s*>/is', function ($match) use (&$sections, &$used_ids) {
        $label = trim(html_entity_decode(wp_strip_all_tags($match[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($label === '') {
            return $match[0];
        }

        $heading = new WP_HTML_Tag_Processor($match[1]);
        $heading->next_tag();
        $anchor = $heading->get_attribute('id');
        if (!is_string($anchor) || $anchor === '') {
            $base = 'kiyo-policy-section-' . (count($sections) + 1);
            $anchor = $base;
            for ($suffix = 2; isset($used_ids[$anchor]); $suffix++) {
                $anchor = $base . '-' . $suffix;
            }
            $heading->set_attribute('id', $anchor);
            $used_ids[$anchor] = true;
        }
        $sections[] = ['anchor' => $anchor, 'label' => $label];
        $heading->add_class('kiyo-policy-section');

        return $heading->get_updated_html() . $match[2] . '</h2>';
    }, $content);

    return [$content, $sections];
}

function kiyo_content_print_policy_sections(array $sections): void {
    echo '<ol class="kiyo-policy-section-list">';
    foreach ($sections as $section) {
        printf('<li><a href="#%s">%s</a></li>', esc_attr(rawurlencode($section['anchor'])), esc_html($section['label']));
    }
    echo '</ol>';
}



