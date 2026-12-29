<?php
$spots = [
    ['Upper', 'السطح', 'The part you see at the front and sides of the shoe.', 'الجزء اللي بتشوفه من الكوتشي: الأمام والجانبين.'],
    ['Laces and tongue', 'الرباط واللسان', 'Remove the laces first and wipe the tongue separately.', 'الرباط بيتشال الأول، واللسان بيتمسح لوحده.'],
    ['Sole edge', 'حافة النعل', 'Dust collects along the white strip around the shoe and shows from a distance.', 'الخط الأبيض حوالين الكوتشي. التراب بيتجمّع فيه وبيبان من بعيد.'],
    ['Outsole', 'أسفل النعل', 'The part that touches the ground has small grooves. Brush it in small motions.', 'الجزء اللي بيلمس الأرض وفيه خطوط صغيرة. بنحرّك عليه الفرشة بحركات صغيرة.'],
];
?>
<section class="kiyo-approved-hotspots" aria-labelledby="kiyo-hotspots-heading">
    <div class="shell section kiyo-home-hotspots">
        <header class="kiyo-hotspots-heading">
            <p class="eyebrow" lang="en" dir="ltr">Care in every detail</p>
            <h2 id="kiyo-hotspots-heading"><?php kiyo_out('Where do stains and dust collect on your shoes?', 'فين بتتجمّع البقع والتراب في كوتشك؟'); ?></h2>
            <p><?php kiyo_out('Four spots on your shoes worth a closer look.', 'دي التفاصيل اللي بنهتم بيها. أربع أماكن في كوتشك.'); ?></p>
        </header>
        <div class="kiyo-home-hotspot-layout">
            <div class="kiyo-home-shoe">
                <svg viewBox="0 0 760 443" fill="none" aria-hidden="true">
                    <path d="M98 281c-3-45 4-103 34-123 23-15 50-20 83-6m-117 129c-3-45 4-103 34-123h90c55 0 81-42 125-53 43 19 58 37 121 59 67 24 119 40 165 61 18 8 27 23 26 42 0 6-1 10-3 14H98Z" fill="#DFF4F6" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M91 281h567q15 0 15 15v14q0 16-15 16H106q-15 0-15-15v-30Z" fill="#fff" stroke="currentColor" stroke-width="3.5"/>
                    <path d="m290 142 40 26m-10-39 41 26m-10-39 40 26" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
                    <path d="m105 352 19-17 19 17 19-17 19 17 19-17 19 17 19-17 19 17 19-17 19 17 19-17 19 17 19-17 19 17 19-17 19 17 19-17 19 17 19-17 19 17 19-17 19 17 19-17 19 17 19-17 19 17 19-17 19 17" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <?php foreach ($spots as $index => [$title, $title_ar]) : ?>
                    <a class="kiyo-home-hotspot" href="#kiyo-spot-<?php echo (int) $index; ?>" aria-label="<?php kiyo_out($title, $title_ar); ?>"><?php echo (int) $index + 1; ?></a>
                <?php endforeach; ?>
            </div>
            <ol class="kiyo-home-hotspot-cards" role="list">
                <?php foreach ($spots as $index => [$title, $title_ar, $description, $description_ar]) : ?>
                    <li id="kiyo-spot-<?php echo (int) $index; ?>" tabindex="-1">
                        <span class="kiyo-hotspot-number" aria-hidden="true"><?php echo (int) $index + 1; ?></span>
                        <div>
                            <h3><?php kiyo_out($title, $title_ar); ?></h3>
                            <p><?php kiyo_out($description, $description_ar); ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>
