<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/kiyo-product-copy.php';
require_once __DIR__ . '/kiyo-product-translations.php';
require_once __DIR__ . '/kiyo-store-translations.php';
require_once __DIR__ . '/kiyo-kits.php';

/** Keep product SKUs stable across catalog updates and translations. */
function kiyo_catalog_entries() {
    $skus = [
        'foam' => 'KIYO-FOAM-150',
        'brush' => 'KIYO-BRUSH',
        'towel' => 'KIYO-TOWEL',
        'kit' => 'KIYO-KIT',
        'protection' => 'KIYO-PROTECTION-30',
        'fresh' => 'KIYO-FRESH-100',
        'kit-fresh' => 'KIYO-KIT-FRESH',
        'kit-complete' => 'KIYO-KIT-COMPLETE',
    ];
    $entries = [];
    foreach ($skus as $key => $sku) {
        $copy = kiyo_store_product_copy($key);
        $size = ['foam' => ['150 ml', '150 مل'], 'protection' => ['30 ml', '30 مل'], 'fresh' => ['100 ml', '100 مل']][$key] ?? ['', ''];
        $entries[$key] = [$sku, ...$copy['name'], ...$size, ...$copy['description']];
    }
    return $entries;
}

// Apply the approved 23 December naming change to existing catalog records on upgrade.
function kiyo_migrate_catalog_terms(): void {
    if (!class_exists('WooCommerce') || !current_user_can('manage_woocommerce') || get_option('kiyo_catalog_terms_1226')) {
        return;
    }
    foreach (kiyo_catalog_entries() as $key => $entry) {
        $id = wc_get_product_id_by_sku($entry[0]);
        if (!$id) continue;
        $ids = [$id];
        foreach (['ar', 'en'] as $language) {
            $ids[] = function_exists('pll_get_post') ? pll_get_post($id, $language) : apply_filters('wpml_object_id', $id, 'product', false, $language);
        }
        foreach (array_unique(array_filter($ids)) as $product_id) {
            $product = wc_get_product($product_id);
            if (!$product) continue;
            foreach (['name', 'description', 'short_description'] as $field) {
                $old = kiyo_product_raw_text($product, $field);
                $new = kiyo_catalog_refresh_text($key, $field, $old);
                if ($new !== $old) {
                    $setter = 'set_' . $field;
                    $product->$setter($new);
                }
                foreach (['ar', 'en'] as $language) {
                    $meta_key = kiyo_product_translation_key($field, $language);
                    $old = (string) $product->get_meta($meta_key, true, 'edit');
                    $new = kiyo_catalog_refresh_text($key, $field, $old);
                    if ($new !== $old) $product->update_meta_data($meta_key, $new);
                }
            }
            if ($product->get_changes() || array_filter($product->get_meta_data(), static fn($meta) => (bool) $meta->get_changes())) {
                $product->save();
            }
        }
    }
    $guide = get_option('kiyo_guide', []);
    $updated = $guide;
    array_walk_recursive($updated, static function (&$value, $field) {
        if (is_string($value) && !in_array($field, ['image', 'video'], true)) $value = kiyo_current_product_terms($value);
    });
    if ($updated !== $guide) update_option('kiyo_guide', $updated);
    update_option('kiyo_catalog_terms_1226', 1, false);
}
add_action('admin_init', 'kiyo_migrate_catalog_terms');

function kiyo_catalog_product($key) {
    if (!function_exists('wc_get_product_id_by_sku')) {
        return null;
    }
    $entry = kiyo_catalog_entries()[$key] ?? null;
    $id = $entry ? wc_get_product_id_by_sku($entry[0]) : 0;
    if ($entry && !$id) {
        $existing = get_page_by_path(kiyo_store_product_copy($key)['slug'], OBJECT, 'product');
        $id = $existing ? $existing->ID : 0;
    }
    if (!$id) {
        return null;
    }
    if (function_exists('pll_get_post')) {
        $id = pll_get_post($id);
    } else {
        $id = apply_filters('wpml_object_id', $id, 'product', false);
    }
    $product = $id ? wc_get_product($id) : false;
    return $product && $product->get_status() === 'publish' ? $product : null;
}

function kiyo_catalog_url($key) {
    $product = kiyo_catalog_product($key);
    return $product ? $product->get_permalink() : '';
}

function kiyo_catalog_display_keys(): array {
    return ['kit', 'kit-fresh', 'kit-complete', 'foam', 'brush', 'towel', 'protection', 'fresh'];
}

function kiyo_catalog_key($product) {
    $stored_key = $product->get_meta('_kiyo_catalog_key');
    $sku = $product->get_sku();
    $slug = $product->get_slug();
    foreach (kiyo_catalog_entries() as $key => $entry) {
        if ($stored_key === $key || $sku === $entry[0] || $slug === kiyo_store_product_copy($key)['slug']) {
            return $key;
        }
    }
    return '';
}

function kiyo_retired_product_id(): int {
    return function_exists('wc_get_product_id_by_sku') ? (int) wc_get_product_id_by_sku('KIYO-KIT-PROTECTION') : 0;
}

add_filter('woocommerce_is_purchasable', function ($purchasable, $product) {
    return $product->get_sku() === 'KIYO-KIT-PROTECTION' || $product->get_meta('_kiyo_catalog_key') === 'kit-protection'
        ? false : $purchasable;
}, 10, 2);

add_filter('woocommerce_product_is_visible', function ($visible, $id) {
    $product = wc_get_product($id);
    return $product && ($product->get_sku() === 'KIYO-KIT-PROTECTION' || $product->get_meta('_kiyo_catalog_key') === 'kit-protection')
        ? false : $visible;
}, 10, 2);

add_action('template_redirect', function () {
    // Preserve the redirect even when the retired Core+ record has already been deleted.
    if (is_404()) {
        $path = (string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
        if (preg_match('~/product/core-plus-kit/?$~', $path)) {
            wp_safe_redirect(kiyo_shop(), 301);
            exit;
        }
    }
    if (function_exists('is_product') && is_product()) {
        $product = wc_get_product(get_queried_object_id());
        if ($product && ($product->get_sku() === 'KIYO-KIT-PROTECTION' || $product->get_meta('_kiyo_catalog_key') === 'kit-protection')) {
            wp_safe_redirect(kiyo_shop(), 301);
            exit;
        }
    }
    if (function_exists('is_cart') && is_cart() && !is_wc_endpoint_url() && WC()->cart && !WC()->cart->is_empty()
        && ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && !isset($_GET['remove_item']) && !isset($_GET['undo_item'])) {
        wp_safe_redirect(wc_get_checkout_url());
        exit;
    }
});

add_action('woocommerce_product_query', function ($query) {
    $retired = kiyo_retired_product_id();
    if ($retired) {
        $query->set('post__not_in', array_merge((array) $query->get('post__not_in'), [$retired]));
    }
    if (!is_shop()) return;
    $filter = isset($_GET['kiyo_group']) && is_string($_GET['kiyo_group']) ? sanitize_key($_GET['kiyo_group']) : '';
    if (!in_array($filter, ['kits', 'single'], true)) return;
    $ids = kiyo_kit_ids();
    if ($filter === 'kits') {
        $included = (array) $query->get('post__in');
        $query->set('post__in', ($included ? array_intersect($included, $ids) : $ids) ?: [0]);
    } else {
        $query->set('post__not_in', array_merge((array) $query->get('post__not_in'), $ids));
    }
});

function kiyo_store_shop_archive_url(): string {
    // The shop page redirect can drop filter arguments with plain permalinks.
    return get_option('permalink_structure') ? kiyo_shop() : (get_post_type_archive_link('product') ?: kiyo_shop());
}

function kiyo_store_render_shop_filters(): void {
    if (!is_shop()) return;
    $active = isset($_GET['kiyo_group']) && is_string($_GET['kiyo_group']) ? sanitize_key($_GET['kiyo_group']) : '';
    $shop_url = kiyo_store_shop_archive_url();
    echo '<nav class="kiyo-shop-filters" aria-label="' . esc_attr(kiyo_text('Product categories', 'فئات المنتجات')) . '">';
    foreach (['' => ['All', 'الكل'], 'kits' => ['Kits', 'الكيتات'], 'single' => ['Single products', 'منتجات لوحدها']] as $key => $label) {
        $url = $key === '' ? $shop_url : add_query_arg('kiyo_group', $key, $shop_url);
        printf('<a href="%s"%s>%s</a>', esc_url($url), $active === $key ? ' aria-current="page"' : '', esc_html(kiyo_text(...$label)));
    }
    echo '</nav>';
}
function kiyo_store_hero_heading(string $eyebrow, string $title, string $title_ar, string $highlight_ar, string $description = ''): void {
    get_template_part('template-parts/page-heading', null, [
        'title' => kiyo_text($title, $title_ar),
        'highlight' => kiyo_text('', $highlight_ar),
        'eyebrow' => kiyo_text('', $eyebrow),
        'description' => $description,
    ]);
}

add_action('woocommerce_product_query', function (WP_Query $query) {
    if (!is_shop() || !$query->is_main_query() || isset($_GET['orderby'])
        || get_option('woocommerce_default_catalog_orderby', 'menu_order') !== 'menu_order') {
        return;
    }
    $ids = [];
    foreach (kiyo_catalog_display_keys() as $key) {
        $product = kiyo_catalog_product($key);
        if ($product) $ids[] = $product->get_id();
    }
    $query->set('kiyo_catalog_display_order', $ids);
});

add_filter('posts_orderby', function (string $orderby, WP_Query $query): string {
    $ids = $query->get('kiyo_catalog_display_order');
    if (!$ids) return $orderby;
    global $wpdb;
    $cases = [];
    foreach ($ids as $rank => $id) {
        $cases[] = 'WHEN ' . absint($id) . ' THEN ' . absint($rank);
    }
    $priority = "CASE {$wpdb->posts}.ID " . implode(' ', $cases) . ' ELSE ' . count($ids) . ' END';
    return $orderby === '' ? $priority : "$priority, $orderby";
}, 10, 2);

add_filter('woocommerce_page_title', function ($title) {
    return is_shop() ? kiyo_text('All Products', 'كل المنتجات') : $title;
});

add_filter('woocommerce_show_page_title', function ($show) {
    return is_shop() ? false : $show;
});

add_action('woocommerce_before_shop_loop', function () {
    if (is_shop()) remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
}, 15);

add_action('woocommerce_after_shop_loop_item_title', function () {
    global $product;
    if (!is_shop() || !$product instanceof WC_Product) return;
    if (kiyo_is_kit($product)) {
        echo '<span class="kiyo-shop-badge">' . esc_html(kiyo_text('Kit', 'كيت')) . '</span>';
    }
    $description = kiyo_catalog_subtitle($product);
    echo '<p class="kiyo-shop-description">' . esc_html($description) . '</p>';
}, 7);

add_action('woocommerce_after_shop_loop', function () {
    if (!is_shop()) return;
    $details = [
        ['', ['Cash on delivery', 'الدفع عند الاستلام'], ['Pay the courier when your order arrives.', 'بتدفع للمندوب لما الطلب يوصلك.']],
        ['shipping-policy', ['Delivery in 2–5 days', 'توصيل 2–5 أيام'], ['Business days in Cairo, Giza and Alexandria.', 'أيام عمل في القاهرة والجيزة والإسكندرية.']],
        ['returns-exchange-policy', ['Returns and exchanges', 'استرجاع واستبدال'], ['Within 14 days, subject to the returns policy.', 'خلال 14 يوم، حسب شروط سياسة الاسترجاع.']],
    ];
    $icons = [
        '<rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/>',
        '<path d="M3 5h11v11H3zM14 9h4l3 3v4h-7"/><circle cx="7" cy="17" r="2" fill="white"/><circle cx="17" cy="17" r="2" fill="white"/>',
        '<path d="M3 4v5h5M3 9a8 8 0 1 1 1 9"/><path d="M12 7v5l3 2"/>',
    ];
    echo '<ul class="kiyo-shop-trust">';
    foreach ($details as $index => [$slug, $label, $description]) {
        $url = $slug !== '' ? kiyo_store_policy_link($slug) : '';
        $heading = esc_html(kiyo_text(...$label));
        echo '<li><span class="kiyo-shop-trust-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $icons[$index] . '</svg></span><div><strong>';
        echo $url ? '<a href="' . esc_url($url) . '">' . $heading . '</a>' : $heading;
        echo '</strong><p>' . esc_html(kiyo_text(...$description)) . '</p></div></li>';
    }
    echo '</ul>';
    echo '<aside class="kiyo-product-kit-prompt kiyo-shop-start"><div><p class="kiyo-shop-start-label" lang="en">START HERE</p><h2>' . esc_html(kiyo_text('Not sure where to start?', 'مش عارف تبدأ بإيه؟')) . '</h2>';
    echo '<p>' . esc_html(kiyo_text('The Core Kit includes foam, a brush and a cloth. See the cleaning guide to learn how to use them.', 'كيت كور فيه فوم وفرشة وفوطة للتنظيف. ولو عايز تعرف الخطوات الأول، شوف صفحة الاستخدام.')) . '</p>';
    echo '</div><div class="kiyo-shop-guide-actions">';
    if ($kit = kiyo_catalog_url('kit')) echo '<a class="button" href="' . esc_url($kit) . '">' . esc_html(kiyo_text('See Core Kit', 'شوف كيت كور')) . '</a>';
    if ($guide = kiyo_guide_url()) echo '<a class="button" href="' . esc_url($guide) . '">' . esc_html(kiyo_text('See the cleaning steps', 'شوف خطوات الاستخدام')) . '</a>';
    echo '</div></aside>';
}, 20);

function kiyo_store_localized_seed($value, $product, $field) {
    if (!function_exists('kiyo_has_translation_plugin') || kiyo_has_translation_plugin()) {
        return $value;
    }
    $key = kiyo_catalog_key($product);
    $copy = kiyo_store_product_copy($key);
    if ($key === 'protection' && $field === 'description') {
        $legacy = ['30 ml shoe protection spray that helps repel water and reduce dirt adhesion.', 'سائل حماية للكوتشي 30 مل، بيساعد على صدّ المية وتقليل التصاق التراب.'];
        if (in_array($value, $legacy, true)) {
            return kiyo_text(...$copy['description']);
        }
    }
    return isset($copy[$field]) && in_array($value, $copy[$field], true) ? kiyo_text(...$copy[$field]) : $value;
}

add_filter('the_title', function ($title, $id) {
    if (is_admin() || !function_exists('wc_get_product') || get_post_type($id) !== 'product') {
        return $title;
    }
    $product = wc_get_product($id);
    return $product ? kiyo_product_localized_value($product, 'name', $title) : $title;
}, 10, 2);

add_filter('woocommerce_product_get_name', function ($name, $product) {
    return kiyo_product_localized_value($product, 'name', $name);
}, 10, 2);

add_filter('woocommerce_product_get_short_description', function ($description, $product) {
    return kiyo_product_localized_value($product, 'short_description', $description);
}, 10, 2);

add_filter('woocommerce_short_description', function ($description) {
    global $product;
    return $product instanceof WC_Product && !is_admin()
        ? kiyo_product_localized_value($product, 'short_description', $description)
        : $description;
}, 5);

add_action('after_setup_theme', function () {
    add_theme_support('wc-product-gallery-slider');
});

add_action('wp_enqueue_scripts', function () {
    if (!function_exists('is_woocommerce') || !(is_woocommerce() || is_cart() || is_checkout())) {
        return;
    }
    wp_enqueue_style('kiyo-store', get_theme_file_uri('assets/kiyo-store.css'), [], filemtime(get_theme_file_path('assets/kiyo-store.css')));
    if (is_product() || (is_checkout() && !is_wc_endpoint_url())) {
        wp_enqueue_script('kiyo-store', get_theme_file_uri('assets/kiyo-store.js'), [], filemtime(get_theme_file_path('assets/kiyo-store.js')), true);
    }
}, 20);

add_filter('woocommerce_single_product_carousel_options', function ($options) {
    $options['controlNav'] = true;
    return $options;
});

add_filter('woocommerce_thankyou_order_received_text', function ($message, $order) {
    if (!$order || $order->get_payment_method() !== 'cod' || !$order->has_status(['processing', 'on-hold'])) {
        return $message;
    }
    return esc_html(kiyo_text(
        'Thank you, we received your order. We will contact you to confirm it before shipping.',
        'شكرًا ليك، طلبك وصلنا. استلمنا طلبك، وهنتواصل معاك على رقمك لتأكيده قبل الشحن.'
    ));
}, 10, 2);

add_action('woocommerce_thankyou_cod', function ($order_id) {
    $order = wc_get_order($order_id);
    if ($order && $order->has_status(['processing', 'on-hold'])) {
        echo '<section class="kiyo-order-next"><h2>' . esc_html(kiyo_text('What happens next?', 'الخطوات الجاية')) . '</h2><ol>';
        foreach ([['We contact you to confirm the order.', 'هنتواصل معاك لتأكيد الطلب.'], ['Delivery takes 2–5 business days in Cairo, Giza and Alexandria.', 'التوصيل 2–5 أيام عمل للقاهرة والجيزة والإسكندرية.'], ['Receive your order and pay the courier.', 'استلم طلبك وادفع للمندوب.']] as $step) {
            echo '<li>' . esc_html(kiyo_text(...$step)) . '</li>';
        }
        echo '</ol>';
        if ($whatsapp = kiyo_whatsapp_url()) {
            printf('<p><a class="button" href="%s">%s</a></p>', esc_url($whatsapp), esc_html(kiyo_text('Message us on WhatsApp about your order', 'كلّمنا على واتساب بخصوص طلبك')));
        }
        echo '</section>';
        printf(
            '<p><a class="button kiyo-order-continue" href="%s">%s</a></p>',
            esc_url(wc_get_page_permalink('shop')),
            esc_html(kiyo_text('Continue shopping', 'كمّل تسوّق'))
        );
    }
});

add_filter('woocommerce_single_product_image_thumbnail_html', function ($html, $attachment_id) {
    global $product;
    if ($attachment_id || !is_product() || !$product || !$product->is_type('simple') || $product->get_gallery_image_ids() || !kiyo_catalog_key($product)) {
        return $html;
    }
    return '<div class="woocommerce-product-gallery__image--placeholder kiyo-product-image-placeholder"><span>'
        . esc_html(kiyo_text('[Product photography]', '[صورة المنتج]')) . '</span></div>';
}, 10, 2);

function kiyo_store_current_copy() {
    global $product;
    return $product instanceof WC_Product ? kiyo_store_product_copy(kiyo_catalog_key($product)) : [];
}

add_action('woocommerce_single_product_summary', function () {
    $copy = kiyo_store_current_copy();
    if ($copy) {
        echo '<p class="kiyo-product-eyebrow">' . esc_html(kiyo_text(...$copy['eyebrow'])) . '</p>';
    }
}, 4);

function kiyo_store_render_product_summary(): void {
    global $product;
    $copy = kiyo_store_current_copy();
    if (!$copy) return;
    ?>
    <p class="kiyo-product-tagline"><?php kiyo_out(...$copy['tagline']); ?></p>
    <div class="woocommerce-product-details__short-description">
        <p><?php kiyo_out(...$copy['summary']); ?></p>
    </div>
    <?php if ($product instanceof WC_Product && $product->get_price() === '' && !$product->is_purchasable()) : ?>
        <p class="kiyo-product-availability"><?php kiyo_out('This product is not available to order yet. The price has not been set.', 'المنتج ده لسه مش متاح للطلب. السعر لسه ما اتحددش.'); ?></p>
    <?php endif; ?>
    <?php
}

function kiyo_store_shipping_summary() {
    $rates = kiyo_store_shipping_rates();
    if ($rates) {
        return sprintf(
            kiyo_text('Delivery in Egypt: %1$s (%2$s for Alexandria).', 'الشحن داخل مصر: %1$s (%2$s للإسكندرية).'),
            wc_price($rates['egypt']),
            wc_price($rates['alexandria'])
        );
    }
    return kiyo_text('Shipping calculated at checkout.', 'تكلفة الشحن تظهر عند إتمام الطلب.');
}

add_action('woocommerce_single_product_summary', function () {
    global $product;
    if (kiyo_store_current_copy() && $product->needs_shipping()) {
        echo '<p class="kiyo-product-shipping">' . wp_kses_post(kiyo_store_shipping_summary()) . '</p>';
    }
}, 25);

function kiyo_store_policy_link($slug) {
    $url = function_exists('kiyo_content_policy_urls') ? (kiyo_content_policy_urls()[$slug]['url'] ?? '') : '';
    return $url ?: (kiyo_footer_help_links()[$slug]['url'] ?? '');
}

function kiyo_store_product_detail($id, $label, $body, $url = '', $link_label = '') {
    ?>
    <details name="kiyo-product-details" id="<?php echo esc_attr($id); ?>">
        <summary><?php echo esc_html($label); ?></summary>
        <div class="kiyo-product-details-content">
            <?php echo wp_kses_post($body); ?>
            <?php if ($url) : ?>
                <a class="kiyo-product-detail-link" href="<?php echo esc_url($url); ?>"><?php echo esc_html($link_label); ?></a>
            <?php endif; ?>
        </div>
    </details>
    <?php
}

function kiyo_store_containing_kit(string $key): array {
    $component = kiyo_catalog_product($key);
    if (!$component) return [];
    foreach (kiyo_kit_ids() as $id) {
        $kit = wc_get_product($id);
        if ($kit && $kit->is_visible() && in_array($component->get_id(), kiyo_kit_components($kit), true)) {
            return ['key' => kiyo_catalog_key($kit), 'url' => $kit->get_permalink(), 'product' => $kit];
        }
    }
    return [];
}
function kiyo_store_packaging_markup(string $key): string {
    $components = match ($key) {
        'foam', 'kit' => ['foam'],
        'kit-fresh' => ['foam', 'fresh'],
        'kit-complete' => ['foam', 'protection', 'fresh'],
        default => [],
    };
    if (!$components) return '';

    $pending = kiyo_text('[Confirm with manufacturer before publishing]', '[تأكيد المصنّع قبل النشر]');
    $sections = [
        'foam' => [
            $key === 'foam' ? kiyo_text('Pack details', 'تفاصيل العبوة') : kiyo_text('KIYO Clean foam details', 'تفاصيل فوم كيو كلين'),
            esc_html(kiyo_text('Shoe cleaning foam, 150 ml.', 'فوم تنظيف للكوتشي، 150 مل.'))
                . ' <bdi lang="en" dir="ltr">Distilled water, non-ionic and amphoteric surfactants, organic solvents, emulsifiers, preservatives, fragrance.</bdi> '
                . esc_html($pending),
        ],
        'protection' => [
            kiyo_text('KIYO Shield liquid details', 'تفاصيل سائل كيو شيلد'),
            esc_html(kiyo_text(
                'Shoe protection spray, 30 ml. A water-based formula with water-repellent agents that help form a protective layer and reduce dirt adhesion.',
                'سبراي حماية للكوتشي، 30 مل. تركيبة أساسها مية، فيها مواد طاردة للمية بتساعد على تكوين طبقة حماية وتقليل التصاق التراب.'
            ) . ' ' . $pending),
        ],
        'fresh' => [
            kiyo_text('KIYO Fresh spray details', 'تفاصيل سبراي كيو فريش'),
            esc_html(kiyo_text(
                'Shoe freshening spray, 100 ml. [Scent and ingredients: confirm with manufacturer before publishing]',
                'سبراي منعش للكوتشي، 100 مل. [الريحة والمكوّنات: تأكيد المصنّع قبل النشر]'
            )),
        ],
    ];
    $html = '';
    foreach ($components as $component) {
        [$heading, $body] = $sections[$component];
        $html .= '<strong>' . esc_html($heading) . '</strong><p>' . $body . '</p>';
    }
    return $html . '<strong>' . esc_html(kiyo_text('Warnings', 'تحذيرات')) . '</strong><p>' . esc_html(kiyo_text(
        'Do not swallow. Avoid contact with eyes. Keep out of reach of children.',
        'مش للبلع. تجنّب العينين. بعيد عن متناول الأطفال.'
    )) . '</p>';
}


add_action('woocommerce_single_product_summary', function () {
    global $product;
    $copy = kiyo_store_current_copy();
    if (!$copy) {
        return;
    }
    $key = kiyo_catalog_key($product);
    $guide = function_exists('kiyo_guide_url') ? kiyo_guide_url() : '';
    if (in_array($key, ['foam', 'kit'], true) && $guide) {
        printf('<a class="kiyo-product-guide" href="%s">%s</a>', esc_url($guide), esc_html(kiyo_text(...$copy['guide'])));
    }
    $kit_prompt = [
        'foam' => ['Need a shoe cleaning brush and a microfiber towel?', 'محتاج فرشة تنظيف الكوتشي وفوطة ميكروفايبر؟'],
        'brush' => ['Need the foam and towel?', 'محتاج الفوم والفوطة؟'],
        'towel' => ['Need the foam and the brush?', 'محتاج الفوم والفرشة؟'],
    ][$key] ?? ['See it in a kit', 'شوف المنتج ضمن كيت'];
    $kit = kiyo_store_containing_kit($key);
    $packaging = kiyo_store_packaging_markup($key) ?: wpautop(kiyo_product_localized_value($product, 'packaging') ?: kiyo_text(...$copy['details']));
    $care = in_array($key, ['brush', 'towel'], true);
    ?>
    <div class="kiyo-product-details">
        <?php
        if (isset($copy['materials'])) {
            $materials = wpautop(esc_html(kiyo_text(...$copy['materials'])));
            $material_guide = in_array($key, ['protection', 'fresh'], true) ? '' : $guide;
            if ($material_guide) {
                $materials .= wpautop(esc_html(kiyo_text('Each material has its own instructions on the guide page.', 'كل خامة ليها خطوات مخصوصة في صفحة الخطوات.')));
            }
            kiyo_store_product_detail('tab-materials', kiyo_text('Suitable materials', 'الخامات المناسبة'), $materials, $material_guide, kiyo_text(...$copy['guide']));
        }
        kiyo_store_product_detail('tab-packaging', $care ? kiyo_text('Details and care', 'التفاصيل والعناية') : kiyo_text('Ingredients and warnings', 'المكوّنات والتحذيرات'), $packaging);
        kiyo_store_product_detail('tab-shipping', kiyo_text('Shipping and delivery', 'الشحن والتوصيل'), wpautop(esc_html(kiyo_text(
            'Delivery takes 2 to 5 business days to Cairo, Giza and Alexandria, and 2 to 7 days to other governorates.',
            'التوصيل من 2 لـ 5 أيام عمل للقاهرة والجيزة والإسكندرية، ومن 2 لـ 7 أيام لباقي المحافظات.'
        ))), kiyo_store_policy_link('shipping-policy'), kiyo_text('Read the full shipping and delivery policy', 'سياسة الشحن والتوصيل كاملة'));
        kiyo_store_product_detail('tab-returns', kiyo_text('Returns and exchanges', 'الاسترجاع والاستبدال'), wpautop(kiyo_text(
            'We accept returns or exchanges within 14 days of receipt when the product is sealed, unused and in its original condition. Opened or used items can only be returned if they arrived damaged or faulty. If you receive a damaged or wrong item, contact us within 72 hours and send photos or video.',
            'بنقبل الاسترجاع أو الاستبدال خلال 14 يوم من استلام الطلب، لو المنتج مقفول وغير مستخدم وفي حالته الأصلية. المنتجات اللي اتفتحت أو اتستخدمت مش بتتسترجع إلا لو وصلت تالفة أو فيها عيب. لو استلمت منتج تالف أو غلط، كلّمنا خلال 72 ساعة وابعتلنا صور أو فيديو.'
        )), kiyo_store_policy_link('returns-exchange-policy'), kiyo_text('Read the full returns and exchanges policy', 'سياسة الاسترجاع والاستبدال كاملة'));
        ?>
    </div>
    <?php if ($kit) : ?>
        <aside class="kiyo-product-kit-prompt">
            <strong><?php kiyo_out(...$kit_prompt); ?></strong>
            <p><?php echo esc_html(wp_strip_all_tags($kit['product']->get_short_description())); ?></p>
            <a class="button" href="<?php echo esc_url($kit['url']); ?>"><?php echo esc_html(sprintf(kiyo_text('See %s', 'شوف %s'), $kit['product']->get_name())); ?></a>
        </aside>
    <?php endif; ?>
    <?php
}, 45);

add_filter('woocommerce_product_tabs', function (array $tabs): array {
    global $product;
    if ($product instanceof WC_Product && !kiyo_store_current_copy()) {
        $packaging = kiyo_product_localized_value($product, 'packaging');
        if ($packaging !== '') {
            $tabs['kiyo_packaging'] = [
                'title' => kiyo_text('Ingredients and care', 'المكونات والعناية'),
                'priority' => 15,
                'callback' => static function () use ($packaging) {
                    echo wp_kses_post(wpautop($packaging));
                },
            ];
        }
    }
    return $tabs;
});

add_action('woocommerce_after_single_product_summary', function () {
    global $product;
    $copy = kiyo_store_current_copy();
    if (!$copy) {
        return;
    }
    $key = kiyo_catalog_key($product);
    $guide = function_exists('kiyo_guide_url') ? kiyo_guide_url() : '';
    $foam_icons = ['M12 3 4 7v5c0 4 3 7 8 9 5-2 8-5 8-9V7l-8-4Zm-4 9 3 3 5-6', 'm13 2-8 12h6l-1 8 9-12h-6l1-8Z', 'm3 9 9-5 9 5-9 5-9-5Zm0 5 9 5 9-5'];
    if (isset($copy['benefits'])) : ?>
        <section class="kiyo-product-panel<?php echo $key === 'foam' ? ' kiyo-foam-benefits' : ''; ?>">
            <?php if ($key === 'foam') : ?><p class="eyebrow" lang="en" dir="ltr">WHY KIYO FOAM</p><?php endif; ?>
            <?php $benefits_name = in_array($key, ['kit', 'kit-fresh', 'kit-complete'], true) ? 'KIYO ' . $copy['name'][0] : $copy['name'][0]; ?>
            <h2><?php echo esc_html(sprintf(kiyo_text('Why %s?', 'ليه %s؟'), kiyo_text($benefits_name, $copy['name'][1]))); ?></h2>
            <ul class="kiyo-product-benefits">
                <?php foreach ($copy['benefits'] as $index => [$title, $description]) : ?>
                    <li>
                        <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo esc_attr($key === 'foam' ? $foam_icons[$index] : ['M12 3 4 7v5c0 4 3 7 8 9 5-2 8-5 8-9V7l-8-4Zm-4 9 3 3 5-6','M12 3v18M3 12h18M6 6l12 12M18 6 6 18','M9 3h6v5l4 4v8H5v-8l4-4V3Z','M4 5h16v14H4zM8 9h8M8 15h8','M3 11l9-8 9 8v10H3zM9 21v-6h6v6','M3 12l6 6L21 6'][$index % 6]); ?>"/></svg>
                        <h3><?php kiyo_out(...$title); ?></h3>
                        <p><?php kiyo_out(...$description); ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif;
    if (isset($copy['steps'])) : ?>
        <section class="kiyo-product-panel<?php echo $key === 'foam' ? ' kiyo-foam-usage' : ''; ?>">
            <?php if ($key === 'foam') : ?><p class="eyebrow" lang="en" dir="ltr">HOW TO USE</p><?php endif; ?>
            <h2><?php kiyo_out('How do you use it?', 'إزاي تستخدمه؟'); ?></h2>
            <div class="kiyo-product-steps-panel">
            <div>
            <ol class="kiyo-product-steps">
                <?php foreach ($copy['steps'] as $step) : ?>
                    <li><?php echo esc_html(kiyo_text(...$step)); ?></li>
                <?php endforeach; ?>
            </ol>
            <?php if ($key === 'foam') : ?><p><?php kiyo_out('The steps vary a little by material.', 'الخطوات بتختلف شوية حسب الخامة.'); ?></p><?php endif; ?>
            </div>
            <?php if ($guide && $key !== 'protection') : ?>
                <a class="button" href="<?php echo esc_url($guide); ?>"><?php echo esc_html(kiyo_text(...$copy['guide'])); ?></a>
            <?php endif; ?>
            </div>
        </section>
    <?php endif;
    if (!in_array($key, ['protection', 'fresh'], true) && function_exists('kiyo_render_before_after')) {
        $description = [
            'foam' => ['KIYO Clean foam on six materials. Swipe left or right to see the difference.', 'فوم كيو كلين على ست خامات. اسحب يمين وشمال وشوف الفرق.'],
            'brush' => ['See the results after gentle brushing.', 'شوف النتيجة بعد التحريك بفرشة تنظيف الكوتشي.'],
            'towel' => ['See the results after wiping with Microfiber Towel.', 'شوف النتيجة بعد المسح بفوطة ميكروفايبر.'],
        ][$key] ?? ['Compare the results across six shoe materials.', 'قارن النتائج على ست خامات للكوتشي.'];
        kiyo_render_before_after([], [
            'heading' => kiyo_text('Before and after on every material', 'قبل وبعد على كل خامة'),
            'description' => kiyo_text(...$description),
            'eyebrow' => $key === 'foam' ? 'BEFORE · AFTER' : '',
        ]);
    }
    $related = kiyo_store_containing_kit($key);
    if ($related) :
        $related_product = $related['product'];
        $related_price = $related_product ? $related_product->get_price_html() : ($related['key'] === 'kit' ? kiyo_text('EGP 275', '275 جنيه') : '');
        $foam_core = $key === 'foam' && $related['key'] === 'kit';
        $related_title = $foam_core ? ['Complete it with the kit', 'كمّله بالكيت'] : ['See it in a kit', 'شوفه ضمن كيت'];
        ?>
        <aside class="kiyo-product-kit<?php echo $foam_core ? ' kiyo-foam-kit' : ''; ?>">
            <div>
                <?php if ($foam_core) : ?><p class="eyebrow" lang="en" dir="ltr">CORE KIT</p><?php endif; ?>
                <h2><?php kiyo_out(...$related_title); ?></h2>
                <?php if ($foam_core) : ?>
                    <p><?php kiyo_out('Everything you need for cleaning, in one box.', 'كل اللي محتاجه للتنظيف في علبة واحدة.'); ?></p>
                    <ul class="kiyo-foam-kit-contents">
                        <?php foreach (kiyo_kit_components($related_product) as $component_id) :
                            $component = wc_get_product($component_id);
                            if ($component && $component->get_status() === 'publish') : ?>
                                <li><?php echo esc_html($component->get_name()); ?></li>
                            <?php endif;
                        endforeach; ?>
                    </ul>
                    <div class="kiyo-foam-kit-actions">
                        <strong><?php echo wp_kses_post($related_price); ?></strong>
                        <a class="button" href="<?php echo esc_url($related['url']); ?>"><?php kiyo_out('See Core Kit', 'شوف كيت كور'); ?></a>
                    </div>
                <?php else : ?>
                    <p><?php echo esc_html(wp_strip_all_tags($related_product->get_short_description())); ?></p>
                    <?php echo wp_kses_post($related_price); ?>
                <?php endif; ?>
            </div>
            <?php if ($foam_core) : ?>
                <div class="kiyo-foam-kit-image">
                    <?php if ($related_product && $related_product->get_image_id()) : ?>
                        <?php echo wp_get_attachment_image($related_product->get_image_id(), 'medium_large', false, ['loading' => 'lazy']); ?>
                    <?php else : ?>
                        <span><?php kiyo_out('[Kit photo]', '[صورة الكيت]'); ?></span>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <a class="button" href="<?php echo esc_url($related['url']); ?>"><?php echo esc_html($related_product->get_name()); ?></a>
            <?php endif; ?>
        </aside>
    <?php endif;

    $faq_links = [
        'guide' => [$guide, kiyo_text(...$copy['guide'])],
        'laces' => [$guide, kiyo_text('See the cleaning guide', 'شوف صفحة خطوات الاستخدام')],
        'returns' => [kiyo_store_policy_link('returns-exchange-policy'), kiyo_text('Read the full returns and exchanges policy', 'سياسة الاسترجاع والاستبدال كاملة')],
    ];
    $faq = array_map(static fn($entry) => [
        'question' => kiyo_text(...$entry[0]),
        'answer' => kiyo_text(...$entry[1]),
        'link' => $faq_links[$entry[2] ?? ''] ?? [],
    ], $copy['faq'] ?? []);
    if ($faq && function_exists('kiyo_render_faq')) {
        kiyo_render_faq($faq, ['id' => 'product-faq']);
    }

    $reviews = get_comments(['post_id' => $product->get_id(), 'status' => 'approve', 'type' => 'review', 'number' => 3]);
    ?>
    <section class="kiyo-product-reviews<?php echo $key === 'fresh' ? ' kiyo-product-reviews--desktop' : ''; ?>" aria-labelledby="kiyo-product-reviews-title">
        <h2 id="kiyo-product-reviews-title"><?php kiyo_out('Customer reviews', 'آراء العملاء'); ?></h2>
        <?php if ($reviews) : ?>
            <ol class="commentlist">
                <?php wp_list_comments(['callback' => 'woocommerce_comments', 'page' => 1, 'per_page' => 3], $reviews); ?>
            </ol>
        <?php else : ?>
            <p><?php kiyo_out('Reviews appear after real orders and with customers’ permission.', 'بتظهر بعد أول طلبات حقيقية، وبإذن أصحابها.'); ?></p>
        <?php endif; ?>
    </section>
    <?php
}, 9);

add_filter('body_class', function (array $classes): array {
    if (function_exists('is_product') && is_product()) {
        $product = wc_get_product(get_queried_object_id());
        if ($product && ($key = kiyo_catalog_key($product))) {
            $classes[] = 'kiyo-design-product';
            $classes[] = 'kiyo-design-product-' . $key;
        }
    }
    return $classes;
});

add_action('woocommerce_before_single_product', function () {
    global $product;
    if (kiyo_store_current_copy()) {
        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
        add_action('woocommerce_single_product_summary', 'kiyo_store_render_product_summary', 7);
        remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
        remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15);
        remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
        if ($product->is_type('simple')) {
            remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20);
            add_action('woocommerce_before_single_product_summary', 'kiyo_store_product_gallery', 20);
        }
        ?>
        <nav class="kiyo-product-breadcrumb woocommerce-breadcrumb" aria-label="<?php kiyo_out('Breadcrumb', 'مسار الصفحة'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php kiyo_out('Home', 'الرئيسية'); ?></a>
            <span aria-hidden="true"> / </span>
            <a href="<?php echo esc_url(kiyo_shop()); ?>"><?php kiyo_out('Products', 'المنتجات'); ?></a>
            <span aria-hidden="true"> / </span>
            <span aria-current="page"><?php echo esc_html($product->get_name()); ?></span>
        </nav>
        <?php
    }
});

function kiyo_store_product_gallery(): void {
    global $product;
    $ids = array_values(array_filter(array_unique(array_merge([$product->get_image_id()], $product->get_gallery_image_ids()))));
    $slots = array_pad(array_slice($ids, 0, 5), 5, 0);
    echo '<div class="images kiyo-product-gallery" data-kiyo-product-gallery>';
    foreach ($slots as $index => $id) {
        printf('<div class="kiyo-gallery-main" data-gallery-slide="%d"%s>', $index, $index ? ' hidden' : '');
        if ($id) {
            echo wp_get_attachment_image($id, 'large', false, ['loading' => $index ? 'lazy' : 'eager']);
        } else {
            echo '<span>' . esc_html(kiyo_text('[Product photography]', '[صورة المنتج]')) . '</span>';
        }
        echo '</div>';
    }
    echo '<div class="kiyo-gallery-thumbs">';
    foreach ($slots as $index => $id) {
        printf('<button type="button" data-gallery-select="%d" aria-pressed="%s" aria-label="%s">', $index, $index ? 'false' : 'true', esc_attr(sprintf(kiyo_text('View photo %d', 'عرض الصورة %d'), $index + 1)));
        echo $id ? wp_get_attachment_image($id, 'thumbnail', false, ['alt' => '', 'loading' => 'lazy']) : esc_html((string) ($index + 1));
        echo '</button>';
    }
    echo '</div></div>';
}

// Render the KIYO checkout through the same WooCommerce form for block and shortcode pages.
add_filter('pre_render_block', function ($content, $block) {
    if ($content === null && ($block['blockName'] ?? '') === 'woocommerce/checkout' && is_checkout()) {
        return do_shortcode('[woocommerce_checkout]');
    }
    return $content;
}, 10, 2);

add_filter('woocommerce_cart_item_name', function ($name, $item) {
    if (!is_checkout() || is_order_received_page()) return $name;
    $image = isset($item['data']) ? $item['data']->get_image('thumbnail', ['class' => 'kiyo-checkout-item-image']) : '';
    $quantity = sprintf(kiyo_text('Quantity: %s', 'الكمية: %s'), wc_format_localized_decimal($item['quantity']));
    return '<div class="kiyo-summary-product">' . $image . '<div><strong>' . $name
        . '</strong><small>' . esc_html($quantity) . '</small></div></div>';
}, 20, 2);

add_filter('woocommerce_checkout_cart_item_quantity', '__return_empty_string');

add_action('woocommerce_before_checkout_form', function ($checkout) {
    if (!WC()->cart || WC()->cart->is_empty() || is_wc_endpoint_url()
        || (!$checkout->is_registration_enabled() && $checkout->is_registration_required() && !is_user_logged_in())) {
        return;
    }
    $items = array_filter(WC()->cart->get_cart(), static function ($item, $key) {
        return $item['data']->exists() && $item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $item, $key);
    }, ARRAY_FILTER_USE_BOTH);
    if (!$items) return;
    ?>
    <div class="kiyo-checkout-layout">
    <form class="kiyo-checkout-cart kiyo-product-panel" action="<?php echo esc_url(wc_get_checkout_url()); ?>" method="post" aria-labelledby="kiyo-checkout-cart-heading">
        <h2 id="kiyo-checkout-cart-heading" class="kiyo-checkout-step"><span aria-hidden="true">1</span><?php kiyo_out('Your order', 'طلبك'); ?></h2>
        <ul class="kiyo-checkout-lines">
            <?php foreach ($items as $key => $item) :
                $product = $item['data'];
                $name = $product->get_name();
                ?>
                <li>
                    <div class="kiyo-checkout-line-product">
                        <?php echo wp_kses_post($product->get_image('woocommerce_thumbnail', ['class' => 'kiyo-checkout-item-image'])); ?>
                        <div>
                            <strong><?php echo esc_html($name); ?></strong>
                            <?php echo wc_get_formatted_cart_item_data($item); ?>
                            <a class="kiyo-checkout-remove" href="<?php echo esc_url(wc_get_cart_remove_url($key)); ?>"
                               aria-label="<?php echo esc_attr(sprintf(kiyo_text('Remove %s', 'احذف %s'), $name)); ?>"><?php kiyo_out('Remove', 'حذف'); ?></a>
                        </div>
                    </div>
                    <div class="kiyo-checkout-line-actions">
                        <?php if ($product->is_sold_individually()) : ?>
                            <span><?php kiyo_out('Quantity: 1', 'الكمية: 1'); ?></span>
                        <?php else : ?>
                            <?php woocommerce_quantity_input([
                                'input_name' => "cart[$key][qty]",
                                'input_value' => $item['quantity'],
                                'min_value' => 0,
                                'max_value' => $product->get_max_purchase_quantity(),
                                'product_name' => $name,
                            ], $product); ?>
                        <?php endif; ?>
                        <strong><?php echo wp_kses_post(WC()->cart->get_product_subtotal($product, $item['quantity'])); ?></strong>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="kiyo-checkout-cart-footer">
            <button type="submit" class="button" name="update_cart" value="1"><?php kiyo_out('Update order', 'حدّث طلبك'); ?></button>
            <a href="<?php echo esc_url(kiyo_shop()); ?>"><span aria-hidden="true"><?php echo is_rtl() ? '←' : '→'; ?></span> <?php kiyo_out('Continue shopping', 'كمّل تسوّق'); ?></a>
        </div>
        <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
    </form>
    <?php
    do_action('kiyo_checkout_cart_rendered');
}, 20);

add_action('woocommerce_after_checkout_form', function () {
    if (did_action('kiyo_checkout_cart_rendered')) echo '</div>';
}, 0);

add_action('woocommerce_checkout_billing', function () {
    ?>
    <div class="kiyo-checkout-delivery-heading">
        <h2 class="kiyo-checkout-step"><span aria-hidden="true">2</span><?php kiyo_out('Delivery details', 'بيانات التوصيل'); ?></h2>
        <?php if (WC()->cart && WC()->cart->needs_shipping()) : ?>
            <p><?php echo wp_kses_post(kiyo_store_shipping_summary()); ?></p>
        <?php endif; ?>
    </div>
    <?php
}, 1);

add_action('woocommerce_checkout_order_review', function () {
    ?>
    <div class="kiyo-checkout-summary-heading">
        <?php if (is_rtl()) : ?><p class="kiyo-store-eyebrow" lang="en">Summary</p><?php endif; ?>
        <h2><?php kiyo_out('Order summary', 'ملخص الطلب'); ?></h2>
    </div>
    <?php
}, 1);

add_action('woocommerce_review_order_after_shipping', function () {
    $rates = kiyo_store_shipping_rates();
    if (!$rates) return;
    ?>
    <tr class="kiyo-checkout-shipping-note"><td colspan="2"><?php
        echo wp_kses_post(sprintf(kiyo_text('%s for Alexandria', '%s للإسكندرية'), wc_price($rates['alexandria'])));
    ?></td></tr>
    <?php
});

add_action('woocommerce_checkout_after_customer_details', function () {
    $cod = WC()->payment_gateways()->payment_gateways()['cod'] ?? null;
    if (!WC()->cart || !WC()->cart->needs_payment() || !$cod || $cod->enabled !== 'yes') return;
    ?>
    <section class="kiyo-checkout-payment-card">
        <h2 class="kiyo-checkout-step"><span aria-hidden="true">3</span><?php kiyo_out('Payment method', 'طريقة الدفع'); ?></h2>
        <strong><?php kiyo_out('Cash on delivery', 'الدفع عند الاستلام'); ?></strong>
        <p><?php kiyo_out('Pay the courier when your order arrives.', 'بتدفع المبلغ للمندوب لما الطلب يوصلك.'); ?></p>
    </section>
    <?php
});

add_action('woocommerce_review_order_after_submit', function () {
    if (is_wc_endpoint_url('order-pay')) return;
    echo '<p class="kiyo-checkout-submit-note">';
    kiyo_out('Pay the courier on delivery. Eligible returns and exchanges within 14 days.', 'بتدفع للمندوب عند الاستلام. الاسترجاع والاستبدال خلال 14 يوم حسب السياسة.');
    echo '</p>';
});

add_filter('woocommerce_order_button_text', function ($label) {
    return is_checkout() && !is_wc_endpoint_url() ? kiyo_text('Confirm order', 'تأكيد الطلب') : $label;
});

add_filter('woocommerce_available_payment_gateways', function ($gateways) {
    if (is_checkout() && !is_wc_endpoint_url('order-pay')) {
        return array_intersect_key($gateways, ['cod' => true]);
    }
    return $gateways;
});

add_filter('woocommerce_get_terms_and_conditions_checkbox_text', function ($text) {
    $returns = kiyo_store_policy_link('returns-exchange-policy');
    if (kiyo_store_is_arabic_checkout()) {
        $text = 'موافق على [terms]';
    }
    if ($returns) {
        $text .= ' ' . sprintf(kiyo_text('and the %s', 'وسياسة %s'),
            '<a href="' . esc_url($returns) . '">' . esc_html(kiyo_text('returns and exchanges policy', 'الاسترجاع والاستبدال')) . '</a>');
    }
    return $text;
});

// Open the published, localized terms page from the checkout consent link.
// WooCommerce keeps its checkbox and server-side consent validation.
remove_action('woocommerce_checkout_terms_and_conditions', 'wc_terms_and_conditions_page_content', 30);

function kiyo_store_is_arabic_checkout(): bool {
    return is_rtl() && function_exists('is_checkout') && is_checkout() && !is_wc_endpoint_url();
}

add_action('template_redirect', function () {
    if (kiyo_store_is_arabic_checkout()) {
        remove_action('woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10);
        add_action('woocommerce_after_checkout_form', 'woocommerce_checkout_coupon_form', 20);
    }
});

add_filter('woocommerce_terms_and_conditions_page_id', function ($page_id) {
    if ($page_id || !kiyo_store_is_arabic_checkout()) return $page_id;

    $page = kiyo_content_find_policy_page('terms');
    if (!$page || !kiyo_localized_page_link($page->ID)) return $page_id;

    return function_exists('pll_get_post')
        ? (int) pll_get_post($page->ID)
        : (int) apply_filters('wpml_object_id', $page->ID, 'page', false);
});

add_filter('pre_option_woocommerce_ship_to_destination', function ($value) {
    return kiyo_store_is_arabic_checkout() ? 'billing_only' : $value;
});

add_filter('woocommerce_get_country_locale', function ($locale) {
    if (!kiyo_store_is_arabic_checkout()) return $locale;

    $delivery_fields = [
        'phone' => ['label' => 'رقم الموبايل', 'priority' => 15, 'required' => true],
        'state' => ['label' => 'المحافظة', 'priority' => 45, 'required' => true],
        'city' => ['label' => 'المدينة / المنطقة', 'priority' => 46],
        'address_1' => ['label' => 'العنوان بالتفصيل', 'priority' => 60],
    ];
    foreach ($delivery_fields as $key => $field) {
        $locale['EG'][$key] = array_replace($locale['EG'][$key] ?? [], $field);
    }
    return $locale;
});

add_filter('woocommerce_get_privacy_policy_text', function ($text, $type) {
    if ($type === 'checkout' && $text && kiyo_store_is_arabic_checkout()) {
        return 'بنستخدم بياناتك لتجهيز طلبك وتوصيله وفقًا لـ[privacy_policy].';
    }
    return $text;
}, 10, 2);

add_filter('woocommerce_checkout_fields', function ($fields) {
    foreach (['billing_phone' => 15, 'billing_state' => 45, 'billing_city' => 46] as $field => $priority) {
        if (isset($fields['billing'][$field])) {
            $fields['billing'][$field]['priority'] = $priority;
        }
    }
    if (isset($fields['billing']['billing_first_name'])) {
        $fields['billing']['billing_first_name']['label'] = kiyo_text('Full name', 'الاسم بالكامل');
        $fields['billing']['billing_first_name']['class'] = ['form-row-wide'];
        if (isset($fields['billing']['billing_last_name'])) {
            $fields['billing']['billing_last_name']['required'] = false;
            $fields['billing']['billing_last_name']['class'][] = 'kiyo-optional-last-name';
        }
    }
    $delivery_copy = [
        'billing_first_name' => ['', kiyo_text('Your name', 'اسمك')],
        'billing_phone' => [kiyo_text('Mobile number', 'رقم الموبايل'), '01XXXXXXXXX'],
        'billing_state' => [kiyo_text('Governorate', 'المحافظة'), kiyo_text('Choose a governorate', 'اختار المحافظة')],
        'billing_city' => [kiyo_text('City / area', 'المدينة / المنطقة'), kiyo_text('e.g. Nasr City', 'مثال: مدينة نصر')],
        'billing_address_1' => [kiyo_text('Full address', 'العنوان بالتفصيل'), kiyo_text('Street, building, floor, apartment', 'الشارع، رقم العمارة، الدور، الشقة')],
    ];
    foreach ($delivery_copy as $key => [$label, $placeholder]) {
        if (!isset($fields['billing'][$key])) continue;
        if ($label !== '') $fields['billing'][$key]['label'] = $label;
        $fields['billing'][$key]['placeholder'] = $placeholder;
    }
    if (kiyo_store_is_arabic_checkout()) {
        if (isset($fields['billing']['billing_phone'])) {
            $fields['billing']['billing_phone']['required'] = true;
            unset($fields['billing']['billing_phone']['label_class']);
        }
        if (isset($fields['billing']['billing_address_1'])) {
            $fields['billing']['billing_address_1']['priority'] = 60;
        }
        unset($fields['billing']['billing_address_2']);

        if (isset($fields['billing']['billing_email'])
            && !WC()->checkout()->is_registration_enabled()
            && !WC()->checkout()->is_registration_required()) {
            $fields['billing']['billing_email']['required'] = false;
        }
    }
    if (isset($fields['order']['order_comments'])) {
        $fields['order']['order_comments']['label'] = kiyo_text('Order notes', 'ملاحظات على الطلب');
        $fields['order']['order_comments']['placeholder'] = kiyo_text('A landmark or anything the courier should know', 'علامة مميزة أو أي حاجة المندوب محتاج يعرفها');
    }
    return $fields;
}, 30);

add_filter('wc_get_template', function ($template, $name, $args) {
    $order = $args['order'] ?? null;
    if ($name === 'checkout/thankyou.php' && $order instanceof WC_Order && $order->get_payment_method() === 'cod'
        && $order->has_status(['processing', 'on-hold'])) {
        return get_theme_file_path('inc/kiyo-thankyou.php');
    }
    return $template;
}, 10, 3);

function kiyo_store_shipping_rates() {
    $zone_ids = get_option('kiyo_store_shipping_zones', []);
    if (get_woocommerce_currency() !== 'EGP' || empty($zone_ids['alexandria']) || empty($zone_ids['egypt'])) {
        return [];
    }
    $rates = [];
    foreach (['alexandria' => 'EGALX', 'egypt' => 'EGC'] as $key => $state) {
        $zone = WC_Shipping_Zones::get_zone_matching_package(['destination' => ['country' => 'EG', 'state' => $state, 'postcode' => '']]);
        if ($zone->get_id() !== (int) $zone_ids[$key]) {
            return [];
        }
        $methods = $zone ? $zone->get_shipping_methods(true) : [];
        $method = reset($methods);
        if (count($methods) !== 1 || $method->id !== 'flat_rate' || !is_numeric($method->get_option('cost')) || $method->is_taxable()) {
            return [];
        }
        $rates[$key] = (float) $method->get_option('cost');
    }
    return $rates;
}

add_action('admin_menu', function () {
    if (class_exists('WooCommerce')) {
        add_submenu_page('woocommerce', 'KIYO Store Setup', 'KIYO Store Setup', 'manage_woocommerce', 'kiyo-store-setup', 'kiyo_store_setup_screen');
    }
});

function kiyo_store_setup_screen() {
    if (!current_user_can('manage_woocommerce')) {
        return;
    }
    $result = isset($_GET['result']) ? sanitize_key(wp_unslash($_GET['result'])) : '';
    $messages = [
        'catalog' => 'The catalog draft setup finished. Existing SKUs were left as saved.',
        'fulfillment' => 'Egyptian shipping zones are ready. Previously configured payment settings were retained.',
        'shipping-exists' => 'Shipping settings are already present. Configure the KIYO rates and cash on delivery through WooCommerce settings.',
        'currency' => 'Select Egyptian pounds (EGP) and enable Egyptian shipping destinations before applying this setup.',
        'error' => 'Setup stopped. Review existing products and shipping settings before retrying.',
        'busy' => 'A KIYO setup is already running.',
    ];
    ?>
    <div class="wrap">
        <h1>KIYO Store Setup</h1>
        <?php if (isset($messages[$result])) : ?>
            <div class="notice notice-info"><p><?php echo esc_html($messages[$result]); ?></p></div>
        <?php endif; ?>
        <h2>Product drafts</h2>
        <p>Set up the eight handoff products as drafts. Review prices, photography, stock, translations and approved copy in Products before publishing.</p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="kiyo_setup_catalog">
            <?php wp_nonce_field('kiyo_setup_catalog'); ?>
            <?php submit_button('Create missing catalog drafts'); ?>
        </form>
        <h2>Fulfillment</h2>
        <p>For a store without shipping zones, create EGP 75 Alexandria and EGP 70 Egypt flat-rate delivery. Cash on delivery will be enabled if it has no saved settings.</p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="kiyo_setup_fulfillment">
            <?php wp_nonce_field('kiyo_setup_fulfillment'); ?>
            <?php submit_button('Apply shipping and cash on delivery', 'secondary'); ?>
        </form>
    </div>
    <?php
}

add_action('admin_post_kiyo_setup_catalog', function () {
    kiyo_store_handle_setup('kiyo_setup_catalog', 'kiyo_store_create_drafts');
});

add_action('admin_post_kiyo_setup_fulfillment', function () {
    kiyo_store_handle_setup('kiyo_setup_fulfillment', 'kiyo_store_create_fulfillment');
});

function kiyo_store_handle_setup($action, $setup) {
    if (!current_user_can('manage_woocommerce') || !class_exists('WooCommerce')) {
        wp_die('You do not have permission to configure this store.', '', ['response' => 403]);
    }
    check_admin_referer($action);
    $lock = $action . '_lock';
    $result = 'busy';
    if (add_option($lock, time(), '', false)) {
        try {
            $result = $setup();
        } catch (Exception $exception) {
            wc_get_logger()->error($exception->getMessage(), ['source' => 'kiyo-store-setup']);
            $result = 'error';
        } finally {
            delete_option($lock);
        }
    }
    wp_safe_redirect(add_query_arg(['page' => 'kiyo-store-setup', 'result' => $result], admin_url('admin.php')));
    exit;
}

function kiyo_store_create_drafts(bool $publish = false) {
    $language = function_exists('pll_default_language') ? pll_default_language() : apply_filters('wpml_default_language', null);
    $arabic = $language ? $language === 'ar' : str_starts_with(get_locale(), 'ar');
    foreach (kiyo_catalog_entries() as $key => $entry) {
        [$sku, $name_en, $name_ar, , , $description_en, $description_ar] = $entry;
        $slug = kiyo_store_product_copy($key)['slug'];
        if (wc_get_product_id_by_sku($sku) || get_page_by_path($slug, OBJECT, 'product')) {
            continue;
        }
        $product = new WC_Product_Simple();
        $product->set_name($arabic ? $name_ar : $name_en);
        $product->set_slug($slug);
        $product->set_short_description($arabic ? $description_ar : $description_en);
        $product->set_description($arabic ? $description_ar : $description_en);
        $product->set_sku($sku);
        $product->set_status($publish ? 'publish' : 'draft');
        $product->update_meta_data('_kiyo_catalog_key', $key);
        $product->update_meta_data('_kiyo_product_primary_language', $arabic ? 'ar' : 'en');
        $other = $arabic ? 'en' : 'ar';
        $product->update_meta_data(kiyo_product_translation_key('name', $other), $arabic ? $name_en : $name_ar);
        $product->update_meta_data(kiyo_product_translation_key('description', $other), $arabic ? $description_en : $description_ar);
        $product->update_meta_data(kiyo_product_translation_key('short_description', $other), $arabic ? $description_en : $description_ar);
        if ($key === 'kit' && get_woocommerce_currency() === 'EGP') {
            $product->set_regular_price('275');
        }
        $id = $product->save();
        if (!$id) {
            throw new RuntimeException('Could not save product draft ' . $sku);
        }
        if ($language && function_exists('pll_set_post_language')) {
            pll_set_post_language($id, $language);
        }
    }
    return 'catalog';
}

function kiyo_store_create_fulfillment() {
    $countries = WC()->countries;
    if (get_woocommerce_currency() !== 'EGP' || !isset($countries->get_shipping_countries()['EG'], $countries->get_states('EG')['EGALX'])) {
        return 'currency';
    }
    $other_locations = WC_Shipping_Zones::get_zone(0);
    if (WC_Shipping_Zones::get_zones() || ($other_locations && $other_locations->get_shipping_methods())) {
        return 'shipping-exists';
    }
    $zones = [];
    $instances = [];
    try {
        foreach ([
            'alexandria' => ['Alexandria', 'EG:EGALX', 'state', '75'],
            'egypt' => ['Egypt', 'EG', 'country', '70'],
        ] as $key => [$name, $region, $type, $cost]) {
            $zone = new WC_Shipping_Zone();
            $zone->set_zone_name($name);
            $zone->set_zone_order(count($zones));
            $zone->add_location($region, $type);
            $zone->save();
            $zones[$key] = $zone;
            $instance = $zone->add_shipping_method('flat_rate');
            if (!$instance) {
                throw new RuntimeException('Could not add flat-rate delivery to ' . $name);
            }
            $instances[] = $instance;
            update_option('woocommerce_flat_rate_' . $instance . '_settings', [
                'title' => 'Standard delivery',
                'tax_status' => 'none',
                'cost' => $cost,
            ]);
        }
    } catch (Exception $exception) {
        foreach ($zones as $zone) {
            $zone->delete();
        }
        foreach ($instances as $instance) {
            delete_option('woocommerce_flat_rate_' . $instance . '_settings');
        }
        throw $exception;
    }
    update_option('kiyo_store_shipping_zones', array_map(static fn($zone) => $zone->get_id(), $zones), false);
    add_option('woocommerce_cod_settings', ['enabled' => 'yes'], '', false);
    return 'fulfillment';
}
