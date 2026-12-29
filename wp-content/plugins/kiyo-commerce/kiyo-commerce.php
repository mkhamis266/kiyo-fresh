<?php
/**
 * Plugin Name: KIYO Commerce
 * Requires Plugins: woocommerce
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;

add_filter('wp_mail_from', static fn() => 'support@kiyoeg.com', 99);

add_action('init', function () {
    register_post_type('kiyo_clip', [
        'label'=>'KIYO community videos','public'=>false,'show_ui'=>true,
        'supports'=>['title','thumbnail','custom-fields'],
    ]);
    register_post_meta('kiyo_clip','kiyo_url',[
        'type'=>'string','single'=>true,'sanitize_callback'=>static fn($url)=>esc_url_raw($url,['https']),
    ]);
});
add_filter('woocommerce_get_country_locale', function ($locale) {
    $locale['EG']['postcode']=['required'=>false,'hidden'=>true];
    $locale['EG']['state']['required']=true;
    $locale['EG']['city']['required']=true;
    return $locale;
});
add_filter('woocommerce_checkout_posted_data', function ($data) {
    if (($data['billing_country'] ?? '') !== 'EG') return $data;
    $phone=strtr($data['billing_phone'] ?? '',array_combine(
        preg_split('//u','٠١٢٣٤٥٦٧٨٩۰۱۲۳۴۵۶۷۸۹',-1,PREG_SPLIT_NO_EMPTY),
        str_split('01234567890123456789')
    ));
    $phone=preg_replace('/[\s()\-]+/u','',$phone);
    if (preg_match('/^(?:\+20|0020|20|0)(1[0125][0-9]{8})$/D',$phone,$match)) $phone='+20'.$match[1];
    $data['billing_phone']=$phone;
    return $data;
});
add_action('woocommerce_after_checkout_validation', function ($data,$errors) {
    if (($data['billing_country'] ?? '') === 'EG' && !preg_match('/^\+201[0125][0-9]{8}$/D',$data['billing_phone'] ?? '')) {
        $errors->add('kiyo_phone',is_rtl()?'أدخل رقم موبايل مصري صحيح.':'Enter a valid Egyptian mobile number.');
    }
},10,2);
add_action('woocommerce_checkout_create_order',function($order){
    $order->update_meta_data('_kiyo_locale',determine_locale());
});

function kiyo_customer_order_received_subject($subject, $order, $email) {
    if (!$order instanceof WC_Order
        || !preg_match('/^ar(?:[_-]|$)/i', (string) $order->get_meta('_kiyo_locale'))
        || $subject !== $email->format_string('Your {site_title} order has been received!')) {
        return $subject;
    }

    return $email->format_string('تم استلام طلبك من {site_title}!');
}
add_filter('woocommerce_email_subject_customer_processing_order', 'kiyo_customer_order_received_subject', 10, 3);
add_filter('woocommerce_email_subject_customer_on_hold_order', 'kiyo_customer_order_received_subject', 10, 3);

add_action('woocommerce_widget_shopping_cart_before_buttons',function(){
    $packages=WC()->cart->get_shipping_packages();
    if(count($packages)!==1) return;
    $zone=WC_Shipping_Zones::get_zone_matching_package(reset($packages));
    foreach($zone->get_shipping_methods(true) as $method){
        if($method->id!=='free_shipping'||$method->requires!=='min_amount'||(float)$method->min_amount<=0) continue;
        $total=WC()->cart->get_displayed_subtotal();
        if($method->ignore_discounts!=='yes') {
            $total-=WC()->cart->get_discount_total();
            if(WC()->cart->display_prices_including_tax()) $total-=WC()->cart->get_discount_tax();
        }
        $target=(float)$method->min_amount;
        $remaining=max(0,$target-$total);
        echo '<p>'.wp_kses_post($remaining?sprintf(is_rtl()?'أضف %s للشحن المجاني.':'Spend %s more for free shipping.',wc_price($remaining)):(is_rtl()?'الشحن المجاني متاح':'Free shipping unlocked')).'</p>';
        echo '<progress aria-label="'.esc_attr(is_rtl()?'الشحن المجاني':'Free shipping').'" max="'.esc_attr($target).'" value="'.esc_attr(max(0,min($total,$target))).'"></progress>';
        break;
    }
});
if(defined('WP_CLI') && WP_CLI) {
    WP_CLI::add_command('kiyo demo',function(){
        if(wp_get_environment_type()!=='local') WP_CLI::error('Demo seeding requires a local environment.');
        if(!class_exists('WooCommerce')) WP_CLI::error('Activate WooCommerce first.');
        $products=[
            ['foam','Foam cleaner','فوم تنظيف',220,0],['brush','Soft brush','فرشاة ناعمة',120,0],
            ['cloth','Microfiber towel','فوطة مايكروفايبر',90,0],['spray','Freshening spray','بخاخ منعش',150,0],
            ['laces','Fresh laces','رباط حذاء',65,0],['socks','Everyday socks','جوارب يومية',95,0],
            ['daily','Daily care kit','مجموعة العناية اليومية',490,430],['travel','Travel kit','مجموعة السفر',390,340],
            ['complete','Complete care kit','مجموعة العناية الكاملة',690,590],
        ];
        $term=term_exists('bundles','product_cat') ?: wp_insert_term('Bundles','product_cat',['slug'=>'bundles']);
        if(is_wp_error($term)) WP_CLI::error($term->get_error_message());
        foreach($products as [$slug,$en,$ar,$price,$sale]){
            $sku='KIYO-DEMO-'.$slug;
            if(wc_get_product_id_by_sku($sku)) continue;
            $product=new WC_Product_Simple();
            $product->set_name(is_rtl()?$ar:$en);
            $product->set_description(is_rtl()?'منتج تجريبي. السعر والمحتوى للمراجعة.':'Demo product. Price and content are for review.');
            $product->set_sku($sku);
            $product->set_status('draft');
            $product->set_regular_price((string)$price);
            if($sale){
                $product->set_sale_price((string)$sale);
                $product->set_category_ids([(int)$term['term_id']]);
            }
            $product->save();
        }
        WP_CLI::success('Draft demo catalog created.');
    });
}
