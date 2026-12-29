<?php
defined('ABSPATH') || exit;

function kiyo_seo_plugin_active(): bool {
    return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION');
}

function kiyo_seo_private_request(): bool {
    return (function_exists('is_cart') && is_cart()) || (function_exists('is_checkout') && is_checkout())
        || (function_exists('is_order_received_page') && is_order_received_page());
}

add_filter('wp_robots', function ($robots) {
    if (kiyo_seo_private_request()) {
        unset($robots['index']);
        $robots['noindex'] = true;
    }
    return $robots;
});

function kiyo_seo_page_key(): string {
    if (is_front_page()) {
        return 'home';
    }
    if (function_exists('is_shop') && is_shop()) return 'shop';
    if (function_exists('is_product') && is_product()) {
        $product = wc_get_product(get_queried_object_id());
        return $product ? kiyo_catalog_key($product) : '';
    }
    if (is_page_template('page-how-to-use.php') || is_page(['steps', 'how-to-use'])) {
        return 'steps';
    }
    if (is_page_template('page-kiyo-about.php') || is_page('about')) {
        return 'about';
    }
    if (is_page_template('page-kiyo-contact.php') || is_page('contact')) {
        return 'contact';
    }
    if (is_page()) {
        foreach (kiyo_content_policy_urls() as $key => $policy) {
            if ($policy['url'] === get_permalink()) {
                return $key;
            }
        }
    }
    return '';
}

function kiyo_seo_metadata(): array {
    $pages = [
        'home' => ['Shoe Cleaner and Cleaning Kits in Egypt', 'منظف كوتشي وكيت تنظيف الكوتشي في مصر',
            'Shoe cleaning foam, brush, cloth and protection liquid. Shake, spray, agitate, wipe and dry. Cash on delivery.',
            'فوم تنظيف وفرشة وفوطة وسائل حماية للكوتشي. رجّ، رشّ، حرّك، امسح، نشّف. دفع عند الاستلام.'],
        'steps' => ['How to Clean Shoes, Step by Step', 'طريقة تنظيف الكوتشي خطوة بخطوة حسب الخامة',
            'Find the five steps for cleaning fabric, mesh, faux leather and white shoe soles.',
            'إزاي تنظّف كوتشي القماش والشبك والجلد الصناعي والنعل الأبيض بخمس خطوات: رجّ، رشّ، حرّك، امسح، نشّف.'],
        'about' => ['An Egyptian Shoe Care Brand', 'KIYO ماركة مصرية لتنظيف الكوتشي',
            'KIYO is an Egyptian brand that cares for shoe details. Learn our story and see what comes in the KIYO box.',
            'KIYO ماركة مصرية بتهتم بتفاصيل الكوتشي. اعرف حكايتنا وإيه اللي جوه علبة KIYO.'],
        'contact' => ['Contact Us', 'تواصل معانا',
            'Get in touch with KIYO about shoe care, our products or your order.',
            'تواصل مع KIYO لو عندك سؤال عن العناية بالكوتشي أو المنتجات أو طلبك.'],
        'foam' => ['Shoe Cleaning Foam 150 ml', 'فوم تنظيف الكوتشي 150 مل',
            'Ready-to-use 150 ml KIYO shoe cleaning foam. Spray, agitate and wipe. Cash on delivery.',
            'فوم تنظيف جاهز للاستخدام للكوتشي من KIYO، 150 مل. رشّ، حرّك، امسح من غير تحضير. دفع عند الاستلام.'],
        'brush' => ['Shoe Cleaning Brush', 'فرشة تنظيف الكوتشي',
            'Gently work KIYO foam into tight spots with the shoe cleaning brush. Cash on delivery.',
            'فرشة تنظيف للكوتشي بتحرّك بيها الفوم برفق، حتى في الأماكن الضيقة. بتشتغل مع فوم KIYO. دفع عند الاستلام.'],
        'towel' => ['Microfiber Shoe Towel', 'فوطة ميكروفايبر للكوتشي',
            'A microfiber towel for the final wipe. Available separately and in the Core Kit.',
            'فوطة ميكروفايبر للمسح في الآخر، بعد الفوم والتحريك. جزء من كيت كور وبتتباع لوحدها كمان.'],
        'protection' => ['Shoe Protection Liquid 30 ml', 'سائل حماية الكوتشي 30 مل',
            'Learn about KIYO’s 30 ml shoe protection liquid. Cash on delivery.',
            'اتعرف على سائل حماية الكوتشي من KIYO، 30 مل. دفع عند الاستلام.'],
        'kit' => ['Core Kit | Shoe Cleaning Kit', 'كيت كور لتنظيف الكوتشي',
            'The KIYO Core Kit includes 150 ml cleaning foam, a brush and a microfiber towel. Cash on delivery.',
            'كيت كور من KIYO: فوم تنظيف 150 مل وفرشة وفوطة ميكروفايبر في علبة واحدة. دفع عند الاستلام.'],
        'kit-fresh' => ['Core Fresh Kit | Shoe Cleaning and Freshness', 'كيت كور فريش: تنظيف وسبراي للكوتشي',
            'Core Fresh Kit includes foam, brush, towel and 100 ml KIYO Fresh spray. Cash on delivery.',
            'كيت كور فريش: فوم وفرشة وفوطة، ومعاهم سبراي كيو فريش 100 مل في علبة واحدة. دفع عند الاستلام.'],
        'kit-complete' => ['Core Complete Kit | Shoe Care', 'كيت كور كامل: تنظيف وحماية للكوتشي',
            'Core Complete includes foam, brush, towel, 30 ml KIYO Shield and 100 ml KIYO Fresh spray. Cash on delivery.',
            'كيت كور كامل: فوم وفرشة وفوطة، ومعاهم سائل كيو شيلد 30 مل وسبراي كيو فريش 100 مل. دفع عند الاستلام.'],
        'fresh' => ['KIYO Fresh Shoe Spray 100 ml', 'سبراي كيو فريش للكوتشي 100 مل',
            '100 ml KIYO Fresh spray for the inside of shoes. Cash on delivery.',
            'سبراي كيو فريش 100 مل للاستخدام داخل الكوتشي. دفع عند الاستلام.'],
        'shop' => ['All KIYO Shoe Care Products', 'كل منتجات KIYO لتنظيف وحماية الكوتشي',
            'Browse KIYO foam, brush, towel, protection liquid, spray and shoe care kits. Cash on delivery.',
            'كل منتجات وكيتات KIYO في مكان واحد: فوم وفرشة وفوطة وسائل حماية وسبراي. دفع عند الاستلام.'],
        'shipping-policy' => ['Shipping and Delivery Policy', 'سياسة الشحن والتوصيل',
            'Delivery times, shipping fees and cash on delivery at KIYO.',
            'مواعيد التوصيل ومصاريف الشحن في KIYO، والدفع عند الاستلام.'],
        'returns-exchange-policy' => ['Returns and Exchanges Policy', 'سياسة الاسترجاع والاستبدال',
            'How to request a KIYO return or exchange or report a damaged product.',
            'شروط الاسترجاع والاستبدال في KIYO، وإزاي تبلّغ عن منتج تالف.'],
        'privacy-policy' => ['Privacy Policy', 'سياسة الخصوصية',
            'How KIYO collects, uses and protects your data.', 'إزاي KIYO بتجمع بياناتك وبتستخدمها وبتحميها.'],
        'terms' => ['Terms and Conditions', 'الشروط والأحكام',
            'Terms for using KIYO and placing orders, including payment, shipping and returns.',
            'شروط استخدام موقع KIYO والطلب والدفع والشحن والاسترجاع.'],
    ];
    return $pages[kiyo_seo_page_key()] ?? [];
}

add_filter('pre_get_document_title', function ($title) {
    $metadata = kiyo_seo_metadata();
    if (!$metadata || kiyo_seo_plugin_active() || is_preview() || post_password_required()) {
        return $title;
    }
    return kiyo_text($metadata[0], $metadata[1]) . ' | KIYO';
});

function kiyo_seo_print_schema(array $schema): void {
    $schema['@context'] = 'https://schema.org';
    printf("<script type=\"application/ld+json\">%s</script>\n", wp_json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP));
}

function kiyo_seo_faq(array $entries): void {
    if (kiyo_seo_plugin_active()) {
        return;
    }
    $questions = [];
    foreach ($entries as $entry) {
        if (!empty($entry['question']) && !empty($entry['answer'])) {
            $questions[] = [
                '@type' => 'Question', 'name' => $entry['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $entry['answer']],
            ];
        }
    }
    if ($questions) {
        kiyo_seo_print_schema(['@type' => 'FAQPage', 'mainEntity' => $questions]);
    }
}

add_action('customize_register', function ($customizer) {
    $customizer->add_section('kiyo_seo', ['title' => 'KIYO search and social']);
    $customizer->add_setting('kiyo_social_image', ['sanitize_callback' => 'absint']);
    $customizer->add_control(new WP_Customize_Media_Control($customizer, 'kiyo_social_image', [
        'section' => 'kiyo_seo',
        'label' => 'Default social sharing image (1200 × 630 px)',
        'mime_type' => 'image',
    ]));
});

add_action('wp_head', function () {
    $metadata = kiyo_seo_metadata();
    if (!$metadata || kiyo_seo_plugin_active() || kiyo_seo_private_request() || is_preview() || post_password_required()) {
        return;
    }
    $key = kiyo_seo_page_key();
    $description = kiyo_text($metadata[2], $metadata[3]);
    $title = wp_get_document_title();
    $url = $key === 'shop' ? kiyo_shop() : (wp_get_canonical_url() ?: home_url('/'));
    if (!kiyo_has_translation_plugin()) {
        $url = kiyo_locale_url($url, kiyo_fallback_locale());
    }
    $is_product = function_exists('is_product') && is_product();
    $locale = str_replace('-', '_', get_locale());
    $image_id = absint(get_theme_mod('kiyo_social_image', 0));
    $image = $image_id ? wp_get_attachment_image_src($image_id, 'full') : false;
    if ($is_product && has_post_thumbnail()) {
        $image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full') ?: $image;
    }

    printf("<meta name=\"description\" content=\"%s\">\n", esc_attr($description));
    $open_graph = [
        'type' => $is_product ? 'product' : 'website', 'title' => $title, 'description' => $description,
        'url' => $url, 'site_name' => 'KIYO', 'locale' => $locale,
    ];
    $twitter = ['card' => $image ? 'summary_large_image' : 'summary', 'title' => $title, 'description' => $description];
    if ($key === 'shop' || (is_front_page() && !is_singular())) {
        printf("<link rel=\"canonical\" href=\"%s\">\n", esc_url($url));
    }
    if ($image) {
        $open_graph += ['image' => $image[0], 'image:width' => $image[1], 'image:height' => $image[2]];
        $twitter['image'] = $image[0];
    }
    foreach ($open_graph as $property => $value) {
        printf("<meta property=\"og:%s\" content=\"%s\">\n", esc_attr($property), esc_attr($value));
    }
    foreach ($twitter as $name => $value) {
        printf("<meta name=\"twitter:%s\" content=\"%s\">\n", esc_attr($name), esc_attr($value));
    }

    if (is_front_page()) {
        $home = home_url('/');
        $organization = ['@type' => 'Organization', '@id' => $home . '#organization', 'name' => 'KIYO', 'url' => $home];
        $social = array_values(array_intersect_key(kiyo_social_links(), array_flip(['Instagram', 'TikTok', 'Facebook'])));
        if ($social) {
            $organization['sameAs'] = $social;
        }
        kiyo_seo_print_schema(['@graph' => [
            $organization,
            ['@type' => 'WebSite', '@id' => $home . '#website', 'name' => 'KIYO', 'url' => $home,
                'publisher' => ['@id' => $organization['@id']]],
        ]]);
    } elseif ($is_product || isset(kiyo_content_policy_urls()[$key])) {
        $crumbs = [[kiyo_text('Home', 'الرئيسية'), home_url('/')]];
        if ($is_product) {
            $crumbs[] = [kiyo_text('Products', 'المنتجات'), kiyo_shop()];
        }
        $crumbs[] = [get_the_title(), $url];
        $items = [];
        foreach ($crumbs as $index => [$label, $link]) {
            $items[] = ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $label, 'item' => $link];
        }
        kiyo_seo_print_schema(['@type' => 'BreadcrumbList', 'itemListElement' => $items]);
    }

    if ($key === 'steps') {
        $settings = get_option('kiyo_guide', []);
        kiyo_seo_faq($settings[kiyo_text('en', 'ar')]['faq'] ?? []);
    }
}, 20);

add_action('wp_head', function () {
    if (kiyo_has_translation_plugin() || kiyo_seo_private_request() || is_preview() || !kiyo_seo_page_key()) return;
    $alternate = kiyo_fallback_language_link();
    if (!$alternate) return;
    $current = kiyo_fallback_locale();
    $self = kiyo_locale_url($alternate['url'], $current);
    foreach ([$current => $self, $alternate['code'] => $alternate['url']] as $language => $url) {
        printf("<link rel=\"alternate\" hreflang=\"%s\" href=\"%s\">\n", esc_attr($language), esc_url($url));
    }
}, 21);

// WooCommerce owns the Product node and populates genuine stock and pricing.
add_filter('woocommerce_structured_data_product', function ($markup, $product) {
    if (!kiyo_catalog_key($product) || kiyo_seo_plugin_active()) {
        return $markup;
    }
    $markup['brand'] = ['@type' => 'Brand', 'name' => 'KIYO'];
    if (!$product->get_sku()) {
        unset($markup['sku']);
    }
    if ($product->get_price() === '' || !$product->is_purchasable()) {
        unset($markup['offers']);
    }
    return $markup;
}, 10, 2);
