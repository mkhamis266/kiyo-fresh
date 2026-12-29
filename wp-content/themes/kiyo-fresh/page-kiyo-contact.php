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
                <?php $response = get_theme_mod('kiyo_contact_response_time_' . kiyo_text('en', 'ar')); if ($response) : ?>
                    <p><?php echo esc_html(sprintf(kiyo_text('We will reply within %s.', 'هنرد عليك خلال %s.'), $response)); ?></p>
                <?php endif; ?>
            </form>
        <?php elseif (!$whatsapp && !isset($messages[$status])) : ?>
            <p><?php kiyo_out(...$messages['unavailable']); ?></p>
        <?php endif; ?>
        <section class="kiyo-contact-options">
            <h2><?php kiyo_out('Other ways to reach us', 'طرق تانية تتواصل بيها'); ?></h2>
            <p><?php kiyo_out('Choose the way that suits you best.', 'اختار الطريقة الأنسب ليك.'); ?></p>
            <div class="kiyo-contact-grid">
                <?php if ($whatsapp) : ?><article><h3>WhatsApp</h3><a href="<?php echo esc_url($whatsapp); ?>"><?php kiyo_out('Message us on WhatsApp', 'كلّمنا على واتساب'); ?></a></article><?php endif; ?>
                <?php if ($email = get_theme_mod('kiyo_contact_public_email')) : ?><article><h3><?php kiyo_out('Email', 'إيميل'); ?></h3><a href="<?php echo esc_url('mailto:' . $email); ?>"><?php echo esc_html($email); ?></a></article><?php endif; ?>
                <?php if ($hours = get_theme_mod('kiyo_contact_hours_' . kiyo_text('en', 'ar'))) : ?><article><h3><?php kiyo_out('Response hours', 'مواعيد الرد'); ?></h3><p><?php echo esc_html($hours); ?></p></article><?php endif; ?>
                <?php foreach (kiyo_social_links() as $label => $url) : ?><article><h3><?php echo esc_html($label); ?></h3><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></article><?php endforeach; ?>
            </div>
        </section>
        <section class="kiyo-contact-options">
            <h2><?php kiyo_out('You may find your answer here', 'ممكن تلاقي إجابتك هنا'); ?></h2>
            <?php foreach (kiyo_content_policy_urls() as $key => $policy) : ?>
                <?php if (in_array($key, ['shipping-policy', 'returns-exchange-policy'], true)) : ?><p><a href="<?php echo esc_url($policy['url']); ?>"><?php echo esc_html($policy['label']); ?></a></p><?php endif; ?>
            <?php endforeach; ?>
            <?php if ($guide = kiyo_guide_url()) : ?><p><a href="<?php echo esc_url($guide); ?>"><?php kiyo_out('How to use', 'خطوات الاستخدام'); ?></a></p><?php endif; ?>
        </section>
    <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>
