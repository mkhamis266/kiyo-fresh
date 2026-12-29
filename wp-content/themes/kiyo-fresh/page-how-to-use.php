<?php
/** Template Name: KIYO How to Use */

get_header();
$settings = get_option('kiyo_guide', []);
$language = is_rtl() ? 'ar' : 'en';
$preview_drafts = current_user_can('manage_options');
$saved = $settings[$language] ?? [];
$content = $preview_drafts ? kiyo_guide_content($settings, $language) : $saved;
array_walk_recursive($content, static function (&$value, $field) {
    if (is_string($value) && !in_array($field, ['image', 'video'], true)) $value = kiyo_current_product_terms($value);
});
$extras_approved = kiyo_guide_extras_approved($saved);
$materials = kiyo_guide_materials();
$first_material = array_key_first($materials);
$kit = empty($settings['kit_id']) ? '' : kiyo_guide_permalink($settings['kit_id'], 'product');
$foam = empty($settings['foam_id']) ? '' : kiyo_guide_permalink($settings['foam_id'], 'product');
if (function_exists('kiyo_catalog_url')) {
    $kit = $kit ?: kiyo_catalog_url('kit');
    $foam = $foam ?: kiyo_catalog_url('foam');
}
$complete_materials = array_filter($materials, static function ($key) use ($content, $preview_drafts) {
    return kiyo_guide_ready($content[$key] ?? [], $preview_drafts);
}, ARRAY_FILTER_USE_KEY);
if ($complete_materials) {
    $first_material = array_key_first($complete_materials);
}
?>
<main class="kiyo-guide" data-kiyo-guide>
    <header class="kiyo-page-header">
        <div class="shell">
            <?php get_template_part('template-parts/page-heading', null, [
                'title' => kiyo_text('Your shoes,', 'خطوات كوتشك،'),
                'highlight' => kiyo_text('step by step', 'خطوة بخطوة'),
                'breadcrumb' => kiyo_text('How to use', 'خطوات الاستخدام'),
                'description' => kiyo_text('Choose your shoe material to find the right steps. Just five steps.', 'اختار خامة كوتشك، وهتلاقي الخطوات المناسبة ليها. خمس خطوات بس.'),
            ]); ?>
        </div>
    </header>
    <div class="kiyo-guide-wrap kiyo-guide-content">
        <section aria-labelledby="kiyo-guide-materials">
            <h2 class="kiyo-guide-section-label" id="kiyo-guide-materials"><?php kiyo_out('1. Choose your shoe material', '1. اختار خامة كوتشك'); ?></h2>
            <div class="kiyo-guide-materials" role="group" aria-labelledby="kiyo-guide-materials">
                <?php foreach ($materials as $key => $labels) :
                    $image = get_theme_file_uri('assets/guide-materials/' . $key . '.svg');
                    ?>
                    <button type="button" data-material="<?php echo esc_attr($key); ?>" aria-controls="kiyo-guide-<?php echo esc_attr($key); ?>" aria-pressed="<?php echo $key === $first_material ? 'true' : 'false'; ?>">
                        <img class="kiyo-guide-thumbnail" src="<?php echo esc_url($image); ?>" alt="" width="120" height="90">
                        <strong><?php kiyo_out($labels[0], $labels[1]); ?> · <bdi lang="<?php echo $language === 'ar' ? 'en' : 'ar'; ?>"><?php kiyo_out($labels[1], $labels[0]); ?></bdi></strong>
                    </button>
                <?php endforeach; ?>
            </div>
        </section>
        <div class="kiyo-guide-instructions">
        <aside class="kiyo-guide-sidebar">
            <details class="kiyo-guide-material-help">
                <summary><?php kiyo_out('Unsure about your material?', 'مش عارف خامة كوتشك؟'); ?></summary>
                <p><?php kiyo_out('Check the label inside your shoes or the shoe maker’s care instructions.', 'بص على الليبل جوه الكوتشي أو ارجع لتعليمات العناية من الشركة المصنّعة.'); ?></p>
                <dl>
                    <?php foreach ($materials as $labels) : ?>
                        <dt><?php kiyo_out($labels[0], $labels[1]); ?></dt>
                        <dd><?php kiyo_out($labels[2], $labels[3]); ?></dd>
                    <?php endforeach; ?>
                </dl>
            </details>
            <?php foreach ($materials as $key => $labels) :
                $record = $content[$key] ?? [];
                if (!kiyo_guide_ready($record, $preview_drafts)) continue;
                $tools = array_filter(array_map('trim', explode("\n", $record['tools'])));
                ?>
                <div class="kiyo-guide-tools" data-material-tools="<?php echo esc_attr($key); ?>" <?php if ($key !== $first_material) echo 'hidden'; ?>>
                    <h3><?php kiyo_out('What you’ll need', 'هتحتاج'); ?></h3>
                    <p><?php echo esc_html(implode(' · ', $tools)); ?></p>
                </div>
            <?php endforeach; ?>
            <p class="kiyo-guide-sidebar-note"><?php kiyo_out('Suede and nubuck. Test on a small hidden area first.', 'الشمواه والنوبوك: جرّب على جزء صغير غير واضح في الأول.'); ?></p>
        </aside>
        <div>
        <h2 class="kiyo-guide-section-label"><?php kiyo_out('2. Follow the steps', '2. اتبع الخطوات'); ?></h2>
        <?php foreach ($materials as $key => $labels) :
            $record = $content[$key] ?? [];
            $ready = kiyo_guide_ready($record, $preview_drafts);
            ?>
            <section class="kiyo-guide-panel" id="kiyo-guide-<?php echo esc_attr($key); ?>" data-material-panel="<?php echo esc_attr($key); ?>" aria-labelledby="kiyo-guide-title-<?php echo esc_attr($key); ?>" <?php if ($key !== $first_material) echo 'hidden'; ?>>
                <?php if (!$ready) : ?>
                    <h3 id="kiyo-guide-title-<?php echo esc_attr($key); ?>"><?php kiyo_out($labels[0], $labels[1]); ?></h3>
                    <p><?php kiyo_out('The guide for this material is coming soon.', 'خطوات الخامة دي هتكون متاحة قريب.'); ?></p>
                <?php else : ?>
                <?php if (!empty($record['video'])) : ?>
                    <?php $video_path = wp_parse_url($record['video'], PHP_URL_PATH); ?>
                    <?php if (strtolower(pathinfo((string) $video_path, PATHINFO_EXTENSION)) === 'mp4') : ?>
                        <video class="kiyo-guide-video" controls playsinline preload="none" src="<?php echo esc_url($record['video']); ?>"></video>
                    <?php else : ?>
                        <a href="<?php echo esc_url($record['video']); ?>"><?php kiyo_out('Watch the video', 'اتفرج على الفيديو'); ?></a>
                    <?php endif; ?>
                <?php elseif ($preview_drafts) : ?>
                    <div class="kiyo-guide-video-placeholder"><?php echo esc_html(sprintf(kiyo_text('[Video: %s cleaning steps]', '[فيديو: خطوات %s بصوتك]'), kiyo_text($labels[0], $labels[1]))); ?></div>
                <?php endif; ?>
                <h3 id="kiyo-guide-title-<?php echo esc_attr($key); ?>"><?php echo esc_html($record['title']); ?></h3>
                <div class="kiyo-guide-progress">
                    <span role="status" aria-live="polite" data-progress-text data-label="<?php echo esc_attr(kiyo_text('%1$s of %2$s complete', 'خلصت %1$s من %2$s')); ?>"><?php kiyo_out('0 of 5 complete', 'خلصت 0 من 5'); ?></span>
                    <progress value="0" max="5" aria-label="<?php echo esc_attr(kiyo_text('Cleaning progress', 'تقدم التنظيف')); ?>"></progress>
                </div>
                <p class="kiyo-guide-step-hint"><?php kiyo_out('Tap each step when you finish it.', 'اضغط على الخطوة لما تخلّصها.'); ?></p>
                <ol class="kiyo-guide-steps" role="list">
                    <?php for ($index = 1; $index <= 5; $index++) : ?>
                        <li><label><input type="checkbox" data-step="<?php echo esc_attr($index); ?>"><span class="kiyo-guide-step-number" aria-hidden="true"><?php echo esc_html($index); ?></span><span><?php echo esc_html($record['step_' . $index]); ?></span></label></li>
                    <?php endfor; ?>
                </ol>
                <div class="kiyo-guide-complete" data-complete hidden>
                    <p><?php kiyo_out('You’re done. Let it air dry.', 'خلصت. سيبه ينشف في الهوا.'); ?></p>
                    <button class="kiyo-guide-action" type="button" data-reset><?php kiyo_out('Start over', 'ابدأ من الأول'); ?></button>
                </div>
                <div class="kiyo-guide-notes">
                    <aside class="kiyo-guide-note"><strong><?php kiyo_out('Caution', 'حاسب'); ?></strong><p><?php echo esc_html($record['warning']); ?></p></aside>
                    <aside class="kiyo-guide-note kiyo-guide-tip"><strong><?php kiyo_out('Tip', 'نصيحة'); ?></strong><p><?php echo esc_html($record['tip']); ?></p></aside>
                </div>
                <?php if ($preview_drafts && !kiyo_guide_ready($saved[$key] ?? [])) : ?>
                    <p class="kiyo-guide-draft"><?php kiyo_out('[Draft: Verify the steps by testing the foam on each material before publishing]', '[مسودة: الخطوات مبنية على بحث، وتتأكد بتجربة الفوم على كل خامة قبل النشر]'); ?></p>
                <?php endif; ?>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
        </div>
        </div>
    </div>
    <div class="kiyo-guide-care-band">
        <div class="kiyo-guide-wrap kiyo-guide-care">
        <?php $lace_steps = $preview_drafts || $extras_approved ? array_filter($content['laces'] ?? []) : []; ?>
        <?php if (count($lace_steps) === 5) : ?>
            <section class="kiyo-guide-laces"><span class="kiyo-guide-kicker" lang="en">LACES</span><h2><?php kiyo_out('Don’t forget the laces', 'وماتنساش الأربطة'); ?></h2>
            <p><?php kiyo_out('Five quick steps for any material.', 'خمس خطوات سريعة، لأي خامة.'); ?></p><ol role="list">
                <?php foreach (array_values($lace_steps) as $index => $step) : ?>
                    <li><span class="kiyo-guide-care-icon" aria-hidden="true"><?php echo esc_html($index + 1); ?></span><?php echo esc_html($step); ?></li>
                <?php endforeach; ?>
            </ol></section>
        <?php endif; ?>
        <section class="kiyo-guide-avoid-card">
            <span class="kiyo-guide-kicker" lang="en">AVOID</span>
            <h2><?php kiyo_out('For every material, avoid', 'مع أي خامة، تجنّب'); ?></h2>
            <ul class="kiyo-guide-avoid">
                <li><?php kiyo_out('Washing machines', 'الغسالة'); ?></li><li><?php kiyo_out('Dryers', 'النشّافة'); ?></li>
                <li><?php kiyo_out('Direct sunlight', 'الشمس المباشرة'); ?></li><li><?php kiyo_out('Vigorous scrubbing', 'الفرك بقوة'); ?></li>
            </ul>
        </section>
        </div>
    </div>
    <div class="kiyo-guide-wrap kiyo-guide-content kiyo-guide-closing">
        <?php if ($kit || $foam) : ?>
            <section class="kiyo-guide-banner">
                <h2><?php kiyo_out('These steps need a brush and towel', 'الخطوات دي محتاجة فرشة وفوطة'); ?></h2>
                <p><?php kiyo_out('Kit Core has KIYO Clean foam, a shoe cleaning brush, and a microfiber towel. Everything you need to clean your shoes.', 'كيت كور فيه فوم كيو كلين وفرشة تنظيف الكوتشي وفوطة ميكروفايبر، كل اللي محتاجه للتنظيف.'); ?></p>
                <div class="kiyo-guide-actions">
                    <?php if ($kit) : ?><a class="kiyo-guide-action" href="<?php echo esc_url($kit); ?>"><?php kiyo_out('See Kit Core', 'شوف كيت كور'); ?></a><?php endif; ?>
                    <?php if ($foam) : ?><a class="kiyo-guide-action kiyo-guide-action-secondary" href="<?php echo esc_url($foam); ?>"><?php kiyo_out('KIYO Clean foam on its own', 'فوم كيو كلين لوحده'); ?></a><?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
        <?php if ($preview_drafts || $extras_approved) :
            kiyo_render_faq($content['faq'] ?? [], ['id' => 'kiyo-guide-faq', 'open_first' => true, 'schema' => $extras_approved]);
            if (!empty($content['safety'])) : ?>
                <p class="kiyo-guide-safety"><?php echo esc_html($content['safety']); ?></p>
            <?php endif;
        endif; ?>
    </div>
</main>
<?php get_footer(); ?>
