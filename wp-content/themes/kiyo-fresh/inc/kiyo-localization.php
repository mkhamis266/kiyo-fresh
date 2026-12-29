<?php
defined('ABSPATH') || exit;

/** Update retired product terminology in previously saved storefront copy. */
function kiyo_current_product_terms(string $text): string {
    return strtr($text, [
        'Microfiber KIYO Wipe towel' => 'Microfiber Towel',
        'microfiber KIYO Wipe towel' => 'microfiber towel',
        'KIYO Wipe towel' => 'Microfiber Towel',
        'KIYO Wipe cloth' => 'microfiber towel',
        'KIYO Detail brush' => 'Shoe Cleaning Brush',
        'فوطة كيو وايب مايكروفايبر' => 'فوطة ميكروفايبر',
        'فوطة كيو وايب' => 'فوطة ميكروفايبر',
        'فرشة كيو ديتيل' => 'فرشة تنظيف الكوتشي',
        'مايكروفايبر' => 'ميكروفايبر',
    ]);
}

function kiyo_has_translation_plugin(): bool {
    return function_exists('pll_current_language') || (bool) has_filter('wpml_current_language');
}

/** Split a local URL into its origin, WordPress base path and site-relative path. */
function kiyo_locale_url_parts(string $url): ?array {
    $home = wp_parse_url(get_option('home'));
    $parts = wp_parse_url($url);
    if (empty($parts['host']) || empty($home['host']) || strcasecmp($parts['host'], $home['host']) !== 0
        || ($parts['port'] ?? null) !== ($home['port'] ?? null)) {
        return null;
    }

    $base = rtrim($home['path'] ?? '', '/');
    $path = $parts['path'] ?? '/';
    if ($base !== '' && $path !== $base && !str_starts_with($path, $base . '/')) {
        return null;
    }

    return [$parts, $base, ltrim(substr($path, strlen($base)), '/')];
}

function kiyo_fallback_locale(): string {
    $language = kiyo_language_from_url($_SERVER['REQUEST_URI'] ?? '/');
    if ($language !== '') {
        return $language;
    }
    if (kiyo_store_background_request()) {
        $referer = wp_get_raw_referer();
        if ($referer && kiyo_locale_url_parts($referer)) {
            $language = kiyo_language_from_url($referer);
            if ($language !== '') {
                return $language;
            }
        }
    }
    return kiyo_default_content_language();
}

function kiyo_store_background_request(): bool {
    if (isset($_GET['wc-ajax'])) {
        return true;
    }
    $route = $_GET['rest_route'] ?? '';
    $path = wp_parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    return (is_string($route) && str_starts_with($route, '/wc/store/'))
        || (is_string($path) && str_contains($path, '/' . rest_get_url_prefix() . '/wc/store/'));
}

function kiyo_language_from_url(string $url): string {
    $request_path = wp_parse_url($url, PHP_URL_PATH);
    $home_path = wp_parse_url(get_option('home'), PHP_URL_PATH);
    $base = rtrim((string) $home_path, '/');
    if (is_string($request_path) && str_starts_with($request_path, $base . '/')) {
        $language = explode('/', substr($request_path, strlen($base) + 1), 2)[0];
        if (in_array($language, ['ar', 'en'], true)) {
            return $language;
        }
    }

    // Keep query-based language selection for URLs without a language prefix.
    parse_str((string) wp_parse_url($url, PHP_URL_QUERY), $query);
    $requested_language = $query['kiyo_lang'] ?? '';
    return in_array($requested_language, ['ar', 'en'], true) ? $requested_language : '';
}

function kiyo_default_content_language(): string {
    return str_starts_with((string) get_option('WPLANG'), 'ar') ? 'ar' : 'en';
}

function kiyo_locale_editor_value(int $post_id, string $field): string {
    if (kiyo_has_translation_plugin() || kiyo_fallback_locale() === kiyo_default_content_language()) {
        return kiyo_current_product_terms((string) get_post_field('post_' . $field, $post_id));
    }
    return kiyo_current_product_terms((string) get_post_meta($post_id, '_kiyo_translation_' . $field, true));
}

function kiyo_locale_policy_available(int $post_id, string $language): bool {
    if (kiyo_has_translation_plugin() || get_page_template_slug($post_id) !== 'page-kiyo-policy.php') {
        return true;
    }
    if (kiyo_content_find_policy_page('shipping-policy')?->ID === $post_id) {
        return true;
    }
    $content = $language === kiyo_default_content_language()
        ? get_post_field('post_content', $post_id)
        : get_post_meta($post_id, '_kiyo_translation_content', true);
    return trim((string) $content) !== '';
}

function kiyo_locale_url(string $url, string $language): string {
    $local = kiyo_locale_url_parts($url);
    if (!$local) {
        return $url;
    }
    if (!get_option('permalink_structure')) {
        return add_query_arg('kiyo_lang', $language, $url);
    }

    [$parts, $base, $path] = $local;
    $path = preg_replace('#^(ar|en)(/|$)#', '', $path);
    $origin = ($parts['scheme'] ?? 'http') . '://' . $parts['host'];
    $port = isset($parts['port']) ? ':' . $parts['port'] : '';
    $query = isset($parts['query']) ? '?' . $parts['query'] : '';
    $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

    return remove_query_arg('kiyo_lang', $origin . $port . $base . '/' . $language . '/' . $path . $query . $fragment);
}

add_filter('rewrite_rules_array', function (array $rules): array {
    if (kiyo_has_translation_plugin()) {
        return $rules;
    }

    // Reserve the language roots and mirror the permalink rules without shifting capture indexes.
    $localized = ['(?:ar|en)/?$' => 'index.php'];
    foreach ($rules as $pattern => $query) {
        if (str_starts_with($query, 'index.php') && !str_contains($query, 'rest_route=')) {
            $localized['(?:ar|en)/' . ltrim($pattern, '^')] = $query;
        }
    }
    return $localized + $rules;
});

add_action('wp_loaded', function () {
    $routing = 'plugin';
    if (!kiyo_has_translation_plugin()) {
        // Refresh previously cached rules and refresh again when WooCommerce registers products.
        $routing = post_type_exists('product') ? 'fallback-v2-products' : 'fallback-v2';
    }
    if (get_option('kiyo_locale_rewrites') !== $routing) {
        flush_rewrite_rules(false);
        update_option('kiyo_locale_rewrites', $routing, false);
    }
});

add_action('init', function () {
    if (kiyo_has_translation_plugin() || is_admin() || (defined('WP_CLI') && WP_CLI)) {
        return;
    }

    $language = kiyo_fallback_locale();
    $locale = $language === 'ar' ? 'ar' : 'en_US';
    switch_to_locale($locale);
    // JIT text domains and script catalogs also need the request locale without the core Arabic pack.
    if (determine_locale() !== $locale) {
        add_filter('pre_determine_locale', static fn($previous) => $previous ?: $locale);
        if ($language === 'ar' && load_textdomain('default', get_theme_file_path('languages/ar.mo'), 'ar')) {
            $GLOBALS['wp_locale'] = new WP_Locale();
        }
    }
    $GLOBALS['wp_locale']->text_direction = $language === 'ar' ? 'rtl' : 'ltr';
}, 0);

add_action('wp', function () {
    if (!kiyo_has_translation_plugin()) {
        $GLOBALS['wp_locale']->text_direction = kiyo_fallback_locale() === 'ar' ? 'rtl' : 'ltr';
    }
}, 0);
add_filter('language_attributes', function ($attributes, $doctype) {
    if (kiyo_has_translation_plugin()) {
        return $attributes;
    }

    $language = kiyo_fallback_locale();
    $attributes = preg_replace('/(?:^|\s)(?:xml:)?lang="[^"]*"/', '', $attributes);
    $attributes = preg_replace('/(?:^|\s)dir="[^"]*"/', '', $attributes);
    $lang = 'lang="' . $language . '"';
    $direction = $language === 'ar' ? ' dir="rtl"' : '';
    return trim($attributes . ' ' . $lang . $direction . ($doctype === 'xhtml' ? ' xml:' . $lang : ''));
}, 10, 2);

add_filter('home_url', function ($url, $path, $scheme) {
    if (kiyo_has_translation_plugin() || is_admin() || in_array($scheme, ['rest', 'wp-login', 'admin'], true)) {
        return $url;
    }
    if ($path === '/' || str_starts_with($path, '/#')) {
        return kiyo_locale_url($url, kiyo_fallback_locale());
    }
    return $url;
}, 10, 3);

function kiyo_locale_permalink($url, $post) {
    if (!kiyo_has_translation_plugin() && !is_admin() && in_array(get_post_type($post), ['page', 'product', 'post'], true)) {
        return kiyo_locale_url($url, kiyo_fallback_locale());
    }
    return $url;
}
add_filter('page_link', 'kiyo_locale_permalink', 10, 2);
add_filter('post_type_link', 'kiyo_locale_permalink', 10, 2);
add_filter('post_link', 'kiyo_locale_permalink', 10, 2);
add_filter('term_link', function ($url, $term, $taxonomy) {
    if (!kiyo_has_translation_plugin() && !is_admin() && in_array($taxonomy, ['product_cat', 'product_tag'], true)) {
        return kiyo_locale_url($url, kiyo_fallback_locale());
    }
    return $url;
}, 10, 3);
add_filter('post_type_archive_link', function ($url, $type) {
    return $type === 'product' && !kiyo_has_translation_plugin() && !is_admin()
        ? kiyo_locale_url($url, kiyo_fallback_locale())
        : $url;
}, 10, 2);

function kiyo_fallback_language_link(): ?array {
    if (kiyo_has_translation_plugin() || is_preview()) {
        return null;
    }
    $target = kiyo_fallback_locale() === 'ar' ? 'en' : 'ar';
    if (is_front_page()) {
        $url = home_url('/');
    } elseif (is_singular(['page', 'product', 'post']) && get_post_status() === 'publish' && !post_password_required()) {
        $id = get_queried_object_id();
        $url = kiyo_locale_policy_available($id, $target) ? get_permalink($id) : '';
    } elseif (function_exists('is_shop') && is_shop()) {
        $url = wc_get_page_permalink('shop');
    } else {
        return null;
    }
    return $url ? [
        'code' => $target,
        'label' => $target === 'en' ? 'EN' : 'عربي',
        'url' => kiyo_locale_url($url, $target),
    ] : null;
}
