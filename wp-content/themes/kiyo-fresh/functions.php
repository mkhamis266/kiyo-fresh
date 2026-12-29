<?php
defined('ABSPATH') || exit;
require_once get_theme_file_path('inc/kiyo-localization.php');
require_once get_theme_file_path('inc/kiyo-shared.php');
require_once get_theme_file_path('inc/kiyo-guide.php');
require_once get_theme_file_path('inc/kiyo-content.php');
require_once get_theme_file_path('inc/kiyo-store.php');
require_once get_theme_file_path('inc/kiyo-contact.php');
require_once get_theme_file_path('inc/kiyo-newsletter.php');
require_once get_theme_file_path('inc/kiyo-seo.php');
require_once get_theme_file_path('home-settings.php');
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    remove_action('wp_head', 'wp_site_icon', 99);
    register_nav_menus(['main' => 'Main menu', 'footer' => 'Policies']);
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('kiyo-fresh', get_stylesheet_uri(), [], filemtime(get_theme_file_path('style.css')));
    wp_enqueue_script('kiyo-fresh', get_theme_file_uri('store.js'), [], filemtime(get_theme_file_path('store.js')), true);
    if (class_exists('WooCommerce')) wp_enqueue_script('wc-cart-fragments');
});
add_action('wp_head', function () {
    printf('<link rel="icon" type="image/svg+xml" sizes="any" href="%s">' . "\n", esc_url(get_theme_file_uri('assets/kiyo-favicon.svg')));
}, 99);
function kiyo_text($en, $ar) { return is_rtl() ? $ar : $en; }
function kiyo_out($en, $ar) { echo esc_html(kiyo_text($en, $ar)); }
function kiyo_shop() { return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/'); }
const KIYO_DEFAULT_SALE_TEXT = 'Opening Sale 40%';
const KIYO_DEFAULT_SALE_TEXT_AR = 'خصم الافتتاح 40%';
add_action('customize_register', function ($customizer) {
    $customizer->add_section('kiyo_content', ['title' => 'KIYO homepage']);
    $customizer->add_setting('kiyo_sale_bar_visible', [
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ]);
    $customizer->add_control('kiyo_sale_bar_visible', [
        'section' => 'kiyo_content',
        'label' => 'Show homepage sale bar',
        'type' => 'checkbox',
    ]);
    $customizer->add_setting('kiyo_sale_bar_text', [
        'default' => KIYO_DEFAULT_SALE_TEXT,
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $customizer->add_control('kiyo_sale_bar_text', [
        'section' => 'kiyo_content',
        'label' => 'Sale bar text (English)',
    ]);
    $customizer->add_setting('kiyo_sale_bar_text_ar', [
        'default' => KIYO_DEFAULT_SALE_TEXT_AR,
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $customizer->add_control('kiyo_sale_bar_text_ar', [
        'section' => 'kiyo_content',
        'label' => 'Sale bar text (Arabic)',
    ]);
    foreach (['announcement_en','announcement_ar','whatsapp','cleaned','customers','returning'] as $key) {
        $customizer->add_setting('kiyo_'.$key, ['sanitize_callback' => $key === 'whatsapp' ? 'esc_url_raw' : 'sanitize_text_field']);
        $customizer->add_control('kiyo_'.$key, ['section' => 'kiyo_content', 'label' => ucfirst(str_replace('_',' ',$key))]);
    }
    $customizer->add_section('kiyo_footer', ['title' => kiyo_text('KIYO Footer', 'فوتر KIYO')]);
    foreach (kiyo_footer_help_labels() as $key => $labels) {
        $setting = 'kiyo_footer_' . $key;
        $customizer->add_setting($setting, ['sanitize_callback' => 'esc_url_raw']);
        $customizer->add_control($setting, [
            'section' => 'kiyo_footer',
            'label' => kiyo_text(...$labels),
            'description' => kiyo_text('Leave blank to use the published KIYO page.', 'سيب الرابط فاضي عشان يتعرض رابط صفحة KIYO المنشورة تلقائيًا.'),
            'type' => 'url',
        ]);
    }
    foreach (['instagram' => 'Instagram', 'tiktok' => 'TikTok', 'facebook' => 'Facebook'] as $key => $label) {
        $setting = 'kiyo_' . $key;
        $customizer->add_setting($setting, ['sanitize_callback' => 'esc_url_raw']);
        $customizer->add_control($setting, [
            'section' => 'kiyo_footer',
            'label' => $label,
            'type' => 'url',
        ]);
    }
    foreach (['hero','hero_mobile','hero_kit','hero_kit_mobile','before_1','after_1','before_2','after_2','before_3','after_3'] as $key) {
        $customizer->add_setting('kiyo_'.$key, ['sanitize_callback' => 'absint']);
        $customizer->add_control(new WP_Customize_Media_Control($customizer,'kiyo_'.$key,['section'=>'kiyo_content','label'=>$key,'mime_type'=>'image']));
    }
});
function kiyo_image($key, $fallback = '') {
    return wp_get_attachment_image_url(get_theme_mod('kiyo_'.$key),'large') ?: ($fallback ? get_theme_file_uri('assets/'.$fallback) : '');
}
