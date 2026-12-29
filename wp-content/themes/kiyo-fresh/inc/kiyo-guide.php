<?php

require_once __DIR__ . '/kiyo-guide-drafts.php';

function kiyo_guide_materials() {
    return [
        'fabric' => ['Canvas', 'قماش', 'Tightly woven fabric', 'قماش منسوج بخيوط متقاربة'],
        'cotton' => ['Cotton', 'قطن', 'Soft natural fabric', 'قماش طبيعي ناعم'],
        'mesh' => ['Mesh', 'شبك', 'Fabric with visible openings', 'قماش فيه فتحات واضحة'],
        'nylon' => ['Nylon', 'نايلون', 'Smooth synthetic fabric', 'قماش صناعي أملس'],
        'flyknit' => ['Flyknit', 'فلاي نيت', 'Stretchy knit upper', 'نسيج محبوك ومرن'],
        'leather' => ['Leather', 'جلد', 'Smooth finished leather', 'جلد أملس'],
        'synthetic' => ['Faux Leather', 'جلد صناعي', 'Synthetic leather-look upper', 'خامة صناعية شبه الجلد'],
        'eva' => ['EVA Foam', 'إيفا فوم', 'Lightweight cushioning foam', 'فوم خفيف للتبطين'],
        'rubber' => ['Rubber', 'مطاط', 'Flexible outsole or trim', 'خامة مرنة في أسفل النعل أو الحواف'],
        'cork' => ['Cork', 'فلين', 'Grainy natural footbed or trim', 'خامة طبيعية بحبيبات'],
        'sole' => ['White Sole', 'نعل أبيض', 'White sole or sole edge', 'النعل الأبيض أو حافته'],
    ];
}

function kiyo_guide_content($settings, $language) {
    $saved = $settings[$language] ?? [];
    $content = kiyo_guide_drafts($language);
    foreach (array_keys(kiyo_guide_materials()) as $key) {
        $content[$key] = array_replace($content[$key], array_filter($saved[$key] ?? []));
    }
    $content['laces'] = array_replace($content['laces'], array_filter($saved['laces'] ?? []));
    foreach ($saved['faq'] ?? [] as $index => $entry) {
        $content['faq'][$index] = array_replace($content['faq'][$index] ?? [], array_filter($entry));
    }
    $content['safety'] = ($saved['safety'] ?? '') ?: $content['safety'];
    return $content;
}

function kiyo_guide_extras_approved($saved) {
    // Earlier versions published saved extras without a separate approval field.
    if (isset($saved['extras_approved'])) {
        return !empty($saved['extras_approved']);
    }
    return (bool) array_filter($saved['laces'] ?? []) || !empty($saved['safety']) || (bool) array_filter(
        $saved['faq'] ?? [],
        static function ($item) { return !empty($item['question']) && !empty($item['answer']); }
    );
}

function kiyo_guide_fields() {
    return [
        'title' => ['Heading', 'العنوان'], 'tools' => ['Tools (one per line)', 'الأدوات (كل أداة في سطر)'],
        'step_1' => ['Step 1', 'الخطوة الأولى'], 'step_2' => ['Step 2', 'الخطوة الثانية'],
        'step_3' => ['Step 3', 'الخطوة الثالثة'], 'step_4' => ['Step 4', 'الخطوة الرابعة'],
        'step_5' => ['Step 5', 'الخطوة الخامسة'], 'warning' => ['Caution', 'التحذير'], 'tip' => ['Tip', 'النصيحة'],
    ];
}

function kiyo_guide_ready($record, $preview_drafts = false) {
    foreach (array_keys(kiyo_guide_fields()) as $key) {
        if (empty($record[$key])) {
            return false;
        }
    }
    return $preview_drafts || !empty($record['approved']);
}

function kiyo_guide_sanitize($input) {
    $result = [
        'page_id' => absint($input['page_id'] ?? 0),
        'foam_id' => absint($input['foam_id'] ?? 0),
        'kit_id' => absint($input['kit_id'] ?? 0),
        'whatsapp' => preg_replace('/[^0-9]/', '', $input['whatsapp'] ?? ''),
    ];
    foreach (['ar', 'en'] as $language) {
        foreach (kiyo_guide_materials() as $material => $labels) {
            $record = $input[$language][$material] ?? [];
            $clean = [];
            foreach (array_keys(kiyo_guide_fields()) as $field) {
                $clean[$field] = sanitize_textarea_field($record[$field] ?? '');
            }
            $clean['video'] = esc_url_raw($record['video'] ?? '', ['https']);
            $clean['image'] = esc_url_raw($record['image'] ?? '', ['https']);
            $clean['approved'] = empty($record['approved']) ? 0 : 1;
            $result[$language][$material] = $clean;
        }
        for ($index = 1; $index <= 5; $index++) {
            $result[$language]['laces'][$index] = sanitize_textarea_field($input[$language]['laces'][$index] ?? '');
        }
        for ($index = 1; $index <= 4; $index++) {
            $result[$language]['faq'][$index] = [
                'question' => sanitize_text_field($input[$language]['faq'][$index]['question'] ?? ''),
                'answer' => sanitize_textarea_field($input[$language]['faq'][$index]['answer'] ?? ''),
            ];
        }
        $result[$language]['safety'] = sanitize_textarea_field($input[$language]['safety'] ?? '');
        $result[$language]['extras_approved'] = empty($input[$language]['extras_approved']) ? 0 : 1;
    }
    return $result;
}

add_action('admin_init', function () {
    register_setting('kiyo_guide', 'kiyo_guide', ['type' => 'array', 'sanitize_callback' => 'kiyo_guide_sanitize', 'default' => []]);
});

add_action('admin_menu', function () {
    add_options_page('KIYO How to Use', 'KIYO How to Use', 'manage_options', 'kiyo-guide', 'kiyo_guide_settings_page');
});

function kiyo_guide_settings_input($name, $label, $value, $type = 'text') {
    ?>
    <p><label><strong><?php echo esc_html($label); ?></strong><br>
        <?php if ($type === 'textarea') : ?>
            <textarea class="large-text" rows="2" name="<?php echo esc_attr($name); ?>"><?php echo esc_textarea($value); ?></textarea>
        <?php else : ?>
            <input class="regular-text" type="<?php echo esc_attr($type); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>">
        <?php endif; ?>
    </label></p>
    <?php
}

function kiyo_guide_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $settings = get_option('kiyo_guide', []);
    ?>
    <div class="wrap">
        <h1>KIYO How to Use</h1>
        <p>Assign the KIYO How to Use template to the English and Arabic WordPress pages. Starter copy is a draft. Compare it with the final design boards and verify the material instructions in product tests before approving them. Administrators can preview the drafts on the guide page.</p>
        <form action="options.php" method="post">
            <?php settings_fields('kiyo_guide'); ?>
            <p><label for="kiyo-guide-page">How to Use page</label><br>
            <?php wp_dropdown_pages(['name' => 'kiyo_guide[page_id]', 'id' => 'kiyo-guide-page', 'selected' => $settings['page_id'] ?? 0, 'show_option_none' => 'Select a page']); ?></p>
            <?php kiyo_guide_settings_input('kiyo_guide[foam_id]', 'Foam product ID', $settings['foam_id'] ?? '', 'number'); ?>
            <?php kiyo_guide_settings_input('kiyo_guide[kit_id]', 'Kit product ID', $settings['kit_id'] ?? '', 'number'); ?>
            <?php kiyo_guide_settings_input('kiyo_guide[whatsapp]', 'WhatsApp number including country code', $settings['whatsapp'] ?? ''); ?>
            <?php foreach (['ar' => 'العربي', 'en' => 'English'] as $language => $language_label) : ?>
                <section dir="<?php echo $language === 'ar' ? 'rtl' : 'ltr'; ?>">
                    <?php $content = kiyo_guide_content($settings, $language); ?>
                    <h2><?php echo esc_html($language_label); ?></h2>
                    <?php foreach (kiyo_guide_materials() as $material => $labels) :
                        $label_index = $language === 'ar' ? 1 : 0;
                        $record = $content[$material];
                        $name = "kiyo_guide[{$language}][{$material}]";
                        ?>
                        <details>
                            <summary><?php echo esc_html($labels[$label_index]); ?></summary>
                            <?php foreach (kiyo_guide_fields() as $field => $label) :
                                kiyo_guide_settings_input("{$name}[{$field}]", $label[$label_index], $record[$field] ?? '', 'textarea');
                            endforeach; ?>
                            <?php kiyo_guide_settings_input("{$name}[video]", 'Video URL (HTTPS)', $record['video'] ?? '', 'url'); ?>
                            <?php kiyo_guide_settings_input("{$name}[image]", 'Material photo URL (HTTPS)', $record['image'] ?? '', 'url'); ?>
                            <p><label><input type="checkbox" name="<?php echo esc_attr("{$name}[approved]"); ?>" value="1" <?php checked($record['approved'] ?? 0, 1); ?>> <?php echo esc_html($language === 'ar' ? 'معتمد للنشر' : 'Approved for publication'); ?></label></p>
                        </details>
                    <?php endforeach; ?>
                    <details>
                        <summary><?php echo esc_html($language === 'ar' ? 'الأربطة والأسئلة الشائعة' : 'Laces and FAQ'); ?></summary>
                        <?php for ($index = 1; $index <= 5; $index++) :
                            kiyo_guide_settings_input("kiyo_guide[{$language}][laces][{$index}]", "Lace step {$index}", $content['laces'][$index] ?? '', 'textarea');
                        endfor;
                        for ($index = 1; $index <= 4; $index++) :
                            kiyo_guide_settings_input("kiyo_guide[{$language}][faq][{$index}][question]", "Question {$index}", $content['faq'][$index]['question'] ?? '');
                            kiyo_guide_settings_input("kiyo_guide[{$language}][faq][{$index}][answer]", "Answer {$index}", $content['faq'][$index]['answer'] ?? '', 'textarea');
                        endfor;
                        kiyo_guide_settings_input("kiyo_guide[{$language}][safety]", 'Safety note', $content['safety'] ?? '', 'textarea'); ?>
                        <p><label><input type="checkbox" name="<?php echo esc_attr("kiyo_guide[{$language}][extras_approved]"); ?>" value="1" <?php checked(kiyo_guide_extras_approved($settings[$language] ?? [])); ?>> <?php echo esc_html($language === 'ar' ? 'اعتماد الأربطة والأسئلة للنشر' : 'Approve laces and FAQ for publication'); ?></label></p>
                    </details>
                </section>
            <?php endforeach; ?>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

function kiyo_guide_permalink($id, $type) {
    if (function_exists('pll_get_post')) {
        $id = pll_get_post($id);
    }
    $id = apply_filters('wpml_object_id', $id, $type, false);
    return $id && get_post_type($id) === $type && get_post_status($id) === 'publish' ? get_permalink($id) : '';
}

function kiyo_guide_url() {
    $settings = get_option('kiyo_guide', []);
    if (!empty($settings['page_id'])) {
        $url = kiyo_guide_permalink($settings['page_id'], 'page');
        if ($url) {
            return $url;
        }
    }
    $pages = get_posts([
        'post_type' => 'page',
        'post_status' => 'publish',
        'numberposts' => 1,
        'fields' => 'ids',
        'meta_key' => '_wp_page_template',
        'meta_value' => 'page-how-to-use.php',
        'suppress_filters' => false,
    ]);
    return $pages ? kiyo_guide_permalink($pages[0], 'page') : '';
}

add_action('wp_enqueue_scripts', function () {
    if (!is_page_template('page-how-to-use.php')) {
        return;
    }
    wp_enqueue_style('kiyo-guide', get_theme_file_uri('/assets/kiyo-guide.css'), [], filemtime(get_theme_file_path('/assets/kiyo-guide.css')));
    wp_enqueue_script('kiyo-guide', get_theme_file_uri('/assets/kiyo-guide.js'), [], filemtime(get_theme_file_path('/assets/kiyo-guide.js')), true);
});
