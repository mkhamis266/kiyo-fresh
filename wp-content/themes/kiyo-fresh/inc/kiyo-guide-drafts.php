<?php

function kiyo_guide_drafts($language) {
    $arabic = $language === 'ar';
    $pick = static function ($en, $ar) use ($arabic) { return $arabic ? $ar : $en; };
    // Review these starting instructions against the final board and product tests.
    // Order: application, agitation, wiping, drying, caution, tip, use a brush.
    $materials = $arabic ? [] : [
        'fabric' => [
            ['Put a little foam on the affected canvas.', 'حط شوية فوم على مكان البقعة في القماش.'],
            ['Use a soft brush in small circles over the mark.', 'حرّك فرشة ناعمة في دواير صغيرة على البقعة.'],
            ['Lift the foam and dirt with a microfiber towel.', 'امسح الفوم والتراب بفوطة ميكروفايبر.'],
            ['Air-dry in the shade.', 'سيب الكوتشي ينشف في الهوا في الضل.'],
            ['Avoid saturating the canvas.', 'بلاش تغرّق القماش.'],
            ['Work on a small area at a time.', 'اشتغل على جزء صغير كل مرة.'], true,
        ],
        'cotton' => [
            ['Start with a small amount of foam on the cotton.', 'ابدأ بكمية صغيرة من الفوم على القطن.'],
            ['Gently loosen dirt with a soft brush.', 'فكّ التراب بفرشة ناعمة ومن غير ضغط.'],
            ['Blot with a clean microfiber towel.', 'اضغط برفق بفوطة ميكروفايبر نضيفة.'],
            ['Leave it to air-dry in a shaded spot.', 'سيبه ينشف في الهوا في مكان ضل.'],
            ['Check for dye transfer on a hidden area first.', 'جرّب على جزء مخفي الأول عشان تتأكد إن اللون ثابت.'],
            ['Use a clean section of the towel as it picks up dirt.', 'استخدم حتة نضيفة من الفوطة لما تتوسخ.'], true,
        ],
        'mesh' => [
            ['Put a little foam on the mesh surface.', 'حط شوية فوم على سطح الشبك.'],
            ['Use a soft brush with light passes over the mesh.', 'عدّي بفرشة ناعمة على الشبك بخفة.'],
            ['Blot the foam with a microfiber towel.', 'شيل الفوم بفوطة ميكروفايبر من غير فرك.'],
            ['Air-dry away from direct sun.', 'سيبه ينشف في الهوا بعيد عن الشمس المباشرة.'],
            ['Avoid pushing foam through the openings.', 'خلي بالك الفوم ما يدخلش جوه فتحات الشبك.'],
            ['Clean along the mesh surface rather than catching the threads.', 'عدّي على سطح الشبك عشان الفرشة ماتشدش الخيوط.'], true,
        ],
        'nylon' => [
            ['Apply a little foam to a microfiber towel first.', 'حط شوية فوم على فوطة ميكروفايبر الأول.'],
            ['Wipe the nylon gently in short strokes.', 'امسح النايلون برفق بحركات قصيرة.'],
            ['Pick up the remaining foam with a clean part of the towel.', 'امسح الفوم الباقي بجزء نضيف من الفوطة.'],
            ['Air-dry indoors or in the shade.', 'سيبه ينشف في الهوا جوه البيت أو في الضل.'],
            ['Avoid scrubbing coated or printed nylon.', 'بلاش تفرك النايلون المطلي أو المطبوع.'],
            ['Take extra care near seams and glued edges.', 'خد بالك زيادة حوالين الخياطة والحواف الملزوقة.'], false,
        ],
        'flyknit' => [
            ['Put a little foam on a microfiber towel.', 'حط شوية فوم على فوطة ميكروفايبر.'],
            ['Dab the knit with almost no pressure.', 'ربّت على الفلاي نيت من غير ضغط.'],
            ['Blot away the foam with a fresh section of the towel.', 'شيل الفوم بجزء نضيف من الفوطة.'],
            ['Let the knit air-dry in shape.', 'سيبه ينشف في الهوا وهو على شكله الطبيعي.'],
            ['Avoid pulling or pressing on the knitted threads.', 'بلاش تشد الخيوط أو تضغط عليها.'],
            ['Plain white paper can help support the shape while drying.', 'ورق أبيض سادة ممكن يساعده يحافظ على شكله وقت التنشيف.'], false,
        ],
        'leather' => [
            ['Test a little foam on a hidden area of finished leather first.', 'جرّب شوية فوم على جزء مخفي من الجلد الأملس الأول.'],
            ['If the finish stays even, wipe lightly with a microfiber towel.', 'لو شكل الجلد ما اتغيرش، امسحه بخفة بفوطة ميكروفايبر.'],
            ['Remove all remaining foam with a clean section of the towel.', 'امسح بواقي الفوم بجزء نضيف من الفوطة.'],
            ['Allow the leather to air-dry in the shade.', 'سيب الجلد ينشف في الهوا في الضل.'],
            ['Follow the shoe maker’s care directions for the finish.', 'اتبع تعليمات العناية بتاعة الشركة المصنّعة للجلد.'],
            ['Wipe one small section at a time, especially near the stitching.', 'امسح جزء صغير كل مرة، خصوصًا جنب الخياطة.'], false,
        ],
        'synthetic' => [
            ['Put a little foam on a microfiber towel.', 'حط شوية فوم على فوطة ميكروفايبر.'],
            ['Wipe the synthetic surface lightly.', 'امسح سطح الجلد الصناعي بخفة.'],
            ['Pick up the remaining foam with a clean part of the towel.', 'شيل الفوم الباقي بجزء نضيف من الفوطة.'],
            ['Air-dry away from direct heat.', 'سيبه ينشف في الهوا بعيد عن الحرارة المباشرة.'],
            ['Be gentle around peeling or cracked finishes.', 'خد بالك حوالين الأماكن المتشققة أو اللي بتقشّر.'],
            ['Fold the towel to reach narrow seams.', 'اطوي الفوطة عشان توصل للخياطة الضيقة.'], false,
        ],
        'eva' => [
            ['Apply a little foam to the EVA surface.', 'حط شوية فوم على سطح الإيفا فوم.'],
            ['Ease dirt out with a soft brush and light pressure.', 'فكّ التراب بفرشة ناعمة وبضغط خفيف.'],
            ['Wipe foam from the grooves with a microfiber towel.', 'امسح الفوم من الحزوز بفوطة ميكروفايبر.'],
            ['Let the EVA air-dry in the shade.', 'سيب الإيفا فوم ينشف في الهوا في الضل.'],
            ['Keep EVA foam away from direct heat.', 'خلّي الإيفا فوم بعيد عن الحرارة المباشرة.'],
            ['Fold the towel to get into the grooves.', 'اطوي الفوطة عشان توصل للحزوز.'], true,
        ],
        'rubber' => [
            ['Apply a little foam to the dirty part of the rubber.', 'حط شوية فوم على المكان المتوسخ في المطاط.'],
            ['Brush lightly along the tread or edge.', 'عدّي بالفرشة بخفة مع نقشة النعل أو على الحافة.'],
            ['Wipe off the foam and dirt with a microfiber towel.', 'امسح الفوم والتراب بفوطة ميكروفايبر.'],
            ['Let the rubber air-dry before wearing the shoes.', 'سيب المطاط ينشف في الهوا قبل ما تلبس الكوتشي.'],
            ['Keep foam off neighboring materials until you identify them.', 'خلّي الفوم بعيد عن الخامات اللي جنب المطاط لحد ما تعرف نوعها.'],
            ['Brush dry grit out of deep grooves before applying foam.', 'شيل التراب الناشف من الحزوز العميقة قبل ما تحط الفوم.'], true,
        ],
        'cork' => [
            ['Test a tiny amount on a hidden part of the cork.', 'جرّب نقطة صغيرة على جزء مخفي من الفلين.'],
            ['Dab the affected spot lightly with a microfiber towel.', 'ربّت بخفة على مكان البقعة بفوطة ميكروفايبر.'],
            ['Blot any remaining foam right away.', 'شيل أي فوم باقي على طول.'],
            ['Allow the cork to air-dry completely in the shade.', 'سيب الفلين ينشف تمامًا في الهوا في الضل.'],
            ['Avoid soaking cork.', 'بلاش تنقع الفلين.'],
            ['Use the smallest amount of moisture you can.', 'استخدم أقل كمية رطوبة تقدر عليها.'], false,
        ],
        'sole' => [
            ['Apply a little foam to the dirty part of the white sole.', 'حط شوية فوم على المكان المتوسخ في النعل الأبيض.'],
            ['Brush lightly along the edge of the sole.', 'عدّي بالفرشة بخفة على حافة النعل.'],
            ['Remove foam and dirt with a microfiber towel.', 'امسح الفوم والتراب بفوطة ميكروفايبر.'],
            ['Leave the sole to air-dry in the shade.', 'سيب النعل ينشف في الهوا في الضل.'],
            ['Keep the brush off the upper unless its care instructions allow it.', 'خلّي الفرشة على النعل بس لحد ما تتأكد من تعليمات خامة الجزء العلوي.'],
            ['Clean the edge in sections, turning the towel as it picks up dirt.', 'نضّف الحافة جزء جزء، وقلّب الفوطة لما تتوسخ.'], true,
        ],
    ];

    $drafts = $arabic ? require __DIR__ . '/kiyo-guide-drafts-ar.php' : [];
    foreach ($materials as $key => $steps) {
        $labels = kiyo_guide_materials()[$key];
        $tools = [
            $pick('KIYO Clean foam', 'فوم كيو كلين'),
            $pick('Microfiber Towel', 'فوطة ميكروفايبر'),
        ];
        if ($steps[6]) {
            $tools[] = $pick('Shoe Cleaning Brush', 'فرشة تنظيف الكوتشي');
        }
        $drafts[$key] = [
            'title' => $arabic ? 'خطوات تنظيف ' . $labels[1] : 'How to clean ' . strtolower($labels[0]),
            'tools' => implode("\n", $tools),
            'step_1' => $pick('Shake the KIYO Clean foam bottle before applying it.', 'رجّ عبوة فوم كيو كلين قبل الاستخدام.'),
            'step_2' => $pick(...$steps[0]),
            'step_3' => $pick(...$steps[1]),
            'step_4' => $pick(...$steps[2]),
            'step_5' => $pick(...$steps[3]),
            'warning' => $pick(...$steps[4]),
            'tip' => $pick(...$steps[5]),
        ];
    }

    $drafts['laces'] = [
        1 => $pick('Take the laces out of the shoes.', 'شيل الأربطة من الكوتشي.'),
        2 => $pick('Soak them in water with a little foam.', 'انقعها في مية فيها شوية فوم.'),
        3 => $pick('Agitate the laces gently.', 'حرّك عليها برفق.'),
        4 => $pick('Rinse with clean water.', 'اغسلها بمية نضيفة.'),
        5 => $pick('Let them air dry.', 'سيبها تنشف في الهوا.'),
    ];
    $questions = [
        [['What if I don’t know my shoe material?', 'أعمل إيه لو مش عارف خامة كوتشي؟'], ['Check the label inside your shoe. If there’s no exact match, choose the closest material and test a small hidden area first.', 'بص على الليبل اللي جوه الكوتشي. ولو مش لاقي خامة تطابقه، اختار الأقرب ليه وجرّب على جزء صغير غير واضح في الأول.']],
        [['The mark is still there after cleaning.', 'الأثر فضل بعد ما خلّصت الخطوات.'], ['Reapply the foam and brush lightly. Extra pressure can damage the material.', 'كرّر الرشّ وحرّك الفرشة بضغط خفيف. تزويد الضغط بيضر الخامة أكتر ما بيفيدها.']],
        [['Should I test first?', 'أجرّب الأول؟'], ['Yes. Test a small hidden area before you start.', 'أيوه. جرّب على مكان صغير مش ظاهر قبل ما تبدأ.']],
        [['Can I use KIYO Clean foam on suede or nubuck?', 'الشمواه والنوبوك بيناسبهم فوم كيو كلين؟'], ['Test a small hidden area first, as results vary by material.', 'بننصح تجرّب على جزء صغير غير واضح في الأول، لأن النتيجة بتختلف من خامة لأخرى.']],
    ];
    foreach ($questions as $index => [$question, $answer]) {
        $drafts['faq'][$index + 1] = ['question' => $pick(...$question), 'answer' => $pick(...$answer)];
    }
    $drafts['safety'] = $pick('Do not swallow. Avoid contact with eyes. Keep out of reach of children.', 'مش للبلع. تجنّب العينين. بعيد عن متناول الأطفال.');
    return $drafts;
}
