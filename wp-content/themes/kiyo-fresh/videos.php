<?php
defined('ABSPATH') || exit;

$video_slots = [
    'first_use' => ['First use of KIYO Clean foam', 'أول استخدام لفوم كيو كلين'],
    'tools' => ['Shoe Cleaning Brush and microfiber towel', 'فرشة تنظيف الكوتشي وفوطة ميكروفايبر'],
    'drying' => ['Drying and storage', 'التنشيف والتخزين'],
];
$videos = [];
foreach ($video_slots as $key => $label) {
    $videos[$key] = [$label, get_theme_mod('kiyo_home_video_' . $key, ''), ''];
}

if (!array_filter(array_column($videos, 1))) {
    $clips = get_posts(['post_type' => 'kiyo_clip', 'numberposts' => 3]);
    foreach (array_keys($video_slots) as $index => $key) {
        if (!isset($clips[$index])) {
            break;
        }
        $clip = $clips[$index];
        $url = get_post_meta($clip->ID, 'kiyo_url', true);
        if ($url) {
            $videos[$key] = [[$clip->post_title, $clip->post_title], $url, get_the_post_thumbnail($clip, 'medium', ['loading' => 'lazy'])];
        }
    }
}
$customer_videos = [];
for ($index = 1; $index <= 4; $index++) {
    $url = get_theme_mod('kiyo_home_customer_video_permission_' . $index)
        ? get_theme_mod('kiyo_home_customer_video_' . $index, '')
        : '';
    $attachment = (int) get_theme_mod('kiyo_home_customer_photo_' . $index);
    $photo = $url && $attachment
        ? wp_get_attachment_image($attachment, 'medium_large', false, ['loading' => 'lazy'])
        : '';
    $label = ['Customer video', 'فيديو عميل حقيقي'];
    $customer_videos[] = [$label, $url, $photo];
}

$video_sections = [
    [
        'community',
        ['Watch the steps on video', 'شوف الخطوات بالفيديو'],
        null,
        $videos,
    ],
    [
        'customer-reviews',
        ['What our customers say', 'آراء عملائنا'],
        ['Videos from real customers, shared with their permission.', 'فيديوهات من عملاء حقيقيين، بتتحط بعد أول طلبات وبإذن أصحابها.'],
        $customer_videos,
    ],
];
?>
<?php foreach ($video_sections as [$id, $heading, $intro, $cards]) : ?>
    <section class="shell section kiyo-video-section" id="<?php echo esc_attr($id); ?>" aria-labelledby="<?php echo esc_attr($id . '-heading'); ?>">
        <h2 id="<?php echo esc_attr($id . '-heading'); ?>"><?php kiyo_out(...$heading); ?></h2>
        <?php if ($intro) : ?><p class="kiyo-video-intro"><?php kiyo_out(...$intro); ?></p><?php endif; ?>
        <div class="kiyo-video-grid">
            <?php foreach ($cards as [$label, $url, $thumbnail]) :
                $tag = $url ? 'a' : 'div';
                $play_inline = $url && strtolower(pathinfo(wp_parse_url($url, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION)) === 'mp4';
                ?>
                <<?php echo $tag; ?> class="kiyo-video-card<?php if ($thumbnail) echo ' kiyo-video-card--poster'; ?>"<?php if ($url) : ?> href="<?php echo esc_url($url); ?>"<?php if ($play_inline) echo ' data-video'; ?><?php endif; ?>>
                    <?php echo $thumbnail; // WordPress-generated attachment markup. ?>
                    <?php if ($url || !$thumbnail) : ?>
                        <span class="kiyo-video-card-play" aria-hidden="true">
                            <svg viewBox="0 0 20 20" width="20" height="20" fill="currentColor"><path d="M7 3.5 17 10 7 16.5Z"/></svg>
                        </span>
                    <?php endif; ?>
                    <span class="kiyo-video-card-title">
                        <?php if (!$url && !$thumbnail) echo '['; ?><?php kiyo_out(...$label); ?><?php if (!$url && !$thumbnail) echo ']'; ?>
                    </span>
                </<?php echo $tag; ?>>
            <?php endforeach; ?>
        </div>
        <?php if ($id === 'community' && ($guide_url = kiyo_guide_url())) : ?>
            <div class="kiyo-video-guide">
                <p><?php kiyo_out('Steps vary slightly depending on your shoe type.', 'الخطوات بتختلف شوية حسب نوع الكوتشي.'); ?></p>
                <a class="kiyo-home-button" href="<?php echo esc_url($guide_url); ?>"><?php kiyo_out('See the usage steps', 'شوف خطوات الاستخدام'); ?></a>
            </div>
        <?php endif; ?>
    </section>
<?php endforeach; ?>
<?php if (array_filter(array_column(array_merge($videos, $customer_videos), 1))) : ?>
    <dialog id="video-player" aria-label="<?php kiyo_out('Video player', 'مشغّل الفيديو'); ?>">
        <form method="dialog"><button type="submit"><?php kiyo_out('Close', 'إغلاق'); ?></button></form>
        <video controls playsinline></video>
    </dialog>
<?php endif; ?>
