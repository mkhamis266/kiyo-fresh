<?php
defined('ABSPATH') || exit;

$entries = [
    [['Which materials can KIYO Clean foam clean?', 'فوم كيو كلين بينضّف أنهي خامات؟'], ['Eleven materials: fabric, cotton, mesh, nylon, Flyknit, leather, faux leather, EVA foam, rubber, cork and white soles. For suede and nubuck, test on a small, hidden area first, as results vary by material.', '11 خامة: قماش، قطن، شبك، نايلون، فلاي نيت، جلد، جلد صناعي، إيفا فوم، مطاط، فلين، ونعل أبيض. الشمواه والنوبوك: بننصح تجرّب على جزء صغير غير واضح في الأول، لأن النتيجة بتختلف من خامة لأخرى.']],
    [['How do I use KIYO Clean foam?', 'أستخدم فوم كيو كلين إزاي؟'], ['Five steps: shake the bottle, spray a small amount onto the brush or the area you want to clean, brush gently, wipe with a towel and let the sneakers air dry. The steps vary by material and are listed on the usage instructions page.', 'خمس خطوات: رجّ العبوة، رشّ كمية صغيرة على الفرشة أو على المكان، حرّك الفرشة برفق، امسح بالفوطة، وسيب الكوتشي ينشف في الهوا. الخطوات بتختلف حسب الخامة، وهتلاقيها في صفحة خطوات الاستخدام.']],
    [['Do I need to rinse my sneakers after using KIYO Clean foam?', 'لازم أغسل الكوتشي بعد فوم كيو كلين؟'], ['No rinsing is needed. Wipe away the foam and dirt with a towel. If any foam remains, use a slightly damp towel, then let the sneakers air dry.', 'مش لازم تغسل الكوتشي بالمية. امسح الفوم والتراب بالفوطة، وبفوطة مبلولة شوية لو فضل أثر للفوم، وبعدها سيبه ينشف في الهوا.']],
    [['Does it remove old stains or yellowing?', 'بيشيل البقع القديمة أو الاصفرار؟'], ['It removes surface dirt and stains. It can clean yellowing caused by dirt or stains. Yellowing from oxidation over time cannot be removed with KIYO Clean foam.', 'بيشيل التراب والبقع من السطح. الاصفرار الناتج عن التراب والبقع بيتنضّف، أما الناتج عن الأكسدة مع الوقت فمش بيتشال بفوم كيو كلين.']],
    [['How do I clean the laces and insoles?', 'أنضّف الرباط والنعل الداخلي إزاي؟'], ['Laces: soak them in water with a little foam, agitate gently, rinse and air dry. Insoles: remove them, wipe them with a towel and a small amount of foam, then let them air dry before putting them back.', 'الرباط: انقعه في مية فيها شوية فوم، وحرّكه برفق، واغسله وسيبه ينشف في الهوا. النعل الداخلي: شيله، وامسحه بفوطة عليها كمية صغيرة من الفوم، وسيبه ينشف في الهوا قبل ما ترجّعه.']],
    [['What’s the difference between Core Kit and Core Complete Kit?', 'إيه الفرق بين كيت كور وكيت كور كامل؟'], ['Core Kit includes KIYO Clean foam, a shoe cleaning brush and a microfiber cleaning towel. Core Complete Kit adds 30 ml of KIYO Shield liquid and 100 ml of KIYO Fresh spray, so you can clean, protect and freshen your sneakers with one kit.', 'كيت كور فيه فوم كيو كلين وفرشة تنظيف الكوتشي وفوطة ميكروفايبر للتنظيف. كيت كور كامل فيه نفس الحاجات ومعاها سائل كيو شيلد 30 مل وسبراي كيو فريش 100 مل، فتنضّف وتحمي وتخلّي ريحة كوتشك منعشة من علبة واحدة.']],
    [['What does KIYO Shield liquid do, and when should I apply it?', 'سائل كيو شيلد بيعمل إيه، وأحطه إمتى؟'], ['KIYO Shield liquid (30 ml) helps repel water and reduce how much dirt sticks. Apply it to clean, completely dry sneakers.', 'سائل كيو شيلد 30 مل بيساعد على صدّ المية وتقليل التصاق التراب. بيتحط على كوتشي نضيف وناشف تمامًا.']],
];

$faq = array_map(
    static function ($entry) {
        return ['question' => kiyo_text(...$entry[0]), 'answer' => kiyo_text(...$entry[1])];
    },
    $entries
);
kiyo_render_faq($faq, ['id' => 'faq', 'open_first' => true]);
