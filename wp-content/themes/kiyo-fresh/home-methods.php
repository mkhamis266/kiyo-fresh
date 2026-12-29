<?php
$methods = [
    [
        ['Washing machine', 'الغسالة'],
        ['The whole shoe goes into the machine with water and a spin cycle.', 'الكوتشي كله جوه الغسالة، بمية ودوران.'],
        ['The whole shoe gets wet, including areas that don’t need cleaning.', 'الكوتشي كله بيتبلّ، حتى المكان اللي مش محتاج تنظيف.'],
        ['Check the care label. Water and spinning can affect the glue or shape.', 'راجع تعليمات العناية. المية والدوران ممكن يأثروا على اللزق وشكل الكوتشي.'],
    ],
    [
        ['Soap and water', 'الصابون والمية'],
        ['Use a soft brush and a mild soap solution by hand.', 'محلول صابون خفيف وفرشة، بالإيد.'],
        ['A familiar way to clean by hand.', 'طريقة معروفة للتنظيف بالإيد.'],
        ['Remove any soap residue and let the shoe air dry. Check the care instructions for the material first.', 'امسح بقايا الصابون وسيب الكوتشي ينشف في الهوا. راجع تعليمات العناية بالخامة الأول.'],
    ],
    [
        ['Toothpaste', 'معجون الأسنان'],
        ['Some people brush a small amount onto white soles.', 'في ناس بتحط كمية صغيرة على النعل الأبيض وبتحرّك عليها الفرشة.'],
        ['People often use it to try to brighten small areas.', 'بيتستخدم في أماكن صغيرة بهدف تفتيح النعل.'],
        ['It may leave white residue. Check the care instructions before using it on shoes.', 'ممكن يسيب أثر أبيض. راجع تعليمات العناية قبل ما تستخدمه على الكوتشي.'],
    ],
    [
        ['KIYO Clean foam', 'فوم كيو كلين'],
        ['Spray, brush gently, wipe, and air dry.', 'رُشّ، حرّك برفق، امسح، ونشّف في الهوا.'],
        ['Apply it by hand to the area you want to clean.', 'اشتغل بالإيد على المكان اللي محتاج تنظيف بس.'],
        [
            ['No soaking or spin cycle.', 'من غير نقع ولا دوران.'],
            ['Designed for shoe care.', 'مصمّم للعناية بالكوتشي.'],
            ['Wipe with a microfiber cloth.', 'امسح بفوطة ميكروفايبر.'],
        ],
    ],
];
?>
<section class="shell section kiyo-methods" aria-labelledby="kiyo-methods-heading">
    <p class="eyebrow"><?php kiyo_out('Compare', 'مقارنة'); ?></p>
    <h2 id="kiyo-methods-heading"><?php kiyo_out('What do you clean your shoes with?', 'بتنضّف كوتشك بإيه؟'); ?></h2>
    <p class="kiyo-methods-intro"><?php kiyo_out('A quick comparison of common cleaning methods.', 'مقارنة سريعة بين الطرق اللي الناس بتستخدمها.'); ?></p>
    <?php if (current_user_can('edit_theme_options') && !get_theme_mod('kiyo_home_comparison_approved', false)) : ?>
        <p class="kiyo-home-draft"><?php kiyo_out('Draft. Review the cleaning-method comparison before publication.', 'مسودة. مقارنة طرق التنظيف محتاجة مراجعة قبل النشر.'); ?></p>
    <?php endif; ?>
    <div class="kiyo-home-feature-grid kiyo-home-methods">
        <?php foreach ($methods as [$method, $usage, $result, $notes]) :
            $featured = is_array($notes[0]);
            ?>
            <article class="kiyo-method-card<?php if ($featured) echo ' kiyo-method-card--featured'; ?>">
                <h3>
                    <?php kiyo_out(...$method); ?>
                    <?php if ($featured) : ?><span><?php kiyo_out('Our foam', 'إحنا'); ?></span><?php endif; ?>
                </h3>
                <dl>
                    <dt><?php kiyo_out('How it’s used', 'بتستخدمها إزاي'); ?></dt>
                    <dd><?php kiyo_out(...$usage); ?></dd>
                    <dt><?php kiyo_out('What happens', 'اللي بيحصل'); ?></dt>
                    <dd><?php kiyo_out(...$result); ?></dd>
                    <?php if ($featured) : ?>
                        <dt><?php kiyo_out('Benefits', 'ميزته'); ?></dt>
                        <dd><ul role="list"><?php foreach ($notes as $note) : ?><li><?php kiyo_out(...$note); ?></li><?php endforeach; ?></ul></dd>
                    <?php else : ?>
                        <dt class="kiyo-method-caution"><?php kiyo_out('Keep in mind', 'خد بالك'); ?></dt>
                        <dd><?php kiyo_out(...$notes); ?></dd>
                    <?php endif; ?>
                </dl>
            </article>
        <?php endforeach; ?>
    </div>
</section>
