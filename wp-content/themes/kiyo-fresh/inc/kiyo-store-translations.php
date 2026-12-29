<?php
defined('ABSPATH') || exit;

add_action('init', function () {
    if (!class_exists('WooCommerce') || is_admin() || determine_locale() !== 'ar') {
        return;
    }
    $installed = WP_LANG_DIR . '/plugins/woocommerce-ar';
    if (!is_readable($installed . '.mo') && !is_readable($installed . '.l10n.php')) {
        load_textdomain('woocommerce', get_theme_file_path('languages/woocommerce-ar.mo'), 'ar');
    }
}, 1);

add_filter('load_script_translation_file', function ($file, $handle, $domain) {
    if ($domain !== 'woocommerce' || is_admin() || determine_locale() !== 'ar' || is_readable($file)) {
        return $file;
    }
    $name = basename($file);
    if (!preg_match('/^woocommerce-ar-[a-f0-9]{32}\.json$/D', $name)) {
        return $file;
    }
    $bundled = get_theme_file_path('languages/' . $name);
    return is_readable($bundled) ? $bundled : $file;
}, 10, 3);

/** Fills gaps when the official WooCommerce locale is missing a storefront string. */
function kiyo_store_arabic_strings(): array {
    return [
        'Add to cart' => 'أضف إلى السلة',
        'Add to Cart' => 'أضف إلى السلة',
        'Add to cart: “%s”' => 'أضف «%s» إلى السلة',
        'Add to your cart' => 'أضف إلى سلتك',
        'Select options' => 'اختر الخيارات',
        'Select options for “%s”' => 'اختر خيارات «%s»',
        'Choose an option' => 'اختر خيارًا',
        'Read more' => 'اقرأ المزيد',
        'Read more about “%s”' => 'اقرأ المزيد عن «%s»',
        'View cart' => 'عرض السلة',
        'View Cart' => 'عرض السلة',
        'Proceed to checkout' => 'المتابعة لإتمام الطلب',
        'Continue to checkout' => 'المتابعة لإتمام الطلب',
        'Continue shopping' => 'واصل التسوق',
        'Return to shop' => 'العودة إلى المتجر',
        'Shop' => 'المتجر',
        'Products' => 'المنتجات',
        'Product' => 'المنتج',
        'Cart' => 'السلة',
        'Shopping cart' => 'سلة التسوق',
        'Your cart' => 'سلتك',
        'Your cart is currently empty.' => 'سلتك فارغة حاليًا.',
        'Your cart is empty!' => 'سلتك فارغة!',
        'No products in the cart.' => 'لا توجد منتجات في السلة.',
        'Browse store' => 'تصفح المتجر',
        'Cart totals' => 'إجمالي السلة',
        'Update cart' => 'تحديث السلة',
        'Remove' => 'إزالة',
        'Remove %s from cart' => 'أزل «%s» من السلة',
        'Price' => 'السعر',
        'Quantity' => 'الكمية',
        'Subtotal' => 'الإجمالي الفرعي',
        'Total' => 'الإجمالي',
        'Estimated total' => 'الإجمالي التقديري',
        'Coupon code' => 'كود الخصم',
        'Coupon:' => 'كود الخصم:',
        'Apply coupon' => 'تطبيق كود الخصم',
        'Add a coupon' => 'أضف كود خصم',
        'Enter code' => 'أدخل الكود',
        'Apply' => 'تطبيق',
        'Shipping' => 'الشحن',
        'Shipping options' => 'خيارات الشحن',
        'Shipping address' => 'عنوان الشحن',
        'Shipping details' => 'بيانات الشحن',
        'Billing address' => 'عنوان الفاتورة',
        'Billing details' => 'بيانات الفاتورة',
        'Checkout' => 'إتمام الطلب',
        'My account' => 'حسابي',
        'My Account' => 'حسابي',
        'Dashboard' => 'لوحة الحساب',
        'Orders' => 'الطلبات',
        'Downloads' => 'التنزيلات',
        'Addresses' => 'العناوين',
        'Account details' => 'بيانات الحساب',
        'Manage payment methods' => 'إدارة طرق الدفع',
        'Log out' => 'تسجيل الخروج',
        'Login' => 'تسجيل الدخول',
        'Log in' => 'تسجيل الدخول',
        'Register' => 'إنشاء حساب',
        'Username or email address' => 'اسم المستخدم أو البريد الإلكتروني',
        'Password' => 'كلمة المرور',
        'Remember me' => 'تذكرني',
        'Lost your password?' => 'نسيت كلمة المرور؟',
        'First name' => 'الاسم الأول',
        'Last name' => 'اسم العائلة',
        'Company name' => 'اسم الشركة',
        'Country / Region' => 'الدولة / المنطقة',
        'Street address' => 'عنوان الشارع',
        'Address' => 'العنوان',
        'Apartment, suite, etc.' => 'الشقة أو الوحدة',
        'Town / City' => 'المدينة',
        'City' => 'المدينة',
        'State / County' => 'المحافظة',
        'Postcode / ZIP' => 'الرمز البريدي',
        'Phone' => 'رقم الهاتف',
        'Email address' => 'البريد الإلكتروني',
        'Contact information' => 'بيانات التواصل',
        'Additional information' => 'معلومات إضافية',
        'Order notes' => 'ملاحظات الطلب',
        'Add a note to your order' => 'أضف ملاحظة إلى طلبك',
        'Payment options' => 'خيارات الدفع',
        'Payment methods' => 'طرق الدفع',
        'Cash on delivery' => 'الدفع عند الاستلام',
        'Pay with cash upon delivery.' => 'ادفع نقدًا عند استلام طلبك.',
        'Flat rate' => 'رسوم شحن ثابتة',
        'Standard delivery' => 'التوصيل العادي',
        'Free shipping' => 'شحن مجاني',
        'Local pickup' => 'استلام من المتجر',
        'Your order' => 'طلبك',
        'Order summary' => 'ملخص الطلب',
        'Place order' => 'تأكيد الطلب',
        'Place Order' => 'تأكيد الطلب',
        'Order received' => 'تم استلام الطلب',
        'Order details' => 'تفاصيل الطلب',
        'Order number:' => 'رقم الطلب:',
        'Thank you. Your order has been received.' => 'شكرًا لك. تم استلام طلبك.',
        'Description' => 'الوصف',
        'Reviews' => 'التقييمات',
        'Sale!' => 'خصم!',
        'On sale' => 'ضمن العروض',
        'In stock' => 'متوفر',
        'Out of stock' => 'نفدت الكمية',
        'Available on backorder' => 'متاح للطلب المسبق',
        'Clear' => 'مسح الاختيار',
        'Related products' => 'منتجات ذات صلة',
        'You may also like…' => 'قد يعجبك أيضًا…',
        'Default sorting' => 'الترتيب الافتراضي',
        'Sort by popularity' => 'الترتيب حسب الشيوع',
        'Sort by average rating' => 'الترتيب حسب متوسط التقييم',
        'Sort by latest' => 'الترتيب حسب الأحدث',
        'Sort by price: low to high' => 'الترتيب حسب السعر من الأقل للأعلى',
        'Sort by price: high to low' => 'الترتيب حسب السعر من الأعلى للأقل',
        'No products were found matching your selection.' => 'لا توجد منتجات مطابقة لاختيارك.',
        'Showing all %d results' => 'عرض كل النتائج (%d)',
        'Showing the single result' => 'عرض نتيجة واحدة',
        'Showing %1$d–%2$d of %3$d results' => 'عرض %1$d–%2$d من %3$d نتيجة',
        'Coupon code applied successfully.' => 'تم تطبيق كود الخصم بنجاح.',
        'Sorry, this product is unavailable. Please choose a different combination.' => 'هذا الخيار غير متوفر. اختر مجموعة خيارات أخرى.',
        'Please select some product options before adding this product to your cart.' => 'اختر خيارات المنتج قبل إضافته إلى السلة.',
        'Sorry, no products matched your selection. Please choose a different combination.' => 'لا يوجد منتج مطابق. اختر مجموعة خيارات أخرى.',
    ];
}

function kiyo_store_translate_string(string $translation, string $original): string {
    if ($translation !== $original || !is_rtl() || (is_admin() && !wp_doing_ajax())) {
        return $translation;
    }
    static $strings;
    $strings ??= kiyo_store_arabic_strings();
    return $strings[$original] ?? $translation;
}

add_filter('gettext_woocommerce', 'kiyo_store_translate_string', 10, 2);
add_filter('gettext_with_context_woocommerce', 'kiyo_store_translate_string', 10, 2);

add_action('wp_enqueue_scripts', function () {
    if (!class_exists('WooCommerce') || !is_rtl()) {
        return;
    }
    $messages = ['' => ['lang' => 'ar']];
    foreach (kiyo_store_arabic_strings() as $source => $translation) {
        $messages[$source] = [$translation];
    }
    $catalog = wp_json_encode($messages, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    wp_enqueue_script('wp-i18n');
    wp_add_inline_script('wp-i18n', 'wp.i18n.setLocaleData(' . $catalog . ', "woocommerce");');
});

add_filter('woocommerce_currencies', function (array $currencies): array {
    if (is_rtl() && !is_admin() && isset($currencies['EGP'])) {
        $currencies['EGP'] = 'الجنيه المصري';
    }
    return $currencies;
});
add_filter('woocommerce_currency_symbol', function ($symbol, $currency) {
    return $currency === 'EGP' && is_rtl() && !is_admin() ? 'ج.م.' : $symbol;
}, 10, 2);

add_filter('woocommerce_shipping_rate_label', static fn($label) => kiyo_store_translate_string($label, $label));
add_filter('woocommerce_gateway_title', static fn($title) => kiyo_store_translate_string($title, $title));
add_filter('woocommerce_gateway_description', static fn($description) => kiyo_store_translate_string($description, $description));

add_filter('the_title', function ($title, $id) {
    if (is_admin() || !function_exists('wc_get_page_id') || get_post_type($id) !== 'page') {
        return $title;
    }
    foreach (['shop', 'cart', 'checkout', 'myaccount'] as $page) {
        if ((int) $id === wc_get_page_id($page)) {
            return kiyo_store_translate_string($title, $title);
        }
    }
    return $title;
}, 10, 2);
