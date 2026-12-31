<?php
defined('ABSPATH') || exit;

/** Starter copy from the handoff. Replace draft markers with approved policy text in WordPress. */
function kiyo_policy_starter(string $key): array {
    $policies = [
        'returns-exchange-policy' => [
            ['We want you to be happy with your order. If anything is wrong, talk to us and we\'ll sort it out together.', 'عايزينك تكون راضي عن طلبك. لو في أي مشكلة، كلّمنا ونحلّها معاك.'],
            [
                ['From delivery to request a return or exchange', 'من استلام الطلب للاسترجاع أو الاستبدال', '14 days', '14 يوم'],
                ['To report a damaged or incorrect item', 'للإبلاغ عن منتج تالف أو غلط', '72 hours', '72 ساعة'],
                ['Unused and in its original condition', 'وغير مستخدم وفي حالته الأصلية', 'Sealed', 'مقفول'],
            ],
            [
                ['Returns & Exchanges', 'الاسترجاع والاستبدال', [
                    'We accept returns or exchanges within 14 days of receiving your order, provided the product is unused, sealed, and in its original condition.',
                    'Because of the nature of the products, cleaning products that have been opened or used can\'t be returned or exchanged, unless they arrived damaged or defective.',
                ], [
                    'بنقبل الاسترجاع أو الاستبدال خلال 14 يوم من استلام الطلب، بشرط إن المنتج غير مستخدم، ومقفول، وفي حالته الأصلية.',
                    'بسبب طبيعة المنتجات، منتجات التنظيف اللي اتفتحت أو اتستخدمت مش بتتسترجع ولا بتتبدّل، إلا لو وصلتلك تالفة أو فيها عيب.',
                ]],
                ['Damaged or wrong item', 'منتج تالف أو غلط', [
                    'If you receive a damaged or defective product, or not what you ordered, talk to us within 72 hours of receiving it and send us photos or a video of the problem. We\'ll arrange a suitable exchange or refund with you.',
                    'Your rights under Egyptian consumer protection law still apply.',
                ], [
                    'لو استلمت منتج تالف، أو فيه عيب، أو مش اللي طلبته، كلّمنا خلال 72 ساعة من الاستلام وابعتلنا صور أو فيديو للمشكلة. هنرتّب معاك استبدال أو استرداد مناسب.',
                    'حقوقك في قانون حماية المستهلك المصري محفوظة في كل الأحوال.',
                ]],
                ['Refunds', 'الاسترداد', [
                    'Once we receive, review and approve the return, we’ll refund the amount due to your original payment method. For cash on delivery, we’ll agree on a refund method with you.',
                    'Delivery fees are generally nonrefundable, and you may pay return shipping depending on the reason for the return.',
                ], [
                    'بعد ما نستلم المرتجع ونراجعه ونوافق عليه، بنرجّع المبلغ المستحق بنفس طريقة الدفع. لو الدفع كان كاش عند الاستلام، هنتفق معاك على طريقة الاسترداد.',
                    'مصاريف الشحن غالبًا مش بتتسترد، وممكن تتحمّل مصاريف شحن المرتجع حسب سبب الإرجاع.',
                ]],
                ['How do I request a return?', 'إزاي تطلب استرجاع؟',
                    'Contact our team with your order number, the item you want to return, the reason for the return, and photos or a video if there’s a problem.',
                    'كلّم فريقنا وابعت رقم الطلب، والمنتج اللي عايز ترجّعه، وسبب الإرجاع، وصور أو فيديو لو في مشكلة.',
                    [
                        ['Contact us', 'كلّمنا'],
                        ['Send the order details', 'ابعت تفاصيل الطلب'],
                        ['Return the item as agreed', 'رجّع المنتج زي ما هنتفق'],
                        ['Exchange or refund after review and approval', 'استبدال أو استرداد بعد المراجعة والموافقة'],
                    ],
                ],
            ],
        ],
        'privacy-policy' => [
            ['Your privacy matters to us. Here we explain what information we collect, why, and how we use it.', 'خصوصيتك مهمة عندنا. هنا بنقولك إيه البيانات اللي بنجمعها، وليه، وبنعمل بيها إيه.'],
            [
                ['We collect the information we need to deliver your order and help you.', 'بنجمع اللي محتاجينه علشان نوصّل طلبك ونخدمك، ومش أكتر.'],
                ['We share only the necessary information with the courier and other parties who help fulfill your order.', 'بنشارك بياناتك مع شركة الشحن وباقي الأطراف الضرورية بالقدر اللازم بس.'],
                ['You can ask to access or correct your data, or withdraw your consent at any time.', 'تقدر تطلب تشوف بياناتك أو تصحّحها أو تسحب موافقتك في أي وقت.'],
                ['If you have a question about your data, get in touch.', 'أي سؤال عن بياناتك، كلّمنا.'],
            ],
            [
                ['Who are we?', 'مين إحنا؟',
                    ['KIYO is an Egyptian shoe care brand. We’re responsible for the data collected on our website, kiyoeg.com.', '[Legal company name, address and privacy email.]'],
                    ['KIYO ماركة مصرية للعناية بالكوتشي، وموقعنا kiyoeg.com. إحنا المسؤولين عن بياناتك اللي بتتجمع على الموقع.', '[الاسم القانوني للشركة · العنوان · بريد الخصوصية]'],
                ],
                ['Information we collect', 'البيانات اللي بنجمعها',
                    'We collect the information you enter and basic information about how you use the site:',
                    'بنجمع البيانات اللي بتدخلها بنفسك، وبيانات بسيطة عن استخدامك للموقع:',
                    'bullets' => [
                        ['Order information: name, mobile number, address and email if you provide it.', 'بيانات الطلب: الاسم، رقم الموبايل، العنوان، والبريد الإلكتروني لو دخلته.'],
                        ['Order details: products and payment method.', 'تفاصيل الطلب: المنتجات وطريقة الدفع.'],
                        ['Messages you send us on WhatsApp or social media.', 'رسائلك لينا على واتساب أو السوشيال ميديا.'],
                        ['Usage data: your device, browser and pages you visit, collected through cookies.', 'بيانات الاستخدام: نوع الجهاز والمتصفح والصفحات اللي بتزورها، عن طريق الكوكيز.'],
                    ],
                ],
                ['How we use it', 'بنستخدمها في إيه؟', '', '',
                    'bullets' => [
                        ['To fulfill and deliver your order.', 'تنفيذ طلبك وتوصيله.'],
                        ['To contact you about your order, delivery or return.', 'التواصل معاك بخصوص الطلب والشحن والاسترجاع.'],
                        ['To answer questions and provide customer support.', 'الرد على أسئلتك وخدمة العملاء.'],
                        ['To improve our website and products.', 'تحسين الموقع والمنتجات.'],
                        ['[Confirm advertising and analytics tools, including Meta Pixel, TikTok Pixel and Google Analytics where applicable.]', '[الإعلانات والتحليلات: Meta Pixel / TikTok Pixel / Google Analytics لو بنستخدمهم. تأكيد]'],
                    ],
                ],
                ['Who we share data with', 'بنشارك بياناتك مع مين؟',
                    'We share only the information needed by the parties who help us serve you:',
                    'بنشارك البيانات اللازمة بس مع الأطراف اللي بتساعدنا نخدمك:',
                    'bullets' => [
                        ['The courier receives your name, address and mobile number to deliver the order.', 'شركة الشحن: الاسم والعنوان ورقم الموبايل علشان توصّل الطلب.'],
                        ['Website, payment and analytics providers. [Confirm provider names.]', 'مزوّدي الموقع والدفع والتحليلات. [تأكيد الأسماء]'],
                    ],
                    'after' => ['We don’t sell your data. [Confirm.]', 'مش بنبيع بياناتك لأي طرف. [تأكيد]'],
                ],
                ['Cookies', 'الكوكيز', 'We use cookies to make the cart work and understand how people use the site. You can turn them off in your browser settings, though some parts of the site may stop working properly.', 'الموقع بيستخدم كوكيز علشان السلة تشتغل وعلشان نفهم الموقع بيتستخدم إزاي. تقدر تقفلها من إعدادات المتصفح، بس ممكن بعض أجزاء الموقع ما تشتغلش صح.'],
                ['Data protection and retention', 'بنحمي بياناتك ونحتفظ بيها قد إيه؟', 'We take reasonable steps to protect your data and keep it as long as needed to fulfill your order, provide after-sales service and meet our legal obligations. [Confirm retention period.]', 'بنتخذ إجراءات معقولة لحماية بياناتك. وبنحتفظ بيها للمدة اللازمة لتنفيذ الطلب وخدمة ما بعد البيع والالتزامات القانونية. [المدة: تأكيد]'],
                ['Your rights', 'حقوقك',
                    'Under Egypt’s Personal Data Protection Law No. 151 of 2020, you can:',
                    'وفقًا لقانون حماية البيانات الشخصية رقم 151 لسنة 2020، من حقك:',
                    'bullets' => [
                        ['Find out what data we hold about you and access it.', 'تعرف إيه بياناتك اللي عندنا وتطّلع عليها.'],
                        ['Correct inaccurate data.', 'تصحّح أي بيانات غلط.'],
                        ['Withdraw your consent to the use of your data.', 'تسحب موافقتك على استخدام بياناتك.'],
                        ['Object to the use of your data or request its deletion.', 'تعترض على استخدام بياناتك، أو تطلب مسحها.'],
                    ],
                    'after' => ['Contact us at [privacy email] and we’ll get back to you. [Confirm the response period.]', 'كلّمنا على [بريد الخصوصية] ونرد عليك في أقرب وقت. [المدة: تأكيد قانوني]'],
                ],
                ['Children', 'الأطفال', 'The site is not intended for children. Orders for anyone under [18] require consent from a parent or guardian.', 'الموقع مش موجّه للأطفال. لو الطلب هيتعمل لحد أقل من [18] سنة، لازم يكون بموافقة ولي الأمر.'],
                ['Policy updates', 'تحديث السياسة', 'We may update this policy from time to time. We’ll show the latest update date above. If you have a question, use the contact button below.', 'ممكن نحدّث السياسة دي من وقت للتاني، وهنكتب تاريخ آخر تحديث فوق. لو عندك سؤال، استخدم زر التواصل تحت.'],
            ],
        ],
        'terms' => [
            ['These terms govern using the KIYO website and buying from it. Read them before you order.', 'دي الشروط اللي بتحكم استخدامك لموقع KIYO وشرائك منه. اقراها قبل ما تطلب.'],
            [
                ['Prices are in Egyptian pounds. Payment is currently by cash on delivery.', 'الأسعار بالجنيه المصري، والدفع حاليًا عند الاستلام.'],
                ['See the shipping and returns policies for full details.', 'الشحن والاسترجاع ليهم صفحات مخصوصة بتوضّح كل التفاصيل.'],
                ['Follow the product instructions and test on a small, hidden area first.', 'المنتجات بتتستخدم حسب التعليمات، وبعد تجربة على مكان صغير مش ظاهر.'],
                ['If you have any questions, get in touch.', 'أي سؤال، كلّمنا.'],
            ],
            [
                ['About the website', 'عن الموقع', [
                    'KIYO is an Egyptian shoe care brand. By using kiyoeg.com or placing an order, you agree to these terms.',
                    '[Legal company name · commercial registration · address]',
                ], [
                    'KIYO ماركة مصرية للعناية بالكوتشي، وموقعنا kiyoeg.com. باستخدامك للموقع أو طلبك منه، إنت بتوافق على الشروط دي.',
                    '[الاسم القانوني للشركة · السجل التجاري · العنوان]',
                ]],
                ['Products and prices', 'المنتجات والأسعار', [
                    'Prices are in Egyptian pounds. We aim to show accurate descriptions and photos, though images and colors may differ slightly from the actual product.',
                    'We may change prices and offers. The price at the time we confirm your order applies.',
                ], [
                    'الأسعار بالجنيه المصري. بنحاول نعرض وصف وصور دقيقة، لكن الصور والألوان ممكن تختلف شوية عن الواقع.',
                    'ممكن نغيّر الأسعار والعروض، لكن السعر اللي بيتطبّق هو السعر وقت تأكيد طلبك.',
                ]],
                ['Orders', 'الطلب', 'Your order is confirmed when we contact you or send confirmation. We may decline or cancel it if there is a pricing or stock error or if information is missing. We’ll let you know.', 'الطلب بيتأكد لما نتواصل معاك أو نبعتلك تأكيد. ممكن نرفض أو نلغي طلب لو في خطأ في السعر أو المخزون أو لو البيانات ناقصة، وهنبلّغك.'],
                ['Payment', 'الدفع', 'Payment is currently by cash on delivery. Pay the amount shown on your order to the courier.', 'الدفع حاليًا عند الاستلام، بتدفع المبلغ المكتوب في الطلب للمندوب.'],
                ['Shipping and returns', 'الشحن والاسترجاع', 'Our Shipping & Delivery policy covers delivery times and fees. Our Returns & Exchanges policy covers returns, exchanges and refunds. Both policies form part of these terms.', 'مواعيد الشحن ومصاريفه بتتوضّح في صفحة الشحن والتوصيل. والاسترجاع والاستبدال والاسترداد بتتوضّح في صفحة الاسترجاع والاستبدال. الصفحتين جزء من الشروط دي.'],
                ['Using the products', 'استخدام المنتجات',
                    'KIYO products are for personal use on sneakers. Follow the instructions on the packaging and in the care guide.',
                    'منتجات KIYO للاستخدام الشخصي على الكوتشي، حسب التعليمات على العبوة وفي صفحة خطوات الاستخدام.',
                    'bullets' => [
                        ['Test on a small, hidden area first.', 'جرّب على مكان صغير مش ظاهر قبل ما تبدأ.'],
                        ['For suede and nubuck, test on a small, hidden area first. Results vary by material.', 'الشمواه والنوبوك: ننصح بتجربة المنتج على جزء صغير غير واضح في الأول، لأن النتيجة بتختلف من خامة لأخرى.'],
                        ['Do not swallow. Avoid contact with eyes. Keep out of reach of children.', 'مش للبلع. تجنّب العينين. بعيد عن متناول الأطفال.'],
                    ],
                ],
                ['Responsibility', 'المسؤولية', 'We are responsible for product quality as required by law. We are not responsible for damage caused by use contrary to the instructions. Your statutory consumer rights still apply.', 'إحنا مسؤولين عن جودة المنتجات حسب القانون. ومش مسؤولين عن ضرر ناتج عن استخدام مخالف للتعليمات. وده مش بيلغي حقوقك القانونية كمستهلك.'],
                ['Intellectual property', 'الملكية الفكرية', 'The KIYO name, logo, images and text belong to KIYO. You need written permission to use them.', 'اسم KIYO والشعار والصور والنصوص ملك KIYO، ومينفعش تستخدمها من غير إذن مكتوب.'],
                ['Privacy', 'الخصوصية', 'We handle your data under our Privacy Policy, which forms part of these terms.', 'بنتعامل مع بياناتك حسب سياسة الخصوصية، وهي كمان جزء من الشروط دي.'],
                ['Applicable law', 'القانون الواجب التطبيق', 'These terms are governed by Egyptian law. [Confirm court jurisdiction.]', 'الشروط دي بتخضع للقانون المصري. [اختصاص المحاكم: تأكيد قانوني]'],
                ['Updates and contact', 'تعديل الشروط والتواصل', 'We may update these terms from time to time. The version published on the website applies. If you have questions, use the contact button below.', 'ممكن نعدّل الشروط دي من وقت للتاني، والنسخة المنشورة على الموقع هي المعمول بيها. لو عندك سؤال، استخدم زر التواصل تحت.'],
            ],
        ],
    ];

    return $key === 'shipping-policy' ? kiyo_shipping_policy_copy() : ($policies[$key] ?? []);
}

function kiyo_shipping_policy_copy(): array {
    $rates = class_exists('WooCommerce') ? kiyo_store_shipping_rates() : [];
    $standard = $rates ? wc_format_localized_price($rates['egypt']) : '';
    $alexandria = $rates ? wc_format_localized_price($rates['alexandria']) : '';
    $fee_en = $rates ? "Shipping to Alexandria costs EGP $alexandria. Shipping to other governorates costs EGP $standard. " : '';
    $fee_ar = $rates
        ? "مصاريف الشحن $standard جنيه، و$alexandria جنيه للإسكندرية، وبتظهر قبل ما تأكّد الطلب."
        : 'مصاريف الشحن بتتحسب حسب عنوان التوصيل وبتظهر قبل ما تأكّد الطلب.';

    return [
        ['Fast, reliable delivery is part of the experience. And clean shoes shouldn\'t have to wait.', 'التوصيل السريع والموثوق جزء من التجربة. وكوتشي نضيف مينفعش يستنى.'],
        [
            ['Cairo, Giza and Alexandria', 'القاهرة والجيزة والإسكندرية (أيام عمل)', '2–5 business days', '2–5 أيام'],
            ['Other governorates', 'باقي المحافظات (أيام عمل)', '2–7 business days', '2–7 أيام'],
            $rates
                ? ["EGP $alexandria for Alexandria, EGP $standard elsewhere", "الشحن، و$alexandria جنيه للإسكندرية", 'Shipping fees', "$standard جنيه"]
                : ['Shown at checkout', 'بتظهر قبل تأكيد الطلب', 'Shipping fees', 'مصاريف الشحن'],
        ],
        [
            ['Delivery times', 'مواعيد التوصيل', 'Estimated delivery takes 2–5 business days in Cairo, Giza and Alexandria, and 2–7 business days in other governorates.', [
                'القاهرة والجيزة والإسكندرية: من 2 لـ 5 أيام عمل.',
                'باقي المحافظات: من 2 لـ 7 أيام عمل.',
                'دي أقصى مدة متوقعة، وطلبك ممكن يوصل أسرع.',
            ]],
            ['Shipping fees', 'مصاريف الشحن', $fee_en . 'Enter your delivery address at checkout to see the shipping fee before you confirm your order. Cash on delivery is shown at checkout when available.', [
                $fee_ar . ' بنحاول نخلّي تكلفة التوصيل أقل ما يمكن.',
                'لو الدفع عند الاستلام متاح لطلبك، هتلاقيه ضمن طرق الدفع.',
            ]],
            ['Order updates', 'تحديثات الطلب', 'Once your order is confirmed and shipped, you may receive a message with an order update or tracking details, so you can follow your shipment.', 'بعد ما طلبك يتأكد ويتشحن، ممكن توصلك رسالة بتحديث الطلب أو بيانات التتبّع، علشان تتابع شحنتك.'],
            ["If delivery doesn't happen", 'لو التوصيل ماتمّش', 'If the courier cannot reach you, they may call or make another delivery attempt. If you need help, contact us with your order number.', 'لو مندوب الشحن ماقدرش يوصلّك، ممكن يحاول تاني أو يتصل بيك علشان تتفقوا على وقت مناسب.'],
        ],
    ];
}

function kiyo_policy_key(WP_Post $post): string {
    foreach (kiyo_content_policy_definitions() as $key => $labels) {
        $base = kiyo_content_find_policy_page($key);
        if ($base && ($base->ID === $post->ID || kiyo_localized_page_link($base->ID, true) === get_preview_post_link($post) || kiyo_localized_page_link($base->ID) === get_permalink($post))) {
            return $key;
        }
    }

    return '';
}

function kiyo_policy_starter_content(array $sections): string {
    $content = '';
    foreach ($sections as $section) {
        [$title, $title_ar, $body, $body_ar] = $section;
        $content .= '<h2>' . esc_html(kiyo_text($title, $title_ar)) . '</h2>';
        foreach ((array) kiyo_text($body, $body_ar) as $paragraph) {
            if ($paragraph !== '') {
                $content .= '<p>' . esc_html($paragraph) . '</p>';
            }
        }
        if (!empty($section['bullets'])) {
            $content .= '<ul>';
            foreach ($section['bullets'] as $bullet) {
                $content .= '<li>' . esc_html(kiyo_text(...$bullet)) . '</li>';
            }
            $content .= '</ul>';
        }
        if (!empty($section['after'])) {
            $content .= '<p>' . esc_html(kiyo_text(...$section['after'])) . '</p>';
        }
        if (!empty($section[4])) {
            $content .= '<ol class="kiyo-policy-steps">';
            foreach ($section[4] as $step) {
                $content .= '<li>' . esc_html(kiyo_text(...$step)) . '</li>';
            }
            $content .= '</ol>';
        }
    }

    return $content;
}
