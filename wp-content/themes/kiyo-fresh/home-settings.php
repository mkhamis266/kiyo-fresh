<?php
defined('ABSPATH') || exit;

add_action('customize_register', static function ($customizer) {
    $customizer->add_section('kiyo_home_handoff', ['title' => __('KIYO homepage media and comparison', 'kiyo-fresh')]);

    foreach ([
        'first_use' => __('First use video URL', 'kiyo-fresh'),
        'tools' => __('Brush and towel video URL', 'kiyo-fresh'),
        'drying' => __('Drying and storage video URL', 'kiyo-fresh'),
    ] as $key => $label) {
        $setting = 'kiyo_home_video_' . $key;
        $customizer->add_setting($setting, ['sanitize_callback' => 'esc_url_raw']);
        $customizer->add_control($setting, ['section' => 'kiyo_home_handoff', 'label' => $label, 'type' => 'url']);
    }

    for ($index = 1; $index <= 4; $index++) {
        $setting = 'kiyo_home_customer_photo_' . $index;
        $customizer->add_setting($setting, ['sanitize_callback' => 'absint']);
        $customizer->add_control(new WP_Customize_Media_Control($customizer, $setting, [
            'section' => 'kiyo_home_handoff',
            'label' => sprintf(__('Customer shoe photo %d (with permission)', 'kiyo-fresh'), $index),
            'mime_type' => 'image',
        ]));

        $video = 'kiyo_home_customer_video_' . $index;
        $customizer->add_setting($video, ['sanitize_callback' => 'esc_url_raw']);
        $customizer->add_control($video, [
            'section' => 'kiyo_home_handoff',
            'label' => sprintf(__('Customer review video %d URL', 'kiyo-fresh'), $index),
            'type' => 'url',
        ]);

        $permission = 'kiyo_home_customer_video_permission_' . $index;
        $customizer->add_setting($permission, ['default' => false, 'sanitize_callback' => 'wp_validate_boolean']);
        $customizer->add_control($permission, [
            'section' => 'kiyo_home_handoff',
            'label' => sprintf(__('Customer gave permission to publish video %d', 'kiyo-fresh'), $index),
            'type' => 'checkbox',
        ]);
    }

    $setting = 'kiyo_home_comparison_approved';
    $customizer->add_setting($setting, ['default' => false, 'sanitize_callback' => 'wp_validate_boolean']);
    $customizer->add_control($setting, [
        'section' => 'kiyo_home_handoff',
        'label' => __('Cleaning-method comparison reviewed and approved for publication', 'kiyo-fresh'),
        'type' => 'checkbox',
    ]);
});

