<?php
defined('ABSPATH') || exit;

$title = $args['title'];
$highlight = $args['highlight'] ?? '';
$eyebrow = $args['eyebrow'] ?? '';
$description = $args['description'] ?? '';
?>
<div class="kiyo-page-heading">
    <nav class="kiyo-page-breadcrumb" aria-label="<?php kiyo_out('Breadcrumb', 'مسار الصفحة'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php kiyo_out('Home', 'الرئيسية'); ?></a>
        <span aria-hidden="true">/</span>
        <span aria-current="page"><?php echo esc_html($args['breadcrumb'] ?? trim("$title $highlight")); ?></span>
    </nav>
    <?php if ($eyebrow !== '') : ?>
        <p class="kiyo-page-eyebrow" lang="en"><?php echo esc_html($eyebrow); ?></p>
    <?php endif; ?>
    <h1><?php if ($highlight !== '') : ?><?php echo esc_html($title); ?> <span><?php echo esc_html($highlight); ?></span><?php else : ?><span><?php echo esc_html($title); ?></span><?php endif; ?></h1>
    <?php if ($description !== '') : ?>
        <p class="kiyo-page-description"><?php echo esc_html($description); ?></p>
    <?php endif; ?>
</div>
