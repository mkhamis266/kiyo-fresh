<?php
defined('ABSPATH') || exit;

function kiyo_store_product_copy($key) {
    $plus = in_array($key, ['kit-fresh', 'kit-complete'], true);
    $kit = $key === 'kit' || $plus;
    $clean = ['KIYO Clean foam', 'فوم كيو كلين'];
    $guide = ['See the cleaning steps for each material', 'شوف خطوات تنظيف كل خامة'];
    $entries = [
        'foam' => [
            'slug' => 'foam-cleaner',
            'name' => $clean,
            'eyebrow' => ['FOAM CLEANER · 150 ML', 'فوم تنظيف · 150 مل'],
            'description' => ['Ready-to-use shoe cleaning foam, 150 ml. Spray. Agitate. Wipe.', 'فوم تنظيف جاهز للكوتشي، 150 مل. رشّ. حرّك. امسح.'],
            'faq' => [
                [['What materials does KIYO Clean foam clean?', 'فوم كيو كلين بينضّف أنهي خامات؟'], ['11 materials: canvas, cotton, mesh, nylon, Flyknit, leather, faux leather, EVA foam, rubber, cork, and white soles. Suede and nubuck: we recommend testing on a small hidden spot first, because results vary from one material to another.', '11 خامة: قماش، قطن، شبك، نايلون، فلاي نيت، جلد، جلد صناعي، إيفا فوم، مطاط، فلين، ونعل أبيض. الشمواه والنوبوك: بننصح تجرّب على جزء صغير غير واضح في الأول، لأن النتيجة بتختلف من خامة لأخرى.']],
                [['How do I clean the laces?', 'أنضّف الأربطة إزاي؟'], ['Soak them in water with a little foam, brush them gently, wash, and leave them to air-dry.', 'انقعها في مية فيها شوية فوم، وحرّكها برفق، واغسلها وسيبها تنشف في الهوا.']],
                [['Does KIYO Clean foam remove sole yellowing?', 'فوم كيو كلين بيشيل اصفرار النعل؟'], ['It removes dirt and stains from the surface. Yellowing caused by dirt and stains gets cleaned, but yellowing caused by oxidation over time is not removed by KIYO Clean foam.', 'بيشيل التراب والبقع من السطح. الاصفرار الناتج عن التراب والبقع بيتنضّف، أما الناتج عن الأكسدة مع الوقت فمش بيتشال بفوم كيو كلين.']],
                [['Should I test first?', 'أجرّب الأول؟'], ['Yes. Try a small hidden spot before you start.', 'أيوه. جرّب على مكان صغير مش ظاهر قبل ما تبدأ.']],
            ],
        ],
        'brush' => [
            'slug' => 'cleaning-brush',
            'name' => ['Shoe Cleaning Brush', 'فرشة تنظيف الكوتشي'],
            'eyebrow' => ['CLEANING BRUSH', 'فرشة التنظيف'],
            'description' => ['Gently work the foam over the area you are cleaning, including harder-to-reach spots.', 'حرّك الفوم برفق على المكان اللي بتنضفه، حتى في الأماكن الضيقة.'],
            'details' => ['Use light pressure and follow the directions for the shoe material.', 'استخدم ضغط خفيف واتبع خطوات خامة الكوتشي.'],
            'faq' => [
                [['Can I use it on its own?', 'أقدر أستخدمها لوحدها؟'], ['Shoe Cleaning Brush works with KIYO Clean foam. Core Kit has the foam, brush and microfiber towel in one box.', 'فرشة تنظيف الكوتشي بتشتغل مع فوم كيو كلين. الكيت فيه فوم كيو كلين وفرشة تنظيف الكوتشي وفوطة ميكروفايبر في علبة واحدة.']],
                [['Which materials does it work on?', 'تنفع على أنهي خامات؟'], ['It works with KIYO Clean foam on the 11 materials listed on the steps page. Follow the instructions and warnings for your material.', 'بتشتغل مع فوم كيو كلين على الخامات الـ 11 المذكورة في صفحة الخطوات. اتبع الخطوات والتحذيرات الخاصة بخامة كوتشك.']],
                [['Should I brush hard?', 'أحرّك الفرشة بقوة؟'], ['No. Small motions and light pressure.', 'لأ. حركات صغيرة وضغط خفيف.']],
            ],
        ],
        'towel' => [
            'slug' => 'microfiber-towel',
            'name' => ['Microfiber Towel', 'فوطة ميكروفايبر'],
            'eyebrow' => ['MICROFIBER TOWEL', 'فوطة ميكروفايبر'],
            'description' => ['A microfiber towel for the wiping step after you work the foam over the shoe.', 'فوطة ميكروفايبر لخطوة المسح بعد ما تحرّك الفوم على الكوتشي.'],
            'details' => ['Use a clean area of the towel for each wipe and follow the directions for your material.', 'استخدم جزء نضيف من الفوطة مع كل مسحة واتبع خطوات خامة كوتشك.'],
            'faq' => [
                [['Can I use it on its own?', 'أقدر أستخدمها لوحدها؟'], ['Yes. The steps rely on KIYO Clean foam and the Shoe Cleaning Brush, so the kit is the easier start.', 'أيوه. بس الخطوات بتعتمد على فوم كيو كلين وفرشة تنظيف الكوتشي، فالكيت أسهل بداية.']],
                [['Can I use a regular towel instead?', 'أستخدم فوطة عادية بدلها؟'], ['This microfiber towel is the one the steps are built around.', 'فوطة الميكروفايبر دي هي اللي بتتحسب في الخطوات.']],
                [['Can I clean the laces with it?', 'أنضّف بيها الأربطة؟'], ['Laces are cleaned by soaking, brushing and washing. See the laces section on the steps page.', 'الأربطة بتتنضّف بالنقع والتحريك والغسل. شوف قسم الأربطة في صفحة الخطوات.']],
            ],
        ],
        'kit' => [
            'slug' => 'core-kit',
            'name' => ['Core Kit', 'كيت كور'],
            'eyebrow' => ['FOAM + BRUSH + TOWEL', 'فوم + فرشة + فوطة'],
            'description' => ['A shoe cleaning kit with 150 ml KIYO Clean foam, a Shoe Cleaning Brush and a microfiber towel.', 'كيت تنظيف كوتشي فيه فوم كيو كلين 150 مل، وفرشة تنظيف الكوتشي، وفوطة ميكروفايبر.'],
            'faq' => [
                [['What comes in the box?', 'إيه اللي جوه العلبة؟'], ['150 ml KIYO Clean foam, a Shoe Cleaning Brush and a microfiber towel.', 'فوم كيو كلين 150 مل، وفرشة تنظيف الكوتشي، وفوطة ميكروفايبر.']],
                [['What is the difference between the three kits?', 'إيه الفرق بين الكيتات التلاتة؟'], ['Core Fresh adds KIYO Fresh spray; Core Complete adds KIYO Fresh spray and KIYO Shield liquid.', 'كيت كور فريش فيه كمان سبراي كيو فريش، وكيت كور كامل فيه سبراي كيو فريش وسائل كيو شيلد.']],
            ],
        ],
        'protection' => [
            'slug' => 'shoe-protector',
            'name' => ['KIYO Shield liquid', 'سائل كيو شيلد'],
            'eyebrow' => ['KIYO SHIELD · 30 ML', 'كيو شيلد · 30 مل'],
            'description' => ['KIYO Shield liquid, 30 ml, helps repel water and reduce dirt adhesion.', 'سائل كيو شيلد 30 مل، بيساعد على صدّ المية وتقليل التصاق التراب.'],
        ],
        'fresh' => [
            'slug' => 'fresh-spray',
            'name' => ['KIYO Fresh spray', 'سبراي كيو فريش'],
            'eyebrow' => ['KIYO FRESH · 100 ML', 'كيو فريش · 100 مل'],
            'description' => ['KIYO Fresh spray, 100 ml, for the inside of shoes to help reduce odor and leave a fresh feeling.', 'سبراي كيو فريش 100 مل، بيترش جوه الكوتشي، بيساعد على تقليل الريحة ويسيب إحساس بالانتعاش.'],
            'details' => ['Follow the approved warnings and directions on the bottle.', 'اتبع تعليمات الاستخدام والتحذيرات المعتمدة على العبوة.'],
            'faq' => [
                [['Where do I spray it?', 'بيترش فين؟'], ['Inside the shoe, on the lining and the insole.', 'جوه الكوتشي، على البطانة والنعل الداخلي.']],
                [['Does it remove odor completely?', 'بيمنع الريحة خالص؟'], ['It helps reduce odor and leaves a fresh scent. If your shoes need cleaning, clean them first and then spray.', 'بيساعد على تقليل الريحة وبيسيب ريحة منعشة. ولو الكوتشي محتاج تنضيف، نضّفه الأول وبعدها رشّ.']],
                [['When do I spray it?', 'أرشّه إمتى؟'], ['After you take your shoes off. Let them dry before the next wear.', 'بعد ما تقلع الكوتشي، وسيبه يجف قبل المرة الجاية.']],
                [['Can I spray it while wearing the shoes?', 'أرشّه وأنا لابس الكوتشي؟'], ['Spray inside the shoe after taking it off, and let it dry before you put it on.', 'رشّ جوه الكوتشي وهو مقلوع، وسيبه يجف قبل ما تلبسه.']],
            ],
        ],
        'kit-fresh' => [
            'slug' => 'core-fresh-kit',
            'name' => ['Core Fresh Kit', 'كيت كور فريش'],
            'eyebrow' => ['FOAM + BRUSH + TOWEL + FRESH', 'فوم + فرشة + فوطة + سبراي'],
            'description' => ['Core Kit with 150 ml KIYO Clean foam, Shoe Cleaning Brush, Microfiber Towel and 100 ml KIYO Fresh spray.', 'كيت كور (فوم كيو كلين 150 مل، فرشة تنظيف الكوتشي وفوطة ميكروفايبر) ومعاه سبراي كيو فريش 100 مل.'],
        ],
        'kit-complete' => [
            'slug' => 'core-complete-kit',
            'name' => ['Core Complete Kit', 'كيت كور كامل'],
            'eyebrow' => ['FOAM + BRUSH + TOWEL + SHIELD + FRESH', 'فوم + فرشة + فوطة + حماية + سبراي'],
            'description' => ['Core Kit with 150 ml KIYO Clean foam, Shoe Cleaning Brush, Microfiber Towel, 30 ml KIYO Shield liquid and 100 ml KIYO Fresh spray.', 'كيت كور (فوم كيو كلين 150 مل، فرشة تنظيف الكوتشي وفوطة ميكروفايبر) ومعاه سائل كيو شيلد 30 مل وسبراي كيو فريش 100 مل.'],
        ],
    ];
    $entry = $entries[$key] ?? [];
    if (!$entry) {
        return [];
    }
    $entry['guide'] = $guide;
    if (in_array($key, ['brush', 'towel'], true)) {
        $entry['materials'] = [
            'Use with KIYO Clean foam on the materials listed in the cleaning guide. Follow the directions for your shoe material.',
            'استخدمها مع فوم كيو كلين على الخامات المذكورة في دليل التنظيف، واتبع خطوات خامة كوتشك.',
        ];
    }
    $entry['tagline'] = [
        'foam' => ['Spray. Brush. Wipe.', 'رشّ. حرّك. امسح.'],
        'brush' => ['Brush in small motions.', 'حرّك الفرشة بحركات صغيرة.'],
        'towel' => ['Wipe at the end.', 'امسح في الآخر.'],
        'kit' => ['Everything you need for cleaning.', 'كل اللي محتاجه للتنظيف.'],
        'protection' => ['Protection from water and dirt.', 'حماية من المية والتراب.'],
        'fresh' => ['A fresh scent inside your shoes.', 'ريحة منعشة جوه كوتشك.'],
        'kit-fresh' => ['Clean. Keep it fresh.', 'نضّف. وخلّيه منعش.'],
        'kit-complete' => ['Clean. Protect. Keep it fresh.', 'نضّف. واحمي. وخلّيه منعش.'],
    ][$key];
    $entry['summary'] = [
        'foam' => ['A ready-to-use cleaning foam, no preparation.', 'فوم تنظيف جاهز للاستخدام، من غير تحضير.'],
        'brush' => ['A brush for moving the foam gently over your shoes, even in tight spots. Works with KIYO Clean foam.', 'فرشة لتحريك الفوم على الكوتشي برفق، حتى في الأماكن الضيقة. بتشتغل مع فوم كيو كلين.'],
        'towel' => ['A microfiber towel for the final wipe, after the foam and brushing.', 'فوطة ميكروفايبر للمسح في الآخر، بعد الفوم والتحريك.'],
        'kit' => ['A shoe cleaning kit: 150 ml KIYO Clean foam, a shoe cleaning brush and a microfiber towel in one box.', 'كيت تنظيف كوتشي: فوم كيو كلين 150 مل، وفرشة تنظيف الكوتشي، وفوطة ميكروفايبر في علبة واحدة.'],
        'protection' => ['A spray that helps repel water and reduce dirt sticking, so your shoes are easier to care for.', 'سبراي بيساعد على صدّ المية وتقليل التصاق التراب، علشان كوتشك يبقى أسهل في العناية.'],
        'fresh' => ['A spray for the inside of your shoes. It helps reduce odor and leaves them feeling fresh.', 'سبراي بيترش جوه الكوتشي، بيساعد على تقليل الريحة ويسيب إحساس بالانتعاش.'],
        'kit-fresh' => ['A shoe cleaning kit: KIYO Clean foam, shoe cleaning brush and microfiber towel, plus KIYO Fresh spray 100 ml.', 'كيت تنظيف للكوتشي: فوم كيو كلين وفرشة تنظيف الكوتشي وفوطة ميكروفايبر، ومعاهم سبراي كيو فريش 100 مل.'],
        'kit-complete' => ['A complete shoe care kit: KIYO Clean foam, shoe cleaning brush and microfiber towel, plus KIYO Shield liquid 30 ml and KIYO Fresh spray 100 ml.', 'كيت كامل للكوتشي: فوم كيو كلين وفرشة تنظيف الكوتشي وفوطة ميكروفايبر، ومعاهم سائل كيو شيلد 30 مل وسبراي كيو فريش 100 مل.'],
    ][$key];
    if ($plus) {
        $entry['faq'] = [
            [['What is the difference between the three kits?', 'إيه الفرق بين الكيتات التلاتة؟'], ['Core includes foam, brush and towel. Core Fresh adds Fresh spray. Core Complete adds Fresh spray and Shield liquid.', 'كيت كور فيه الفوم والفرشة والفوطة، وكور فريش بيضيف سبراي كيو فريش، وكور كامل بيضيف السبراي وسائل كيو شيلد.']],
            [['How should I use KIYO Shield liquid?', 'أستخدم سائل كيو شيلد إزاي؟'], ['Follow the Shield bottle instructions: clean with water without KIYO Clean foam before spraying; let dry completely.', 'اتبع تعليمات عبوة سائل كيو شيلد: نضّف بالمية من غير فوم كيو كلين قبل الرشّ وسيبه ينشف تمامًا.']],
            [['Will KIYO Shield liquid change the color or texture?', 'سائل كيو شيلد بيغيّر اللون أو الملمس؟'], ['No. Test on a hidden area first.', 'لأ. جرّب على جزء مخفي الأول.']],
            [['Can I return the kit?', 'ينفع أرجّع الكيت؟'], ['See our returns and exchanges policy.', 'راجع سياسة الاسترجاع والاستبدال.']],
        ];
    }
    if ($kit || $key === 'foam') {
        $entry['materials'] = [
            'Fabric, cotton, mesh, nylon, Flyknit, leather, synthetic leather, EVA foam, rubber, cork and white soles.',
            'قماش، قطن، شبك، نايلون، فلاي نيت، جلد، جلد صناعي، إيفا فوم، مطاط، فلين، ونعل أبيض.',
        ];
        $entry['details'] = [
            'Follow the instructions on the packaging. Suede and nubuck are currently outside the scope of the foam.',
            'اتبع التعليمات على العبوة. الشمواه والنوبوك خارج نطاق الفوم حاليًا.',
        ];
        $lead = [
            'kit' => ['Everything you need in one box', 'كل اللي محتاجه في علبة واحدة'],
            'kit-fresh' => ['Cleaning and freshness in one box', 'التنظيف والانتعاش في علبة واحدة'],
            'kit-complete' => ['All the products in one box', 'كل المنتجات في علبة واحدة'],
        ][$key] ?? ['Cleans and protects', 'بينضّف وبيحمي'];
        $second = [
            'kit-fresh' => [
                ['A fresh scent inside your shoes', 'ريحة منعشة جوه الكوتشي'],
                $entries['fresh']['description'],
            ],
            'kit-complete' => [
                ['Protection and freshness after cleaning', 'حماية وانتعاش بعد التنظيف'],
                ['KIYO Shield liquid 30 ml helps repel water and reduce dirt sticking, and KIYO Fresh spray 100 ml helps reduce odor.', 'سائل كيو شيلد 30 مل بيساعد على صدّ المية وتقليل التصاق التراب، وسبراي كيو فريش 100 مل بيساعد على تقليل الريحة.'],
            ],
        ][$key] ?? [
            ['Ready from the first spray', 'جاهز من أول رشّة'],
            ['150 ml, with no prep and no mixing. Shake and start.', '150 مل من غير تحضير ولا خلط. رجّ وابدأ.'],
        ];
        $entry['benefits'] = [
            [$lead, $key === 'foam' ? [
                'Not only does it clean; it leaves a temporary protective layer that helps your shoes stay clean longer after cleaning.',
                'مش بس بينضّف؛ بيسيب طبقة حماية مؤقتة بتساعد كوتشيك يفضل نضيف لفترة أطول بعد التنضيف.',
            ] : $entry['description']],
            $second,
            [['11 materials', '11 خامة'], $key === 'foam' ? [
                'Canvas, mesh, leather, EVA, cork, rubber, and more, each with its own steps.',
                'قماش وشبك وجلد وإيفا وفلين ومطاط وغيرهم، وكل خامة ليها خطواتها.',
            ] : $entry['materials']],
        ];
        $entry['steps'] = [['Shake', 'رجّ'], ['Spray', 'رشّ'], ['Brush', 'حرّك'], ['Wipe', 'امسح'], ['Dry', 'نشّف']];
    } elseif ($key === 'protection') {
        $entry['materials'] = ['Mesh, fabric and suede. Test a hidden area first.', 'الشبك والقماش والشمواه. جرّب على جزء مخفي الأول.'];
        $entry['details'] = ['Follow the directions on the bottle. Try the liquid on a hidden area first.', 'اتبع تعليمات العبوة. جرّب السائل على جزء مخفي الأول.'];
        $entry['benefits'] = [
            [['Helps repel water', 'يساعد على صدّ المية'], ['A protective layer on the outer surface of the shoe.', 'طبقة حماية على السطح الخارجي للكوتشي.']],
            [['Reduces dirt sticking', 'يقلّل التصاق التراب'], ['Dirt sticks less, so cleaning is easier.', 'التراب بيلزق أقل، فالتنضيف يبقى أسهل.']],
            [['An even spray', 'رشّة موزّعة'], ['It spreads evenly over the whole shoe.', 'بتتوزّع بالتساوي على الكوتشي كله.']],
        ];
        $entry['steps'] = [
            ['Remove dust and clean with water without KIYO Clean foam before applying KIYO Shield liquid.', 'نضّف الكوتشي كويس من التراب بالمية، من غير فوم كيو كلين، قبل استخدام سائل كيو شيلد.'],
            ['Spray evenly.', 'رشّ بالتساوي.'],
            ['Let the shoes air dry completely.', 'سيبه ينشف تمامًا.'],
        ];
        $entry['faq'] = [
            [['What does it protect against?', 'بيحمي من إيه؟'], ['It helps repel water and reduce dirt adhesion.', 'بيساعد على صدّ المية وتقليل التصاق التراب.']],
            [['How do I use it?', 'أستخدمه إزاي؟'], ['Clean away dust without KIYO Clean foam, spray evenly and let dry completely.', 'نضّف التراب من غير فوم كيو كلين، رشّ بالتساوي وسيبه ينشف تمامًا.']],
            [['Which materials suit it?', 'بيناسب أنهي خامات؟'], ['Mesh, fabric and suede. Test a hidden area first.', 'الشبك والقماش والشمواه، وجرّب على جزء مخفي الأول.']],
            [['Will it change the color or texture?', 'بيغيّر اللون أو الملمس؟'], ['No. Test on a hidden area first.', 'لأ. جرّب على جزء مخفي الأول.']],
            [['When should I reapply?', 'أعيد الرش إمتى؟'], ['Every 4–6 months, depending on conditions.', 'كل 4 لـ 6 شهور حسب الظروف.']],
            [['How many pairs does 30 ml cover?', 'العبوة تكفي كام كوتشي؟'], ['One pair of shoes.', 'زوج كوتشي واحد.']],
        ];
    }
    if ($key === 'fresh') {
        $entry['materials'] = ['Use inside the shoe, on the lining and insole. Follow the directions on the bottle.', 'للاستخدام جوه الكوتشي، على البطانة والنعل الداخلي. اتبع تعليمات العبوة.'];
        $entry['benefits'] = [
            [['A lighter smell', 'ريحة أخف'], ['Helps reduce odor inside the shoe.', 'بيساعد على تقليل الريحة جوه الكوتشي.']],
            [['Fresh after wearing', 'انتعاش بعد اللبس'], ['A spray after you take your shoes off, and they are ready for next time.', 'رشّة بعد ما تقلع الكوتشي، وهو جاهز للمرة الجاية.']],
            [['Easy and quick', 'سهل وسريع'], ['Sprays inside the shoe, with no washing.', 'بيترش جوه الكوتشي من غير غسيل.']],
        ];
    }
    if ($key === 'foam') {
        $entry['faq'][0][2] = 'guide';
        $entry['faq'][1][2] = 'laces';
    } elseif ($key === 'brush') {
        $entry['faq'][1][2] = 'guide';
    } elseif ($key === 'towel') {
        $entry['faq'][2][2] = 'laces';
    } elseif ($plus) {
        $entry['faq'][array_key_last($entry['faq'])][2] = 'returns';
    }
    return $entry;
}

/** Recognize the short default descriptions issued before v1.2.26. */
function kiyo_catalog_previous_description($key): array {
    return [
        'protection' => ['30 ml KIYO Shield liquid.', 'سائل كيو شيلد 30 مل.'],
        'fresh' => ['100 ml KIYO Fresh spray for the inside of shoes.', 'سبراي كيو فريش 100 مل، بيترش جوه الكوتشي.'],
    ][$key] ?? [];
}

function kiyo_catalog_refresh_text($key, $field, string $value): string {
    $value = kiyo_current_product_terms($value);
    if ($key === 'towel' && $field === 'name' && strcasecmp(trim($value), 'Microfiber Towel') === 0) {
        return 'Microfiber Towel';
    }
    if (!in_array($field, ['description', 'short_description'], true)) return $value;
    $old = kiyo_catalog_previous_description($key);
    $index = array_search($value, $old, true);
    if ($index !== false) return kiyo_store_product_copy($key)['description'][$index];
    return $value;
}
