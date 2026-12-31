<?php
/** Template Name: KIYO Policy */
defined('ABSPATH') || exit;

get_header();
while (have_posts()) :
    the_post();
    $protected = post_password_required();
    $policy_key = kiyo_policy_key(get_post());
    $shipping = $policy_key === 'shipping-policy';
    $arabic_shipping = $shipping && is_rtl();
    $returns = $policy_key === 'returns-exchange-policy';
    $terms = $policy_key === 'terms';
    $has_overview = $policy_key === 'privacy-policy' || $terms;
    $policy_eyebrow = [
        'shipping-policy' => 'Shipping & Delivery',
        'returns-exchange-policy' => 'Returns & Refunds',
        'privacy-policy' => 'Privacy Policy',
        'terms' => 'Terms & Conditions',
    ][$policy_key] ?? '';
    $featured_policy = $policy_eyebrow !== '';
    $starter = kiyo_policy_starter($policy_key);
    $editor_value = static function (string $field) use ($shipping): string {
        $value = kiyo_locale_editor_value(get_the_ID(), $field);
        if ($shipping && is_rtl() && !preg_match('/\p{Arabic}/u', wp_strip_all_tags($value))) {
            return '';
        }
        return $value;
    };
    $title = trim($editor_value('title'));
    $labels = kiyo_content_policy_definitions()[$policy_key] ?? [];
    $title = $title !== '' ? $title : ($labels ? kiyo_text(...$labels) : get_the_title());
    $body = $editor_value('content');
    $has_content = trim($body) !== '';
    $intro = $editor_value('excerpt');
    $policy_html = $protected ? get_the_password_form() : ($has_content ? apply_filters('the_content', $body) : kiyo_policy_starter_content($starter[2] ?? []));
    $policy_date = get_post_meta(get_the_ID(), 'kiyo_policy_date', true);
    [$content, $sections] = $protected ? [$policy_html, []] : kiyo_content_policy_sections($policy_html);
    $shipping_help_heading = $shipping && !$protected ? kiyo_text('A question about your order?', 'عندك سؤال عن طلبك؟') : '';
    if ($shipping_help_heading !== '') {
        $sections[] = ['anchor' => 'kiyo-shipping-order-help', 'label' => $shipping_help_heading];
    }
    $toc_label = kiyo_text('Contents', 'محتويات الصفحة');
    $mobile_toc = static function () use ($sections, $toc_label): void {
        ?>
        <details class="kiyo-policy-toc kiyo-policy-toc-mobile">
            <summary><?php echo esc_html($toc_label); ?></summary>
            <nav aria-label="<?php echo esc_attr($toc_label); ?>">
                <?php kiyo_content_print_policy_sections($sections); ?>
            </nav>
        </details>
        <?php
    };
    $whatsapp_url = function_exists('kiyo_whatsapp_url') ? kiyo_whatsapp_url() : get_theme_mod('kiyo_whatsapp');
    $help_url = $whatsapp_url ?: ((function_exists('kiyo_contact_url') ? kiyo_contact_url() : '') ?: '#contact');
    $other_policies = [];
    if (!$protected && $arabic_shipping) {
        foreach (kiyo_content_policy_definitions() as $key => [, $label]) {
            if ($key === $policy_key) {
                continue;
            }
            $page = kiyo_content_find_policy_page($key);
            $url = $page ? kiyo_localized_page_link($page->ID) : '';
            if ($url) {
                $other_policies[] = ['label' => $label, 'url' => $url];
            }
        }
    } elseif (!$protected) {
        $other_policies = array_diff_key(kiyo_content_policy_urls(), [$policy_key => true]);
    }
    ?>
    <main id="main" class="kiyo-content kiyo-policy<?php echo $featured_policy ? ' kiyo-policy-featured' : ''; ?><?php echo $returns ? ' kiyo-policy-returns' : ''; ?><?php echo $arabic_shipping ? ' kiyo-policy-shipping-ar' : ''; ?>">
        <header class="kiyo-page-header">
            <div class="shell">
                <?php
                $split_title = in_array($title, ['الاسترجاع والاستبدال', 'سياسة الخصوصية', 'الشروط والأحكام'], true);
                [$heading, $highlight] = $split_title ? explode(' ', $title, 2) : [$title, ''];
                get_template_part('template-parts/page-heading', null, [
                    'title' => $heading,
                    'highlight' => $highlight,
                    'eyebrow' => $arabic_shipping ? $policy_eyebrow : ($shipping ? '' : kiyo_text('', $policy_eyebrow)),
                    'description' => $protected ? '' : ($intro !== '' ? $intro : (isset($starter[0]) ? kiyo_text(...$starter[0]) : '')),
                ]);
                ?>
                <?php if (!$protected && (!$featured_policy || $policy_date)) : ?>
                    <p class="kiyo-policy-date"><?php kiyo_out('Last updated', 'آخر تحديث'); ?> <?php echo esc_html($policy_date ?: kiyo_text('[Date pending]', '[التاريخ لسه هيتضاف]')); ?></p>
                <?php endif; ?>
                <?php if ($has_overview && !$protected && !$has_content) : ?>
                    <div class="kiyo-policy-overview">
                        <h2><?php kiyo_out('At a glance', 'باختصار'); ?></h2>
                        <ul>
                            <?php foreach ($starter[1] as $point) : ?>
                                <li><span aria-hidden="true">✓</span> <?php kiyo_out(...$point); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php elseif ($featured_policy && !$has_overview && !$protected) : ?>
                    <ul class="kiyo-content-cards kiyo-policy-summary">
                        <?php foreach ($starter[1] as [$label, $label_ar, $value, $value_ar]) : ?>
                            <li><strong><?php kiyo_out($value, $value_ar); ?></strong><span><?php kiyo_out($label, $label_ar); ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if ($arabic_shipping && $sections) $mobile_toc(); ?>
            </div>
        </header>
        <?php if (!$featured_policy && !$protected && $starter && !$has_content) : ?>
            <div class="shell section">
                <ul class="kiyo-content-cards kiyo-policy-summary">
                    <?php foreach ($starter[1] as [$label, $label_ar, $value, $value_ar]) : ?>
                        <li><strong><?php kiyo_out($value, $value_ar); ?></strong><span><?php kiyo_out($label, $label_ar); ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <div class="shell section kiyo-policy-layout<?php echo $sections ? ' has-toc' : ''; ?>">
            <?php if ($sections) : ?>
                <nav class="kiyo-policy-toc kiyo-policy-toc-desktop" aria-label="<?php echo esc_attr($toc_label); ?>">
                    <?php if ($arabic_shipping) : ?><p class="kiyo-shipping-contents-kicker" lang="en">Contents</p><?php endif; ?>
                    <p class="kiyo-policy-toc-title"><?php echo esc_html($toc_label); ?></p>
                    <?php kiyo_content_print_policy_sections($sections); ?>
                </nav>
                <?php if (!$arabic_shipping) $mobile_toc(); ?>
            <?php endif; ?>
            <article class="kiyo-policy-editor">
                <?php echo $content; // Rendered WordPress editor content, with heading anchors added above. ?>
                <?php if ($arabic_shipping && !$protected) : ?>
                    <h2 id="kiyo-shipping-order-help" class="kiyo-policy-section"><?php echo esc_html($shipping_help_heading); ?></h2>
                    <p><?php echo esc_html($whatsapp_url ? 'كلّمنا على واتساب وفريقنا هيساعدك.' : 'تواصل معانا برقم الطلب وفريقنا هيساعدك.'); ?></p>
                <?php endif; ?>
            </article>
        </div>
        <?php if (!$protected) : ?>
            <section class="section kiyo-content-banner">
                <div class="shell">
                    <?php if ($shipping && !$arabic_shipping) : ?>
                        <div>
                            <h2 id="kiyo-shipping-order-help" class="kiyo-policy-section"><?php echo esc_html($shipping_help_heading); ?></h2>
                            <p><?php kiyo_out('Send us your order number so we can help.', 'ابعتلنا رقم الطلب علشان نقدر نساعدك.'); ?></p>
                        </div>
                    <?php elseif ($featured_policy) : ?>
                        <div>
                            <h2><?php kiyo_out('Need help?', 'محتاج مساعدة؟'); ?></h2>
                            <p>
                                <?php $whatsapp_url
                                    ? kiyo_out('Message us on WhatsApp and our team will get back to you.', 'كلّمنا على واتساب، وفريقنا هيرد عليك.')
                                    : kiyo_out('Get in touch and our team will get back to you.', 'تواصل معانا، وفريقنا هيرد عليك.'); ?>
                            </p>
                        </div>
                    <?php else : ?>
                        <h2><?php kiyo_out('Need help?', 'محتاج مساعدة؟'); ?></h2>
                    <?php endif; ?>
                    <a class="button" href="<?php echo esc_url($help_url); ?>">
                        <?php $featured_policy && $whatsapp_url ? kiyo_out('Message us on WhatsApp', 'كلّمنا على واتساب') : kiyo_out('Contact us', 'تواصل معانا'); ?>
                    </a>
                </div>
            </section>
            <?php if ($other_policies) : ?>
                <section class="shell section kiyo-policy-related-section">
                    <h2><?php kiyo_out('Other policies', $arabic_shipping ? 'سياسات تانية' : 'السياسات التانية'); ?></h2>
                    <ul class="kiyo-content-cards kiyo-policy-related">
                        <?php foreach ($other_policies as $policy) : ?>
                            <li><a href="<?php echo esc_url($policy['url']); ?>"><?php echo esc_html($policy['label']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>
    <?php
endwhile;
get_footer();

