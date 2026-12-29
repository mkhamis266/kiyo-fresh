<?php
defined('ABSPATH') || exit;

function kiyo_contact_url(): string {
    return kiyo_page_url('contact');
}

function kiyo_is_contact_page($page): bool {
    if (!($page instanceof WP_Post) || $page->post_type !== 'page') {
        return false;
    }
    if ($page->post_name === 'contact' || get_page_template_slug($page->ID) === 'page-kiyo-contact.php') {
        return true;
    }
    $contact = get_page_by_path('contact');
    if (!$contact) {
        return false;
    }
    if (function_exists('pll_get_post_translations')) {
        $translations = pll_get_post_translations($contact->ID);
        return in_array((int) $page->ID, array_map('intval', $translations), true);
    }
    $language = apply_filters('wpml_element_language_code', null, [
        'element_id' => $page->ID,
        'element_type' => 'post_page',
    ]);
    return $language && (int) apply_filters('wpml_object_id', $contact->ID, 'page', false, $language) === (int) $page->ID;
}

add_filter('template_include', function ($template) {
    return is_page() && kiyo_is_contact_page(get_queried_object())
        ? get_theme_file_path('page-kiyo-contact.php')
        : $template;
});

function kiyo_contact_topics(): array {
    return [
        'product' => ['Product inquiry', 'استفسار عن منتج'],
        'order' => ['Order follow-up', 'متابعة طلب'],
        'return' => ['Return or exchange', 'استرجاع أو استبدال'],
        'issue' => ['Problem with a received product', 'مشكلة في منتج استلمته'],
        'other' => ['Something else', 'حاجة تانية'],
    ];
}

const KIYO_CONTACT_DEFAULT_RECIPIENT = 'mahmoudkhamis20083@gmail.com';

add_action('customize_register', function ($customizer) {
    $customizer->add_section('kiyo_contact', ['title' => 'KIYO contact']);
    $customizer->add_setting('kiyo_contact_email', [
        'default' => KIYO_CONTACT_DEFAULT_RECIPIENT,
        'sanitize_callback' => 'sanitize_email',
    ]);
    $customizer->add_control('kiyo_contact_email', [
        'section' => 'kiyo_contact',
        'label' => 'Contact form recipient email',
        'type' => 'email',
    ]);
    $customizer->add_setting('kiyo_contact_public_email', ['sanitize_callback' => 'sanitize_email']);
    $customizer->add_control('kiyo_contact_public_email', [
        'section' => 'kiyo_contact',
        'label' => 'Public contact email',
        'type' => 'email',
    ]);
    foreach (['hours' => 'Response hours', 'response_time' => 'Expected response time'] as $key => $label) {
        foreach (['en', 'ar'] as $lang) {
            $setting = 'kiyo_contact_' . $key . '_' . $lang;
            $customizer->add_setting($setting, ['sanitize_callback' => 'sanitize_text_field']);
            $customizer->add_control($setting, ['section' => 'kiyo_contact', 'label' => "$label ($lang)"]);
        }
    }
});

add_action('wp_enqueue_scripts', function () {
    if (!is_page() || !kiyo_is_contact_page(get_queried_object())) {
        return;
    }
    $style = 'assets/kiyo-contact.css';
    wp_enqueue_style('kiyo-contact', get_theme_file_uri($style), ['kiyo-shared'], filemtime(get_theme_file_path($style)));
});

function kiyo_contact_value(string $key): string {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
}

function kiyo_contact_submit(): void {
    $page_id = absint(kiyo_contact_value('page_id'));
    $page = get_post($page_id);
    $is_contact_page = kiyo_is_contact_page($page)
        && $page->post_status === 'publish' && $page->post_password === '';
    $destination = $is_contact_page ? get_permalink($page_id) : home_url('/');
    $language = kiyo_contact_value('kiyo_lang');
    if (function_exists('kiyo_has_translation_plugin') && !kiyo_has_translation_plugin()
        && in_array($language, ['ar', 'en'], true)) {
        $destination = kiyo_locale_url($destination, $language);
    }
    $status = 'invalid';
    if ($is_contact_page && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
        && wp_verify_nonce(sanitize_text_field(kiyo_contact_value('kiyo_contact_nonce')), 'kiyo_contact_' . $page_id)) {
        $status = kiyo_contact_deliver();
    }
    wp_safe_redirect(add_query_arg('contact_status', $status, $destination), 303);
    exit;
}

function kiyo_contact_recipient(): string {
    $email = get_theme_mod('kiyo_contact_email', KIYO_CONTACT_DEFAULT_RECIPIENT);
    return is_email($email) ? $email : KIYO_CONTACT_DEFAULT_RECIPIENT;
}

function kiyo_contact_deliver(): string {
    if (kiyo_contact_value('company') !== '') {
        return 'received';
    }
    $recipient = kiyo_contact_recipient();
    if ($recipient === '') {
        return 'unavailable';
    }

    $name = sanitize_text_field(kiyo_contact_value('name'));
    $phone = sanitize_text_field(kiyo_contact_value('phone'));
    $phone = strtr($phone, [
        '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
        '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
    ]);
    $phone = str_replace([' ', '-'], '', $phone);
    $topic = sanitize_key(kiyo_contact_value('topic'));
    $order = sanitize_text_field(kiyo_contact_value('order_number'));
    $message = sanitize_textarea_field(kiyo_contact_value('message'));
    if ($name === '' || strlen($name) > 480 || !preg_match('/^\+?[0-9]{8,15}$/', $phone)
        || !isset(kiyo_contact_topics()[$topic]) || strlen($order) > 80
        || $message === '' || strlen($message) > 20000) {
        return 'invalid';
    }

    $ip = filter_var($_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP) ?: 'unknown';
    $limit_key = 'kiyo_contact_' . substr(hash_hmac('sha256', $ip, wp_salt('nonce')), 0, 32);
    if (get_transient($limit_key)) {
        return 'wait';
    }
    set_transient($limit_key, true, MINUTE_IN_SECONDS);
    $body = sprintf("Name: %s\nPhone: %s\nTopic: %s\nOrder: %s\n\n%s", $name, $phone, kiyo_contact_topics()[$topic][0], $order, $message);
    if (wp_mail($recipient, 'KIYO contact form', $body)) {
        return 'received';
    }
    delete_transient($limit_key);
    return 'unavailable';
}

add_action('admin_post_kiyo_contact', 'kiyo_contact_submit');
add_action('admin_post_nopriv_kiyo_contact', 'kiyo_contact_submit');
