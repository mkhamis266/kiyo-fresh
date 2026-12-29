<?php
/** Template Name: KIYO About Us */
defined('ABSPATH') || exit;

get_header();
while (have_posts()) :
    the_post();
    $kit_url = (function_exists('kiyo_catalog_url') ? kiyo_catalog_url('kit') : '') ?: kiyo_shop();
    $contact = (function_exists('kiyo_whatsapp_url') ? kiyo_whatsapp_url() : get_theme_mod('kiyo_whatsapp')) ?: ((function_exists('kiyo_contact_url') ? kiyo_contact_url() : '') ?: '#contact');
    $first_photo = (int) get_theme_mod('kiyo_about_photo_first');
    $intro = kiyo_locale_editor_value(get_the_ID(), 'excerpt');
    $story = kiyo_locale_editor_value(get_the_ID(), 'content');
    $second_photo = (int) get_theme_mod('kiyo_about_photo_second');
    $first_photo = $first_photo ?: get_post_thumbnail_id();
    $social = [
        'Instagram' => get_theme_mod('kiyo_instagram'),
        'TikTok' => get_theme_mod('kiyo_tiktok'),
        'Facebook' => get_theme_mod('kiyo_facebook'),
        'WhatsApp' => function_exists('kiyo_whatsapp_url') ? kiyo_whatsapp_url() : get_theme_mod('kiyo_whatsapp'),
    ];
    $statement_copy = [
        'vision' => [
            'To be the trusted reference for shoe care in Egypt.',
            'نبقى المرجع الموثوق للعناية بالكوتشي في مصر.',
        ],
        'mission' => [
            'To offer simple, clear shoe care that pays attention to the details that usually get forgotten.',
            'نقدّم عناية بسيطة وواضحة بالكوتشي، تهتم بالتفاصيل اللي غالبًا بتتنسي.',
        ],
    ];
    $founder_line = get_theme_mod(kiyo_text('kiyo_about_founder_line_en', 'kiyo_about_founder_line_ar'));
    $statements = [];
    foreach (['vision' => ['Vision', 'الرؤية'], 'mission' => ['Mission', 'الرسالة']] as $key => [$english, $arabic]) {
        $arabic_body = get_theme_mod("kiyo_about_{$key}_ar") ?: $statement_copy[$key][1];
        $english_body = get_theme_mod("kiyo_about_{$key}_en") ?: $statement_copy[$key][0];
        if ($arabic_body && $english_body) {
            $statements[] = ['title' => kiyo_text($english, $arabic), 'ar' => $arabic_body, 'en' => $english_body];
        }
    }
    ?>
    <main id="main" class="kiyo-content kiyo-about">
        <?php if (post_password_required()) : ?>
            <div class="shell section"><?php the_content(); ?></div>
        <?php else : ?>
            <header class="kiyo-page-header">
                <div class="shell kiyo-about-hero">
                    <div>
                        <?php get_template_part('template-parts/page-heading', null, [
                            'title' => kiyo_text('An Egyptian brand that cares about the details.', 'ماركة مصرية بتهتم بالتفاصيل.'),
                            'breadcrumb' => kiyo_text('About us', 'عن كيو'),
                            'eyebrow' => 'About KIYO',
                            'description' => $intro !== '' ? $intro : kiyo_text('KIYO is a shoe care brand. We started with one box holding KIYO Clean foam, shoe cleaning brush and microfiber towel, and one simple question: what is the detail everyone skips?', 'KIYO ماركة للعناية بالكوتشي. بدأنا بعلبة واحدة فيها فوم كيو كلين وفرشة تنظيف الكوتشي وفوطة ميكروفايبر، وسؤال بسيط: إيه التفصيلة اللي كل الناس بتعدّيها؟'),
                        ]); ?>
                        <div class="kiyo-content-actions">
                            <a class="button" href="<?php echo esc_url($kit_url); ?>"><?php kiyo_out('See the kit', 'شوف الكيت'); ?></a>
                            <a class="button" href="<?php echo esc_url($contact); ?>"><?php kiyo_out('Send us a message', 'ابعتلنا رسالة'); ?></a>
                        </div>
                    </div>
                    <div class="kiyo-about-mosaic">
                        <?php if ($first_photo) : echo wp_get_attachment_image($first_photo, 'medium_large'); else : ?>
                            <div class="kiyo-about-photo-pending"><?php kiyo_out('[Photo pending]', '[الصورة لسه هتتضاف]'); ?></div>
                        <?php endif; ?>
                        <div class="kiyo-about-logo"><img src="<?php echo esc_url(get_theme_file_uri('assets/kiyo-wordmark.svg')); ?>" alt="KIYO" width="1604" height="480"></div>
                        <div class="kiyo-about-tagline" lang="en">CARE IN EVERY DETAIL</div>
                        <?php if ($second_photo) : echo wp_get_attachment_image($second_photo, 'medium_large'); else : ?>
                            <div class="kiyo-about-photo-pending"><?php kiyo_out('[Photo pending]', '[الصورة لسه هتتضاف]'); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </header>
            <section class="kiyo-about-why section">
                <div class="shell">
                    <p class="eyebrow" lang="en">WHY KIYO</p>
                    <p><?php kiyo_out('Shoes are something we choose with care.', 'الكوتشي مش بس حاجة بنلبسه. ده حاجة بنختارها بعناية.'); ?></p>
                </div>
            </section>
            <article class="shell section kiyo-about-editor">
                <h2><?php kiyo_out('Why KIYO?', 'ليه KIYO؟'); ?></h2>
                <?php if (trim($story) !== '') : ?>
                    <?php echo apply_filters('the_content', $story); ?>
                <?php else : ?>
                    <p><?php kiyo_out('Everyone has a pair they love. We pick them carefully, we pay for them, and we like to see them looking good.', 'كل واحد فينا عنده كوتشي بيحبّه. بنختاره بعناية، وبندفع فيه، وبنحب نشوفه شكله حلو.'); ?></p>
                    <p><?php kiyo_out('When we started trying the care products on the market, we found plenty of choices. But something felt missing: attention to the small details, and simplicity in use.', 'لما بدأنا نجرّب منتجات العناية الموجودة في السوق، لقينا اختيارات كتير. بس حسّينا إن في حاجة ناقصة: الاهتمام بالتفاصيل الصغيرة، والبساطة في الاستخدام.'); ?></p>
                    <p><?php kiyo_out('So KIYO was born. A short name, a calm box, and a ready-to-use KIYO Clean foam that comes with a shoe cleaning brush and a microfiber towel. No complications.', 'ومن هنا اتولدت KIYO. اسم قصير، علبة بسيطة، وفوم كيو كلين جاهز للاستخدام مع فرشة تنظيف الكوتشي وفوطة ميكروفايبر. من غير تعقيد.'); ?></p>
                <?php endif; ?>
                <?php if ($founder_line) : ?><blockquote><?php echo esc_html($founder_line); ?></blockquote><?php endif; ?>
                <p><?php kiyo_out('KIYO is just getting started. We learn from every order and every note, and every note from you gets read.', 'KIYO لسه بتبدأ. بنتعلّم من كل طلب وكل ملاحظة، وكل ملاحظة منك بتتقري.'); ?></p>
                <p><strong><?php kiyo_out('Care In Every Detail', 'العناية في كل تفصيلة.'); ?></strong></p>
            </article>
            <section class="shell section">
                <h2><?php kiyo_out('What do we care about at KIYO?', 'بنهتم بإيه في KIYO؟'); ?></h2>
                <ul class="kiyo-content-cards kiyo-about-box">
                    <li><span aria-hidden="true">01</span><h3><?php kiyo_out('Plain words', 'الكلام'); ?></h3><p><?php kiyo_out('We say what we do, and that’s it. No exaggeration.', 'بنقول اللي بنعمله، وبس. من غير مبالغة.'); ?></p></li>
                    <li><span aria-hidden="true">02</span><h3><?php kiyo_out('Simple use', 'الاستخدام'); ?></h3><p><?php kiyo_out('A ready-to-use foam and five steps you’ll remember from the first time.', 'فوم جاهز للاستخدام وخمس خطوات هتفتكرهم من أول مرة.'); ?></p></li>
                    <li><span aria-hidden="true">03</span><h3><?php kiyo_out('People', 'الناس'); ?></h3><p><?php kiyo_out('We listen. Every note from you gets read.', 'بنسمعك. كل ملاحظة منك بتتقري.'); ?></p></li>
                </ul>
            </section>
            <?php if ($statements) : ?>
                <section class="shell section">
                    <h2><?php kiyo_out('Vision and mission', 'الرؤية والرسالة'); ?></h2>
                    <div class="kiyo-content-cards kiyo-about-statements">
                        <?php foreach ($statements as $statement) : ?>
                            <article>
                                <h3><?php echo esc_html($statement['title']); ?></h3>
                                <p lang="ar" dir="rtl"><?php echo esc_html($statement['ar']); ?></p>
                                <p lang="en" dir="ltr"><?php echo esc_html($statement['en']); ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
            <section class="shell section">
                <h2><?php kiyo_out('Inside the KIYO box', 'جوه علبة KIYO'); ?></h2>
                <ul class="kiyo-content-cards kiyo-about-box">
                    <li><h3><?php kiyo_out('KIYO Clean foam 150 ml', 'فوم كيو كلين 150 مل'); ?></h3><p><?php kiyo_out('A ready-to-use foam, no preparation.', 'فوم جاهز للاستخدام، من غير تحضير.'); ?></p></li>
                    <li><h3><?php kiyo_out('Shoe Cleaning Brush', 'فرشة تنظيف الكوتشي'); ?></h3><p><?php kiyo_out('For moving the foam gently, even in tight spots.', 'لتحريك الفوم برفق، حتى في الأماكن الضيقة.'); ?></p></li>
                    <li><h3><?php kiyo_out('Microfiber Towel', 'فوطة ميكروفايبر'); ?></h3><p><?php kiyo_out('For the final wipe.', 'للمسحة الأخيرة.'); ?></p></li>
                </ul>
                <a class="button" href="<?php echo esc_url($kit_url); ?>"><?php kiyo_out('See the kit', 'شوف الكيت'); ?></a>
            </section>
            <section class="section kiyo-content-banner">
                <div class="shell">
                    <h2><?php kiyo_out('Your shoes say something about you.', 'كوتشك بيحكي عنك.'); ?></h2>
                    <?php if (array_filter($social)) : ?>
                        <ul class="kiyo-content-actions kiyo-about-social">
                            <?php foreach (array_filter($social) as $label => $url) : ?>
                                <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>
    <?php
endwhile;
get_footer();


