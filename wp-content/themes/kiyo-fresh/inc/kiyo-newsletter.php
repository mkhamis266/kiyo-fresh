<?php

function kiyo_newsletter_table(): string {
    global $wpdb;
    return $wpdb->prefix . 'kiyo_newsletter';
}

function kiyo_newsletter_install(): bool {
    global $wpdb;
    if (get_option('kiyo_newsletter_schema') === '1') {
        return true;
    }

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $table = kiyo_newsletter_table();
    $charset = $wpdb->get_charset_collate();
    dbDelta("CREATE TABLE $table (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        email varchar(254) NOT NULL,
        subscribed_at datetime NOT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY email (email)
    ) $charset;");

    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table))) !== $table) {
        return false;
    }

    update_option('kiyo_newsletter_schema', '1');
    return true;
}

function kiyo_newsletter_form(): void {
    $messages = [
        'subscribed' => ['Thanks for subscribing!', 'تم الاشتراك، شكرًا ليك!'],
        'invalid' => ['Enter a valid email address.', 'اكتب إيميل صحيح.'],
        'retry' => ['Could not subscribe. Please try again.', 'الاشتراك ما تمّش. جرّب تاني.'],
    ];
    $status = isset($_GET['newsletter_status']) && is_string($_GET['newsletter_status'])
        ? sanitize_key(wp_unslash($_GET['newsletter_status']))
        : '';
    ?>
    <section id="kiyo-newsletter" class="kiyo-footer-newsletter" aria-label="<?php kiyo_out('KIYO newsletter', 'نشرة KIYO البريدية'); ?>">
        <div class="kiyo-footer-newsletter-form">
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="kiyo_newsletter_subscribe">
                <?php wp_nonce_field('kiyo_newsletter_subscribe', 'kiyo_newsletter_nonce'); ?>
                <div hidden>
                    <label for="kiyo-newsletter-company">Company</label>
                    <input id="kiyo-newsletter-company" name="company" type="text" tabindex="-1" autocomplete="off">
                </div>
                <input type="email" name="email" autocomplete="email" maxlength="254" required
                    aria-label="<?php kiyo_out('Your email', 'إيميلك'); ?>"
                    placeholder="<?php kiyo_out('Enter your email for KIYO news and offers', 'اكتب إيميلك لأخبار وعروض KIYO'); ?>">
                <button type="submit"><?php kiyo_out('Subscribe', 'اشترك'); ?></button>
            </form>
            <?php if (isset($messages[$status])) : ?>
                <p class="kiyo-newsletter-status" role="status"><?php kiyo_out(...$messages[$status]); ?></p>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function kiyo_newsletter_subscribe(): void {
    global $wpdb;
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        wp_die('Method not allowed.', '', ['response' => 405]);
    }

    $nonce = isset($_POST['kiyo_newsletter_nonce']) && is_string($_POST['kiyo_newsletter_nonce'])
        ? sanitize_text_field(wp_unslash($_POST['kiyo_newsletter_nonce']))
        : '';
    $email = isset($_POST['email']) && is_string($_POST['email'])
        ? strtolower(trim(wp_unslash($_POST['email'])))
        : '';

    if (!wp_verify_nonce($nonce, 'kiyo_newsletter_subscribe')) {
        $status = 'retry';
    } elseif (!empty($_POST['company'])) {
        $status = 'subscribed';
    } elseif (strlen($email) > 254 || !is_email($email)) {
        $status = 'invalid';
    } else {
        $status = 'retry';
        if (kiyo_newsletter_install()) {
            $table = kiyo_newsletter_table();
            $saved = $wpdb->query($wpdb->prepare(
                "INSERT INTO $table (email, subscribed_at) VALUES (%s, %s)
                 ON DUPLICATE KEY UPDATE id = id",
                $email,
                current_time('mysql', true)
            ));
            if ($saved !== false) {
                $status = 'subscribed';
            }
        }
    }

    $return_url = wp_get_referer() ?: home_url('/');
    $return_url = explode('#', $return_url, 2)[0];
    wp_safe_redirect(add_query_arg('newsletter_status', $status, $return_url) . '#kiyo-newsletter', 303);
    exit;
}

add_action('admin_post_kiyo_newsletter_subscribe', 'kiyo_newsletter_subscribe');
add_action('admin_post_nopriv_kiyo_newsletter_subscribe', 'kiyo_newsletter_subscribe');

add_action('admin_menu', function () {
    add_menu_page(
        'Newsletter Subscribers',
        'Newsletter',
        'manage_options',
        'kiyo-newsletter',
        'kiyo_newsletter_admin',
        'dashicons-email'
    );
});

function kiyo_newsletter_require_admin(): void {
    if (!current_user_can('manage_options')) {
        wp_die('You do not have access to newsletter subscribers.', '', ['response' => 403]);
    }
}

function kiyo_newsletter_admin(): void {
    global $wpdb;
    kiyo_newsletter_require_admin();
    ?>
    <div class="wrap">
        <h1>Newsletter Subscribers</h1>
        <?php if (!kiyo_newsletter_install()) : ?>
            <div class="notice notice-error"><p>Could not initialize newsletter storage.</p></div>
        <?php else :
            $table = kiyo_newsletter_table();
            $limit = 50;
            $total = $wpdb->get_var("SELECT COUNT(*) FROM $table");
            $pages = max(1, (int) ceil((int) $total / $limit));
            $page = min($pages, max(1, isset($_GET['paged']) && is_scalar($_GET['paged']) ? absint($_GET['paged']) : 1));
            $subscribers = $wpdb->get_results($wpdb->prepare(
                "SELECT email, subscribed_at FROM $table ORDER BY id DESC LIMIT %d OFFSET %d",
                $limit,
                ($page - 1) * $limit
            ));
            if ($total === null || $wpdb->last_error) : ?>
                <div class="notice notice-error"><p>Could not load newsletter subscribers.</p></div>
            <?php else : ?>
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <input type="hidden" name="action" value="kiyo_newsletter_export">
                    <?php wp_nonce_field('kiyo_newsletter_export'); ?>
                    <button class="button button-primary" type="submit">Export CSV</button>
                </form>
                <p><?php echo esc_html(number_format_i18n((int) $total)); ?> <?php echo (int) $total === 1 ? 'subscriber' : 'subscribers'; ?></p>
                <table class="widefat striped">
                    <thead><tr><th scope="col">Email</th><th scope="col">Subscribed (UTC)</th></tr></thead>
                    <tbody>
                        <?php foreach ($subscribers as $subscriber) : ?>
                            <tr>
                                <td><bdi dir="ltr"><?php echo esc_html($subscriber->email); ?></bdi></td>
                                <td><?php echo esc_html($subscriber->subscribed_at); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$subscribers) : ?>
                            <tr><td colspan="2">No subscribers yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="tablenav"><div class="tablenav-pages">
                    <?php echo wp_kses_post(paginate_links([
                        'base' => add_query_arg('paged', '%#%', admin_url('admin.php?page=kiyo-newsletter')),
                        'format' => '',
                        'current' => $page,
                        'total' => $pages,
                    ])); ?>
                </div></div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php
}

add_action('admin_post_kiyo_newsletter_export', function () {
    global $wpdb;
    kiyo_newsletter_require_admin();
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        wp_die('Method not allowed.', '', ['response' => 405]);
    }
    check_admin_referer('kiyo_newsletter_export');

    if (!kiyo_newsletter_install()) {
        wp_die('Could not initialize newsletter storage.', '', ['response' => 500]);
    }
    $table = kiyo_newsletter_table();
    $last_id = (int) $wpdb->get_var("SELECT MAX(id) FROM $table");
    if ($wpdb->last_error) {
        wp_die('Could not load newsletter subscribers.', '', ['response' => 500]);
    }
    $csv = fopen('php://temp', 'w+b');
    if ($csv === false) {
        wp_die('Could not open the newsletter CSV.', '', ['response' => 500]);
    }
    fputcsv($csv, ['Email', 'Subscribed (UTC)'], ',', '"', '');
    $cursor = 0;
    $batch_size = 500;
    while ($cursor < $last_id) {
        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT id, email, subscribed_at FROM $table
             WHERE id > %d AND id <= %d ORDER BY id LIMIT %d",
            $cursor,
            $last_id,
            $batch_size
        ));
        if ($wpdb->last_error) {
            fclose($csv);
            wp_die('Could not export newsletter subscribers.', '', ['response' => 500]);
        }
        if (!$rows) {
            break;
        }
        foreach ($rows as $row) {
            $email = preg_match('/^[=+@-]/', $row->email) ? "'" . $row->email : $row->email;
            fputcsv($csv, [$email, $row->subscribed_at], ',', '"', '');
            $cursor = (int) $row->id;
        }
    }

    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="kiyo-newsletter-subscribers.csv"');
    rewind($csv);
    fpassthru($csv);
    fclose($csv);
    exit;
});
