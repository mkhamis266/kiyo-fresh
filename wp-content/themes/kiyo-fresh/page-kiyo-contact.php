<?php
/** Template Name: KIYO Contact */
defined('ABSPATH') || exit;

get_header();
$messages = [
    'received' => ['Thanks. Your message was submitted.', 'شكرًا. تم إرسال رسالتك.'],
    'invalid' => ['Check your name, phone, topic and message, then try again.', 'اتأكد من اسمك ورقمك والموضوع ورسالتك، وحاول تاني.'],
    'wait' => ['Wait a minute before sending another message.', 'استنى دقيقة قبل ما تبعت رسالة تانية.'],
    'unavailable' => ['The form is temporarily unavailable. Please try again later.', 'الفورم غير متاح مؤقتًا. حاول تاني بعد شوية.'],
];
$status = isset($_GET['contact_status']) && is_string($_GET['contact_status']) ? sanitize_key($_GET['contact_status']) : '';
$whatsapp = kiyo_whatsapp_url();
$privacy = kiyo_content_policy_urls()['privacy-policy']['url'] ?? '';
$lang = kiyo_text('en', 'ar');
$response = get_theme_mod('kiyo_contact_response_time_' . $lang);
$email = get_theme_mod('kiyo_contact_public_email');
$hours = get_theme_mod('kiyo_contact_hours_' . $lang);
$whatsapp_number = '';
if (preg_match('~^https?://wa\.me/([1-9][0-9]{6,14})(?:[/?#]|$)~i', $whatsapp, $match)) {
    $whatsapp_number = '+' . $match[1];
}
$channels = [
    'whatsapp' => [
        kiyo_text('WhatsApp', 'واتساب'),
        $whatsapp,
        $whatsapp_number,
        kiyo_text('Send us a message on WhatsApp.', 'ابعتلنا على واتساب.'),
        kiyo_text('Message us on WhatsApp', 'كلّمنا على واتساب'),
    ],
    'email' => [
        kiyo_text('Email', 'إيميل'),
        $email ? 'mailto:' . $email : '',
        $email,
        kiyo_text('For questions and inquiries.', 'للأسئلة والاستفسارات.'),
        kiyo_text('Send an email', 'ابعت إيميل'),
    ],
    'hours' => [
        kiyo_text('Response hours', 'مواعيد الرد'),
        '',
        $hours,
        kiyo_text('We reply during business hours.', 'بنرد في مواعيد العمل.'),
        '',
    ],
];
foreach (kiyo_social_links() as $label => $url) {
    $channels[strtolower($label)] = [
        $label,
        $url,
        '',
        sprintf(kiyo_text('Follow us on %s.', 'تابعنا على %s.'), $label),
        kiyo_text('Open page', 'افتح الصفحة'),
    ];
}
$channels = array_filter($channels, static fn($channel) => $channel[1] || $channel[2]);
$icons = [
    'whatsapp' => '<path d="M3 4h18v13H8l-5 4z"/>',
    'email' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m3 6 9 7 9-7"/>',
    'hours' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
    'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
    'tiktok' => '<path d="M14 3v13a4 4 0 1 1-4-4m4-9a6 6 0 0 0 6 6"/>',
    'facebook' => '<path d="M14 22v-9h3l.5-4H14V7c0-1 .4-2 2-2h2V2h-3c-3 0-5 2-5 5v2H7v4h3v9z"/>',
];
?>
<?php $protected = post_password_required(); ?>
<main class="kiyo-contact">
    <header class="kiyo-page-header">
        <div class="shell">
            <?php get_template_part('template-parts/page-heading', null, [
                'title' => kiyo_text('Contact us', 'تواصل'),
                'highlight' => kiyo_text('', 'معانا'),
                'eyebrow' => kiyo_text('', 'Contact'),
                'description' => $protected ? '' : kiyo_text('Have a question about a product or an order? Talk to us and our team will reply.', 'عندك سؤال عن منتج أو طلب؟ كلّمنا وفريقنا هيرد عليك.'),
            ]); ?>
        </div>
    </header>
    <div class="shell section kiyo-contact-content">
    <?php if ($protected) : ?>
        <?php echo get_the_password_form(); ?>
    <?php else : ?>
        <?php if (isset($messages[$status])) : ?>
            <p class="kiyo-contact-status" role="<?php echo $status === 'received' ? 'status' : 'alert'; ?>"><?php kiyo_out(...$messages[$status]); ?></p>
        <?php endif; ?>
        <?php if (kiyo_contact_recipient() !== '') : ?>
            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="kiyo-contact-form">
                <header class="kiyo-contact-form-heading">
                    <h2><?php kiyo_out('Send us a message', 'ابعتلنا رسالة'); ?></h2>
                    <p><?php kiyo_out('Fill in the form and our team will reply.', 'املا النموذج وفريقنا هيرد عليك.'); ?></p>
                </header>
                <input type="hidden" name="action" value="kiyo_contact">
                <input type="hidden" name="page_id" value="<?php echo esc_attr(get_queried_object_id()); ?>">
                <input type="hidden" name="kiyo_lang" value="<?php kiyo_out('en', 'ar'); ?>">
                <?php wp_nonce_field('kiyo_contact_' . get_queried_object_id(), 'kiyo_contact_nonce'); ?>
                <label hidden><?php kiyo_out('Leave blank', 'سيب الخانة فاضية'); ?><input name="company" tabindex="-1" autocomplete="off"></label>
                <label><?php kiyo_out('Name', 'الاسم'); ?><input name="name" autocomplete="name" required maxlength="120" placeholder="<?php kiyo_out('Your name', 'اسمك'); ?>"></label>
                <label><?php kiyo_out('Mobile number', 'رقم الموبايل'); ?><input name="phone" type="tel" dir="ltr" autocomplete="tel" required maxlength="20" placeholder="01XXXXXXXXX"></label>
                <label><?php kiyo_out('Subject', 'الموضوع'); ?><select name="topic" required>
                    <option value=""><?php kiyo_out('Choose a subject', 'اختار الموضوع'); ?></option>
                    <?php foreach (kiyo_contact_topics() as $key => $label) : ?>
                        <option value="<?php echo esc_attr($key); ?>"><?php echo esc_html(kiyo_text(...$label)); ?></option>
                    <?php endforeach; ?>
                </select></label>
                <label><span><?php kiyo_out('Order number', 'رقم الطلب'); ?> <span class="kiyo-contact-optional"><?php kiyo_out('(optional)', '(اختياري)'); ?></span></span><input name="order_number" maxlength="80"></label>
                <label class="kiyo-contact-message"><?php kiyo_out('Your message', 'رسالتك'); ?><textarea name="message" required maxlength="5000" rows="4" placeholder="<?php kiyo_out('Write your question or problem', 'اكتبلنا سؤالك أو مشكلتك'); ?>"></textarea></label>
                <?php if ($privacy) : ?>
                    <a href="<?php echo esc_url($privacy); ?>"><?php kiyo_out('Privacy policy', 'سياسة الخصوصية'); ?></a>
                <?php endif; ?>
                <button class="button" type="submit"><?php kiyo_out('Send message', 'ابعت الرسالة'); ?></button>
                <?php if ($response) : ?>
                    <p><?php echo esc_html(sprintf(kiyo_text('We will reply within %s.', 'هنرد عليك خلال %s.'), $response)); ?></p>
                <?php endif; ?>
            </form>
        <?php elseif (!$whatsapp && !isset($messages[$status])) : ?>
            <p><?php kiyo_out(...$messages['unavailable']); ?></p>
        <?php endif; ?>
    <?php endif; ?>
    </div>
    <?php if (!$protected && $channels) : ?>
        <section class="kiyo-contact-reach section" aria-labelledby="kiyo-contact-reach-title">
            <div class="shell">
                <header class="kiyo-contact-reach-heading">
                    <span class="eyebrow" lang="en" dir="ltr">REACH US</span>
                    <h2 id="kiyo-contact-reach-title"><?php kiyo_out('Other ways to reach us', 'طرق تانية تتواصل بيها'); ?></h2>
                    <p><?php kiyo_out('Choose the way that suits you best.', 'اختار الطريقة الأنسب ليك.'); ?></p>
                </header>
                <div class="kiyo-contact-grid">
                    <?php foreach ($channels as $key => [$label, $url, $detail, $description, $action]) : ?>
                        <article>
                            <span class="kiyo-contact-card-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><?php echo $icons[$key]; ?></svg>
                            </span>
                            <h3><?php echo esc_html($label); ?></h3>
                            <?php if ($detail) : ?>
                                <strong><bdi><?php echo esc_html($detail); ?></bdi></strong>
                            <?php endif; ?>
                            <p><?php echo esc_html($description); ?></p>
                            <?php if ($url) : ?>
                                <a class="kiyo-contact-card-action<?php echo $key === 'whatsapp' ? ' button' : ''; ?>" href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr($action . ' · ' . $label); ?>"><?php echo esc_html($action); ?></a>
                            <?php elseif ($key === 'hours' && $response) : ?>
                                <p class="kiyo-contact-card-action"><?php echo esc_html(sprintf(kiyo_text('We will reply within %s.', 'هنرد خلال %s.'), $response)); ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <?php if (!$protected) : ?>
        <div class="shell section kiyo-contact-content">
        <section class="kiyo-contact-options">
            <h2><?php kiyo_out('You may find your answer here', 'ممكن تلاقي إجابتك هنا'); ?></h2>
            <?php foreach (kiyo_content_policy_urls() as $key => $policy) : ?>
                <?php if (in_array($key, ['shipping-policy', 'returns-exchange-policy'], true)) : ?><p><a href="<?php echo esc_url($policy['url']); ?>"><?php echo esc_html($policy['label']); ?></a></p><?php endif; ?>
            <?php endforeach; ?>
            <?php if ($guide = kiyo_guide_url()) : ?><p><a href="<?php echo esc_url($guide); ?>"><?php kiyo_out('How to use', 'خطوات الاستخدام'); ?></a></p><?php endif; ?>
        </section>
        </div>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
