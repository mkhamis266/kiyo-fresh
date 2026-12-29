<?php
$expectations = [
    [
        ['What we say', 'بنقول'],
        [
            ['We give you cleaning steps for each material.', 'بنكتبلك خطوات مخصوصة لكل خامة، مش خطوات واحدة للكل.'],
            ['Apply the foam by hand, only where you need it.', 'الفوم بيتستخدم بالإيد، وعلى المكان اللي محتاجه بس.'],
            ['We list the ingredients and warnings on the product page.', 'بنكتب المكوّنات والتحذيرات على صفحة المنتج.'],
            ['Suede and nubuck can react differently. Test a small, hidden spot first.', 'الشمواه والنوبوك: بننصح تجرّب على جزء صغير غير واضح في الأول، لأن النتيجة بتختلف من خامة لأخرى.'],
        ],
    ],
    [
        ["What we don't say", 'مبنقولش'],
        [
            ['“Protects your shoes forever.”', '«بيحمي الكوتشي للأبد».'],
            ['“Suitable for every material.”', '«مناسب لكل الخامات من غير استثناء».'],
            ['“Cleans anything.”', '«بينضّف أي حاجة».'],
            ['“Removes sole yellowing caused by oxidation.”', '«بيشيل اصفرار النعل الناتج عن الأكسدة».'],
            ['Fake discounts.', 'تخفيضات وهمية.'],
        ],
    ],
];
?>
<section class="shell section kiyo-expectations" aria-labelledby="kiyo-expectations-heading">
    <h2 id="kiyo-expectations-heading"><?php kiyo_out("We say what we do, and we don't say what we don't do", 'بنقول اللي بنعمله، ومبنقولش اللي مبنعملوش'); ?></h2>
    <p class="kiyo-expectations-intro"><?php kiyo_out('Every brand makes promises. We get specific.', 'كل ماركة بتوعد. إحنا بنحدّد.'); ?></p>
    <div class="kiyo-home-feature-grid">
        <?php foreach ($expectations as $index => [$title, $items]) : ?>
            <article class="kiyo-expectations-card">
                <?php if (is_rtl()) : ?><p class="eyebrow" lang="en" dir="ltr"><?php echo esc_html($title[0]); ?></p><?php endif; ?>
                <h3><?php kiyo_out(...$title); ?></h3>
                <ul class="kiyo-home-expectations" role="list">
                    <?php foreach ($items as $item) : ?>
                        <li>
                            <span class="kiyo-expectations-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="<?php echo $index === 0 ? 'm5 12 4 4 10-10' : 'm6 6 12 12M18 6 6 18'; ?>"/>
                                </svg>
                            </span>
                            <?php kiyo_out(...$item); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="kiyo-expectations-note"><?php kiyo_out('We stand behind the promises written here.', 'أي وعد مش مكتوب هنا، مش وعد منّا.'); ?></p>
</section>

