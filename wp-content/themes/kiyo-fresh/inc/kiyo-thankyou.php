<?php
defined('ABSPATH') || exit;
?>
<div class="woocommerce-order kiyo-order-confirmation">
    <?php do_action('woocommerce_before_thankyou', $order->get_id()); ?>
    <header class="kiyo-order-heading">
        <span aria-hidden="true">✓</span>
        <h2><?php kiyo_out('Thank you, we got your order', 'شكرًا ليك، طلبك وصلنا'); ?></h2>
        <p><?php kiyo_out('We will contact you to confirm your order before shipping.', 'استلمنا طلبك، وهنتواصل معاك على رقمك لتأكيده قبل الشحن.'); ?></p>
        <strong><?php kiyo_out('Order number', 'رقم الطلب'); ?> <?php echo esc_html($order->get_order_number()); ?></strong>
    </header>
    <section class="kiyo-product-panel">
        <h2><?php kiyo_out('Order summary', 'ملخص الطلب'); ?></h2>
        <table class="shop_table">
            <tbody>
            <?php foreach ($order->get_items() as $item) : ?>
                <tr><th><?php echo esc_html($item->get_name()); ?> × <?php echo esc_html($item->get_quantity()); ?></th>
                    <td><?php echo wp_kses_post($order->get_formatted_line_subtotal($item)); ?></td></tr>
            <?php endforeach; ?>
            <?php foreach ($order->get_order_item_totals() as $total) : ?>
                <tr><th><?php echo esc_html($total['label']); ?></th><td><?php echo wp_kses_post($total['value']); ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
    <?php do_action('woocommerce_thankyou_cod', $order->get_id()); ?>
    <?php
    remove_action('woocommerce_thankyou', 'woocommerce_order_details_table', 10);
    do_action('woocommerce_thankyou', $order->get_id());
    add_action('woocommerce_thankyou', 'woocommerce_order_details_table', 10);
    ?>
</div>
