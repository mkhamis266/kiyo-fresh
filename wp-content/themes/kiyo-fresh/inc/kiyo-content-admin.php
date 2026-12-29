<?php
defined('ABSPATH') || exit;

add_action('admin_menu', function () {
    add_theme_page('KIYO Pages', 'KIYO Pages', 'edit_pages', 'kiyo-pages', 'kiyo_content_render_admin');
});

add_action('add_meta_boxes_page', function ($post) {
    if (kiyo_has_translation_plugin() || (
        !in_array(get_page_template_slug($post), ['page-kiyo-about.php', 'page-kiyo-policy.php'], true)
        && kiyo_content_find_policy_page('shipping-policy')?->ID !== $post->ID
    )) {
        return;
    }
    add_meta_box('kiyo-page-translation', 'KIYO translation', 'kiyo_content_translation_fields', 'page', 'normal');
});

function kiyo_content_translation_fields(WP_Post $post): void {
    $language = kiyo_default_content_language() === 'ar' ? 'English' : 'Arabic';
    wp_nonce_field('kiyo_save_translation', 'kiyo_translation_nonce');
    echo '<p>' . esc_html(sprintf('Enter the approved %s translation. The WordPress editor above holds the default language.', $language)) . '</p>';
    foreach (['title' => 'Title', 'excerpt' => 'Introduction', 'content' => 'Body (WordPress block markup or HTML)'] as $key => $label) {
        $value = get_post_meta($post->ID, '_kiyo_translation_' . $key, true);
        printf(
            '<p><label for="kiyo-translation-%1$s">%2$s</label><textarea class="widefat" id="kiyo-translation-%1$s" name="kiyo_translation[%1$s]" rows="%3$d" dir="auto">%4$s</textarea></p>',
            esc_attr($key),
            esc_html($label),
            $key === 'content' ? 12 : 2,
            esc_textarea($value)
        );
    }
}

add_action('save_post_page', function ($post_id) {
    $nonce = $_POST['kiyo_translation_nonce'] ?? '';
    if (!is_string($nonce) || !wp_verify_nonce(sanitize_text_field(wp_unslash($nonce)), 'kiyo_save_translation')
        || !current_user_can('edit_post', $post_id) || wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
        return;
    }
    foreach (['title', 'excerpt', 'content'] as $key) {
        $value = $_POST['kiyo_translation'][$key] ?? null;
        if (is_string($value)) {
            $clean = $key === 'content' ? wp_kses_post(wp_unslash($value)) : sanitize_textarea_field(wp_unslash($value));
            update_post_meta($post_id, '_kiyo_translation_' . $key, wp_slash($clean));
        }
    }
});

function kiyo_content_shell_definitions(): array {
    return [
        'home' => ['Home', 'الرئيسية'],
        'about' => ['About Us', 'من نحن'],
        'how-to-use' => ['How to Use', 'خطوات الاستخدام'],
        'contact' => ['Contact Us', 'تواصل معانا'],
    ] + kiyo_content_policy_definitions();
}

function kiyo_content_find_shell(string $slug): ?WP_Post {
    if ($slug === 'home') {
        $front_id = (int) get_option('page_on_front');
        $front = $front_id ? get_post($front_id) : null;
        if ($front && $front->post_type === 'page' && $front->post_status !== 'trash') {
            return $front;
        }
    }
    return kiyo_content_find_policy_page($slug);
}

function kiyo_content_render_admin(): void {
    if (!current_user_can('edit_pages')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1>KIYO Pages</h1>
        <?php if (isset($_GET['kiyo_created'], $_GET['kiyo_errors'])) : ?>
            <div class="notice notice-info"><p><?php printf('%d drafts created. %d errors.', absint($_GET['kiyo_created']), absint($_GET['kiyo_errors'])); ?></p></div>
        <?php endif; ?>
        <p>Create missing KIYO pages as WordPress drafts. Publish each approved page to show its link to visitors. To use a static homepage, publish Home and select it under Settings → Reading.</p>
        <ul>
            <?php foreach (kiyo_content_shell_definitions() as $slug => [$english]) : ?>
                <?php $page = kiyo_content_find_shell($slug); ?>
                <li>
                    <?php echo esc_html($english); ?>
                    <?php if ($page && current_user_can('edit_post', $page->ID)) : ?>
                        <strong><?php echo esc_html(get_post_status_object($page->post_status)->label); ?></strong>
                        <a href="<?php echo esc_url(get_edit_post_link($page->ID)); ?>">Edit page</a>
                        <?php if ($page->post_status === 'publish') : ?>
                            <a href="<?php echo esc_url(get_permalink($page)); ?>">View page</a>
                        <?php elseif (in_array($page->post_status, ['draft', 'pending'], true)) : ?>
                            <a href="<?php echo esc_url(get_preview_post_link($page)); ?>">Preview page</a>
                        <?php endif; ?>
                    <?php elseif (!$page) : ?>
                        <strong>Missing</strong>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p>Add the approved introduction as the excerpt and the approved copy in the editor. Use Heading 2 for numbered policy sections. With a translation plugin, link the Arabic and English versions there. With the theme language routes, add the second language in the KIYO translation panel.</p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="kiyo_create_content_drafts">
            <?php wp_nonce_field('kiyo_create_content_drafts'); ?>
            <?php submit_button('Create missing page drafts'); ?>
        </form>
    </div>
    <?php
}

add_action('admin_post_kiyo_create_content_drafts', function () {
    if (!current_user_can('edit_pages')) {
        wp_die('You cannot create pages.', '', ['response' => 403]);
    }
    check_admin_referer('kiyo_create_content_drafts');

    $created = 0;
    $errors = 0;
    $site_locale = (string) get_option('WPLANG');
    $templates = [
        'home' => 'default',
        'about' => 'page-kiyo-about.php',
        'how-to-use' => 'page-how-to-use.php',
        'contact' => 'page-kiyo-contact.php',
    ];
    foreach (kiyo_content_shell_definitions() as $slug => [$english, $arabic]) {
        if (kiyo_content_find_shell($slug)) {
            continue;
        }

        $page_id = wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'draft',
            'post_name' => $slug,
            'post_title' => str_starts_with($site_locale, 'ar') ? $arabic : $english,
            'page_template' => $templates[$slug] ?? 'page-kiyo-policy.php',
        ], true);

        if (is_wp_error($page_id)) {
            $errors++;
        } else {
            $created++;
        }
    }

    wp_safe_redirect(add_query_arg(['page' => 'kiyo-pages', 'kiyo_created' => $created, 'kiyo_errors' => $errors], admin_url('themes.php')));
    exit;
});


