<?php
defined('ABSPATH') || exit;

function kiyo_default_kit_contents(): array {
    return [
        'kit' => ['foam', 'brush', 'towel'],
        'kit-fresh' => ['foam', 'brush', 'towel', 'fresh'],
        'kit-complete' => ['foam', 'brush', 'towel', 'protection', 'fresh'],
    ];
}

function kiyo_is_kit(WC_Product $product): bool {
    $saved = $product->get_meta('_kiyo_is_kit');
    return $saved === '' ? isset(kiyo_default_kit_contents()[kiyo_catalog_key($product)]) : $saved === 'yes';
}

function kiyo_kit_components(WC_Product $product): array {
    if (!kiyo_is_kit($product)) return [];
    $saved = $product->get_meta('_kiyo_kit_components');
    if (is_array($saved)) return array_map('absint', $saved);
    $ids = [];
    foreach (kiyo_default_kit_contents()[kiyo_catalog_key($product)] ?? [] as $key) {
        $product_id = wc_get_product_id_by_sku(kiyo_catalog_entries()[$key][0]);
        if (!$product_id) {
            $post = get_page_by_path(kiyo_store_product_copy($key)['slug'], OBJECT, 'product');
            $product_id = $post ? $post->ID : 0;
        }
        if ($product_id) $ids[] = (int) $product_id;
    }
    return $ids;
}

function kiyo_kit_ids(): array {
    $ids = [];
    foreach (array_keys(kiyo_default_kit_contents()) as $key) {
        $kit = kiyo_catalog_product($key);
        if ($kit && kiyo_is_kit($kit)) $ids[] = $kit->get_id();
    }
    return array_values(array_unique(array_merge($ids, get_posts([
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'suppress_filters' => false,
        'meta_key' => '_kiyo_is_kit',
        'meta_value' => 'yes',
    ]))));
}

function kiyo_catalog_subtitle(WC_Product $product): string {
    $field = kiyo_text('_kiyo_subtitle_en', '_kiyo_subtitle_ar');
    if ($product->meta_exists($field)) return (string) $product->get_meta($field);
    $defaults = [
        'kit' => ['Foam + brush + towel', 'فوم + فرشة + فوطة'],
        'kit-fresh' => ['Core Kit + spray', 'كيت كور + سبراي'],
        'kit-complete' => ['Core Kit + Shield + spray', 'كيت كور + شيلد + سبراي'],
        'foam' => ['150 ml', '150 مل'],
        'brush' => ['', ''],
        'towel' => ['Microfiber', 'ميكروفايبر'],
        'protection' => ['30 ml', '30 مل'],
        'fresh' => ['100 ml', '100 مل'],
    ];
    $key = kiyo_catalog_key($product);
    return isset($defaults[$key]) ? kiyo_text(...$defaults[$key]) : wp_strip_all_tags($product->get_short_description());
}

add_action('woocommerce_product_options_general_product_data', function () {
    global $product_object;
    if (!$product_object instanceof WC_Product) return;
    echo '<div class="options_group">';
    foreach (['ar' => 'Arabic catalog subtitle', 'en' => 'English catalog subtitle'] as $lang => $label) {
        woocommerce_wp_text_input([
            'id' => '_kiyo_subtitle_' . $lang,
            'label' => $label,
            'value' => $product_object->get_meta('_kiyo_subtitle_' . $lang),
            'placeholder' => kiyo_catalog_subtitle($product_object),
            'description' => 'Leave blank to use the catalog default.',
            'desc_tip' => true,
        ]);
    }
    echo '</div><div class="options_group show_if_simple">';
    woocommerce_wp_checkbox([
        'id' => '_kiyo_is_kit',
        'label' => 'Sell as a kit',
        'value' => kiyo_is_kit($product_object) ? 'yes' : 'no',
        'description' => 'Use the regular WooCommerce price for the whole kit.',
    ]);
    ?>
    <p class="form-field">
        <label for="_kiyo_kit_components">Kit components</label>
        <select id="_kiyo_kit_components" name="_kiyo_kit_components[]" class="wc-product-search"
                multiple="multiple" style="width:50%" data-action="woocommerce_json_search_products"
                data-exclude="<?php echo esc_attr($product_object->get_id()); ?>" data-placeholder="Search products">
            <?php foreach (kiyo_kit_components($product_object) as $id) :
                $item = wc_get_product($id);
                if ($item && $item->get_status() !== 'trash') : ?>
                    <option value="<?php echo esc_attr($id); ?>" selected><?php echo esc_html($item->get_formatted_name()); ?></option>
                <?php endif;
            endforeach; ?>
        </select>
        <?php echo wc_help_tip('Select the individual products included in one kit. WooCommerce sells the kit as one item with its own stock and price.'); ?>
    </p>
    </div>
    <?php
});

add_action('woocommerce_admin_process_product_object', function (WC_Product $product) {
    // The catalog fields are present in the full classic product editor.
    if (!isset($_POST['_kiyo_subtitle_ar'], $_POST['_kiyo_subtitle_en'])) return;
    foreach (['_kiyo_subtitle_ar', '_kiyo_subtitle_en'] as $field) {
        $value = sanitize_text_field(wp_unslash($_POST[$field]));
        if ($value === '') $product->delete_meta_data($field);
        else $product->update_meta_data($field, $value);
    }

    $is_kit = $product->is_type('simple') && isset($_POST['_kiyo_is_kit']);
    $components = [];
    if ($is_kit && isset($_POST['_kiyo_kit_components']) && is_array($_POST['_kiyo_kit_components'])) {
        foreach (array_unique(array_map('absint', wp_unslash($_POST['_kiyo_kit_components']))) as $id) {
            $item = wc_get_product($id);
            if ($item && $id !== $product->get_id() && $item->get_status() !== 'trash' && !kiyo_is_kit($item)) {
                $components[] = $id;
            }
        }
    }
    $product->update_meta_data('_kiyo_is_kit', $is_kit ? 'yes' : 'no');
    $product->update_meta_data('_kiyo_kit_components', $components);
});

function kiyo_upgrade_kit_catalog(): void {
    if (!class_exists('WooCommerce') || !current_user_can('manage_woocommerce') || get_option('kiyo_catalog_kit_upgrade')) return;
    if (!add_option('kiyo_catalog_kit_upgrade_lock', 1, '', false)) return;

    try {
        kiyo_store_create_drafts(true);
        foreach (array_keys(kiyo_default_kit_contents()) as $key) {
            $entry = kiyo_catalog_entries()[$key];
            $id = wc_get_product_id_by_sku($entry[0]);
            if (!$id) {
                $post = get_page_by_path(kiyo_store_product_copy($key)['slug'], OBJECT, 'product');
                $id = $post ? $post->ID : 0;
            }
            if (!$id) continue;
            $kit = wc_get_product($id);
            if (!$kit || $kit->meta_exists('_kiyo_is_kit')) continue;
            $kit->update_meta_data('_kiyo_kit_components', kiyo_kit_components($kit));
            $kit->update_meta_data('_kiyo_is_kit', 'yes');
            if ($key === 'kit' && $kit->get_regular_price() === '' && get_woocommerce_currency() === 'EGP') {
                $kit->set_regular_price('275');
            }
            $kit->save();
        }
        update_option('kiyo_catalog_kit_upgrade', 1, false);
    } catch (Exception $exception) {
        wc_get_logger()->error($exception->getMessage(), ['source' => 'kiyo-catalog-kits']);
    } finally {
        delete_option('kiyo_catalog_kit_upgrade_lock');
    }
}
add_action('admin_init', 'kiyo_upgrade_kit_catalog', 20);

add_action('woocommerce_single_product_summary', function () {
    global $product;
    if (!$product instanceof WC_Product) return;
    $items = [];
    foreach (kiyo_kit_components($product) as $id) {
        $item = wc_get_product($id);
        if ($item && $item->get_status() === 'publish') $items[] = esc_html($item->get_name());
    }
    if (!$items) return;
    echo '<div><strong>' . esc_html(kiyo_text('Kit contents', 'محتويات الكيت')) . '</strong><ul><li>';
    echo implode('</li><li>', $items);
    echo '</li></ul></div>';
}, 25);

add_action('wp', function () {
    if (!function_exists('is_shop') || !is_shop()) return;
    remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10);
    add_action('woocommerce_before_shop_loop_item_title', function () {
        global $product;
        if (!$product instanceof WC_Product) return;
        echo '<div class="kiyo-shop-image">';
        if ($product->get_image_id() || ($product->get_parent_id() && get_post_thumbnail_id($product->get_parent_id()))) {
            woocommerce_template_loop_product_thumbnail();
        } else {
            $photo = ['foam' => 'catalog-foam.png', 'protection' => 'catalog-shield.png'][kiyo_catalog_key($product)] ?? '';
            if ($photo) {
                printf('<img src="%s" alt="%s" loading="lazy">', esc_url(get_theme_file_uri('assets/' . $photo)), esc_attr($product->get_name()));
            } else {
                echo '<span>' . esc_html(kiyo_text('[Photo]', '[صورة]')) . '</span>';
            }
        }
        echo '</div>';
    });
});
