<?php
defined('ABSPATH') || exit;

$whatsapp_url = kiyo_whatsapp_url();
$help_url = $whatsapp_url ?: (kiyo_contact_url() ?: '#contact');
$heading_id = wp_unique_id('kiyo-help-heading-');
?>
<section class="shell kiyo-help-banner" aria-labelledby="<?php echo esc_attr($heading_id); ?>">
    <div>
        <h2 id="<?php echo esc_attr($heading_id); ?>"><?php kiyo_out('Need help?', 'محتاج مساعدة؟'); ?></h2>
        <p>
            <?php $whatsapp_url
                ? kiyo_out('Message us on WhatsApp and our team will get back to you.', 'كلّمنا على واتساب، وفريقنا هيرد عليك.')
                : kiyo_out('Get in touch and our team will get back to you.', 'تواصل معانا، وفريقنا هيرد عليك.'); ?>
        </p>
    </div>
    <a class="button" href="<?php echo esc_url($help_url); ?>">
        <?php $whatsapp_url ? kiyo_out('Message us on WhatsApp', 'كلّمنا على واتساب') : kiyo_out('Contact us', 'تواصل معانا'); ?>
    </a>
</section>
