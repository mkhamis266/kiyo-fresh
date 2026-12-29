<?php
defined('ABSPATH') || exit;

function kiyo_product_text_fields(): array {
    return [
        'name' => ['Product name', 'اسم المنتج', false],
        'description' => ['Full description', 'الوصف الكامل', true],
        'short_description' => ['Short description', 'الوصف المختصر', true],
        'packaging' => ['Ingredients, care and warnings', 'المكونات والعناية والتحذيرات', true],
        'purchase_note' => ['Purchase note', 'ملاحظة الشراء', true],
        'image_alt' => ['Product image alternative text', 'النص البديل لصورة المنتج', false],
        'button_text' => ['External product button', 'زر المنتج الخارجي', false],
    ];
}

function kiyo_product_primary_language(WC_Product $product): string {
    $id = $product->get_parent_id() ?: $product->get_id();
    $language = function_exists('pll_get_post_language')
        ? pll_get_post_language($id)
        : apply_filters('wpml_element_language_code', null, ['element_id' => $id, 'element_type' => 'post_product']);
    if (in_array($language, ['en', 'ar'], true)) {
        return $language;
    }
    $saved = get_post_meta($id, '_kiyo_product_primary_language', true);
    return in_array($saved, ['en', 'ar'], true) ? $saved : kiyo_default_content_language();
}

function kiyo_product_raw_text(WC_Product $product, string $field): string {
    if ($field === 'packaging') {
        return (string) $product->get_meta('_kiyo_packaging_details', true, 'edit');
    }
    if ($field === 'image_alt') {
        return (string) $product->get_meta('_kiyo_product_image_alt', true, 'edit');
    }
    if ($field === 'button_text' && !$product->is_type('external')) {
        return '';
    }
    $getter = 'get_' . $field;
    return (string) $product->$getter('edit');
}

function kiyo_product_translation_key(string $field, string $language): string {
    return '_kiyo_product_' . $field . '_' . $language;
}

function kiyo_product_localized_value(WC_Product $product, string $field, ?string $value = null): string {
    $value = $value ?? kiyo_product_raw_text($product, $field);
    if (is_admin() && !wp_doing_ajax()) {
        return $value;
    }
    $language = kiyo_text('en', 'ar');
    if ($language !== kiyo_product_primary_language($product)) {
        $translation = (string) $product->get_meta(kiyo_product_translation_key($field, $language));
        if ($translation !== '') {
            return kiyo_catalog_refresh_text(kiyo_catalog_key($product), $field, $translation);
        }
    }
    $seed_fields = ['name' => 'name', 'short_description' => 'description', 'description' => 'description'];
    $value = kiyo_catalog_refresh_text(kiyo_catalog_key($product), $field, $value);
    return !$product->is_type('variation') && isset($seed_fields[$field])
        ? kiyo_store_localized_seed($value, $product, $seed_fields[$field])
        : $value;
}

function kiyo_product_translation_inputs(WC_Product $product, array $fields, string $prefix): void {
    $primary = kiyo_product_primary_language($product);
    foreach ($fields as $field => [$english, $arabic, $multiline]) {
        foreach (['en' => $english . ' (EN)', 'ar' => $arabic . ' (AR)'] as $language => $label) {
            $raw = kiyo_product_raw_text($product, $field);
            $value = $language === $primary
                ? $raw
                : (string) $product->get_meta(kiyo_product_translation_key($field, $language), true, 'edit');
            if ($language !== $primary && $value === '' && !kiyo_has_translation_plugin() && !$product->is_type('variation')) {
                $seed = kiyo_store_product_copy(kiyo_catalog_key($product));
                $seed_field = ['name' => 'name', 'short_description' => 'description', 'description' => 'description'][$field] ?? '';
                if (isset($seed[$seed_field]) && in_array($raw, $seed[$seed_field], true)) {
                    $value = $seed[$seed_field][$language === 'ar' ? 1 : 0];
                }
            }
            $id = $prefix . '[' . $field . '][' . $language . ']';
            $args = [
                'id' => $id,
                'label' => $label,
                'value' => $value,
                'class' => 'short' . ($language === $primary ? ' kiyo-primary-product-text' : ''),
                'style' => 'direction:' . ($language === 'ar' ? 'rtl' : 'ltr'),
            ];
            if ($multiline) {
                woocommerce_wp_textarea_input($args);
            } else {
                woocommerce_wp_text_input($args);
            }
        }
    }
}

function kiyo_save_product_translations(WC_Product $product, array $submitted, array $fields): void {
    $primary = kiyo_product_primary_language($product);
    if (!$product->is_type('variation')) {
        $product->update_meta_data('_kiyo_product_primary_language', $primary);
    }
    foreach ($fields as $field => [, , $multiline]) {
        if ($field === 'button_text' && !$product->is_type('external')) {
            continue;
        }
        foreach (['en', 'ar'] as $language) {
            $value = $submitted[$field][$language] ?? null;
            if (!is_string($value)) {
                continue;
            }
            $value = $multiline ? wp_kses_post($value) : sanitize_text_field($value);
            if ($language !== $primary) {
                $key = kiyo_product_translation_key($field, $language);
                if ($value === '') {
                    $product->delete_meta_data($key);
                } else {
                    $product->update_meta_data($key, $value);
                }
                continue;
            }
            // The editor omits untouched primary-language fields.
            if ($field === 'name' && $value === '') {
                continue;
            }
            if ($field === 'packaging') {
                $product->update_meta_data('_kiyo_packaging_details', $value);
            } elseif ($field === 'image_alt') {
                $product->update_meta_data('_kiyo_product_image_alt', $value);
            } else {
                $setter = 'set_' . $field;
                $product->$setter($value);
            }
        }
    }
}

add_filter('woocommerce_product_data_tabs', function (array $tabs): array {
    $tabs['kiyo_translations'] = [
        'label' => 'العربية / English',
        'target' => 'kiyo_product_translations',
        'priority' => 15,
    ];
    return $tabs;
});

add_action('woocommerce_product_data_panels', function () {
    global $product_object;
    if (!$product_object instanceof WC_Product) {
        return;
    }
    ?>
    <div id="kiyo_product_translations" class="panel woocommerce_options_panel hidden">
        <?php wp_nonce_field('kiyo_product_translations', 'kiyo_product_translations_nonce'); ?>
        <p><?php echo esc_html('Edit product text in Arabic and English. Pricing, SKU, stock and shipping settings are shared.'); ?></p>
        <div class="options_group">
            <?php
            $fields = kiyo_product_text_fields();
            $button = ['button_text' => $fields['button_text']];
            unset($fields['button_text']);
            kiyo_product_translation_inputs($product_object, $fields, 'kiyo_product_text');
            ?>
        </div>
        <div class="options_group show_if_external">
            <?php kiyo_product_translation_inputs($product_object, $button, 'kiyo_product_text'); ?>
        </div>
        <?php kiyo_product_attribute_inputs($product_object); ?>
    </div>
    <?php
});

add_action('admin_enqueue_scripts', function () {
    $screen = get_current_screen();
    if ($screen && $screen->post_type === 'product' && $screen->base === 'post') {
        $file = 'assets/kiyo-product-editor.js';
        wp_enqueue_script('kiyo-product-editor', get_theme_file_uri($file), [], filemtime(get_theme_file_path($file)), true);
    }
});

add_action('woocommerce_admin_process_product_object', function (WC_Product $product) {
    $nonce = $_POST['kiyo_product_translations_nonce'] ?? '';
    if (!is_string($nonce) || !wp_verify_nonce(wp_unslash($nonce), 'kiyo_product_translations')
        || !current_user_can('edit_post', $product->get_id())) {
        return;
    }
    if (is_array($_POST['kiyo_product_text'] ?? null)) {
        kiyo_save_product_translations($product, wp_unslash($_POST['kiyo_product_text']), kiyo_product_text_fields());
    }
    if (is_array($_POST['kiyo_attribute_text'] ?? null)) {
        $translations = [];
        foreach (wp_unslash($_POST['kiyo_attribute_text']) as $id => $pair) {
            if (!preg_match('/^[a-f0-9]{32}$/D', (string) $id) || !is_array($pair)) {
                continue;
            }
            foreach (['en', 'ar'] as $language) {
                if (is_string($pair[$language] ?? null) && trim($pair[$language]) !== '') {
                    $translations[$id][$language] = sanitize_text_field($pair[$language]);
                }
            }
        }
        $product->update_meta_data('_kiyo_attribute_text', $translations);
    }
});

add_action('woocommerce_product_after_variable_attributes', function ($index, $data, $post) {
    $product = wc_get_product($post->ID);
    if ($product) {
        $fields = kiyo_product_text_fields();
        kiyo_product_translation_inputs($product, ['description' => $fields['description']], 'kiyo_variation_text[' . $index . ']');
    }
}, 10, 3);

add_action('woocommerce_admin_process_variation_object', function (WC_Product $variation, $index) {
    // WooCommerce checks the parent capability and the save-variations nonce.
    $submitted = $_POST['kiyo_variation_text'][$index] ?? null;
    if (is_array($submitted) && current_user_can('edit_post', $variation->get_parent_id())) {
        $fields = kiyo_product_text_fields();
        kiyo_save_product_translations($variation, wp_unslash($submitted), ['description' => $fields['description']]);
    }
}, 10, 2);

foreach ([
    'woocommerce_product_get_description' => 'description',
    'woocommerce_product_get_purchase_note' => 'purchase_note',
    'woocommerce_product_get_button_text' => 'button_text',
    'woocommerce_product_variation_get_description' => 'description',
] as $hook => $field) {
    add_filter($hook, static fn($value, $product) => kiyo_product_localized_value($product, $field, $value), 10, 2);
}

add_filter('the_content', function ($content) {
    if (!is_admin() && is_singular('product') && get_the_ID() === get_queried_object_id()) {
        $product = wc_get_product(get_the_ID());
        if ($product) {
            return kiyo_product_localized_value($product, 'description', $content);
        }
    }
    return $content;
}, 8);

add_filter('woocommerce_product_get_image', function ($image, WC_Product $product) {
    $alt = kiyo_product_localized_value($product, 'image_alt');
    if ($alt !== '' && class_exists('WP_HTML_Tag_Processor')) {
        $html = new WP_HTML_Tag_Processor($image);
        if ($html->next_tag('IMG')) {
            $html->set_attribute('alt', $alt);
            return $html->get_updated_html();
        }
    }
    return $image;
}, 10, 2);

add_filter('woocommerce_gallery_image_html_attachment_image_params', function ($attributes, $id, $size, $main) {
    global $product;
    if ($main && $product instanceof WC_Product) {
        $alt = kiyo_product_localized_value($product, 'image_alt');
        if ($alt !== '') {
            $attributes['alt'] = $alt;
        }
    }
    return $attributes;
}, 10, 4);

function kiyo_product_attribute_key(string $attribute, string $option = ''): string {
    return md5(sanitize_title($attribute) . ':' . $option);
}

function kiyo_product_attribute_inputs(WC_Product $product): void {
    $attributes = $product->get_attributes('edit');
    $saved = (array) $product->get_meta('_kiyo_attribute_text', true, 'edit');
    if (!$attributes) {
        echo '<p>After saving product attributes, return here to translate their labels and options.</p>';
        return;
    }
    echo '<div class="options_group"><p>Attribute and option labels / أسماء الخصائص والخيارات</p></div>';
    foreach ($attributes as $attribute) {
        $name = $attribute->get_name();
        $fields = [kiyo_product_attribute_key($name) => wc_attribute_label($name)];
        if ($attribute->is_taxonomy()) {
            foreach ($attribute->get_terms() ?? [] as $term) {
                $fields[kiyo_product_attribute_key($name, $term->slug)] = $term->name;
            }
        } else {
            foreach ($attribute->get_options() as $option) {
                $fields[kiyo_product_attribute_key($name, (string) $option)] = (string) $option;
            }
        }
        echo '<div class="options_group">';
        foreach ($fields as $id => $label) {
            foreach (['en' => 'EN', 'ar' => 'AR'] as $language => $suffix) {
                woocommerce_wp_text_input([
                    'id' => "kiyo_attribute_text[$id][$language]",
                    'label' => $label . ' (' . $suffix . ')',
                    'value' => $saved[$id][$language] ?? '',
                    'placeholder' => $label,
                    'style' => $language === 'ar' ? 'direction:rtl' : 'direction:ltr',
                ]);
            }
        }
        echo '</div>';
    }
}

function kiyo_product_attribute_text($product, string $attribute, string $option, string $fallback): string {
    if (!$product instanceof WC_Product || (is_admin() && !wp_doing_ajax())) {
        return $fallback;
    }
    if ($product->is_type('variation')) {
        $product = wc_get_product($product->get_parent_id());
        if (!$product) {
            return $fallback;
        }
    }
    $translations = (array) $product->get_meta('_kiyo_attribute_text');
    $id = kiyo_product_attribute_key($attribute, $option);
    return $translations[$id][kiyo_text('en', 'ar')] ?? $fallback;
}

add_filter('woocommerce_attribute_label', function ($label, $name, $product) {
    $product = $product ?: ($GLOBALS['product'] ?? null);
    return kiyo_product_attribute_text($product, $name, '', $label);
}, 10, 3);

add_filter('woocommerce_variation_option_name', function ($label, $term = null, $attribute = '', $product = null) {
    return kiyo_product_attribute_text($product, $attribute, $term instanceof WP_Term ? $term->slug : $label, $label);
}, 10, 4);

add_filter('woocommerce_attribute', function ($html, $attribute, $values) {
    global $product;
    if (!$product instanceof WC_Product) {
        return $html;
    }
    $name = $attribute->get_name();
    $options = [];
    if ($attribute->is_taxonomy()) {
        foreach ($attribute->get_terms() ?? [] as $term) {
            $label = kiyo_product_attribute_text($product, $name, $term->slug, $term->name);
            $url = is_taxonomy_viewable($name) ? get_term_link($term) : '';
            $options[] = $url && !is_wp_error($url)
                ? '<a href="' . esc_url($url) . '" rel="tag">' . esc_html($label) . '</a>'
                : esc_html($label);
        }
    } else {
        foreach ($attribute->get_options() as $option) {
            $options[] = esc_html(kiyo_product_attribute_text($product, $name, (string) $option, (string) $option));
        }
    }
    return $options ? wpautop(wptexturize(implode(', ', $options))) : $html;
}, 10, 3);
