<?php
/**
 * Projekt-Karte für die Projektübersicht.
 * Ruhezustand: Titelbild in Schwarzweiss (per CSS-Filter), ohne Titel.
 * Hover / Fokus / aktiv (Touch): Bild farbig, Karte wird grösser, Titel, Lead und Links erscheinen darüber.
 */
$project = $args['data'];
$has_image = !empty($project['image']['src']);
$sizes = '(max-width: 768px) 70vw, 24vw';
?>

<li class="project-card<?= $has_image ? '' : ' is-empty' ?>" data-scroll-item style="--image-position: <?= esc_attr($project['image_position']) ?>">
    <article class="project-card-inner">
        <div class="info">
            <h3 class="info-title"><?= esc_html($project['title']) ?></h3>
            <?php if (!empty($project['categories'])) : ?>
                <p class="info-categories"><?= esc_html(implode(' · ', $project['categories'])) ?></p>
            <?php endif; ?>
            <?php if (!empty($project['lead'])) : ?>
                <div class="info-text"><?= format_rich_text($project['lead']) ?></div>
            <?php endif; ?>
            <div class="info-links">
                <a class="info-link" href="<?= esc_url($project['url']) ?>">Mehr erfahren</a>
                <?php if (!empty($project['link'])) : ?>
                    <a class="info-link" href="<?= esc_url($project['link']) ?>" target="_blank" rel="noopener"><?= esc_html($project['link_label']) ?> ↗</a>
                <?php endif; ?>
            </div>
        </div>

        <a class="media" href="<?= esc_url($project['url']) ?>" aria-label="<?= esc_attr($project['title']) ?>">
            <?php if ($has_image) : ?>
                <?= get_media_image_tag($project['image'], 'image', $sizes) ?>
            <?php endif; ?>
        </a>
    </article>
</li>
