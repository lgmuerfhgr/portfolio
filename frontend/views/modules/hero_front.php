<?php
/**
 * Hero Startseite: ein Bild (SVG, PNG, JPG) oder ein Video / eine Animation (MP4).
 * Ein Video startet automatisch ohne Ton, läuft einmal und bleibt am Ende stehen.
 */
$data = $args['data'];
$media = $data['media'] ?? false;
$is_video = !empty($media['type']) && str_starts_with($media['type'], 'video/');
?>

<section data-module="hero-front"<?= get_module_id_attr($data) ?>>
    <h1 class="visually-hidden"><?= esc_html(get_bloginfo('name')) ?></h1>
    <?php if (!empty($media['src'])) : ?>
        <div class="hero-media">
            <?php if ($is_video) : ?>
                <video
                    class="hero-video"
                    src="<?= esc_url($media['src']) ?>"
                    autoplay muted playsinline preload="auto"
                    aria-label="<?= esc_attr($media['alt'] ?: get_bloginfo('name')) ?>"
                ></video>
            <?php else : ?>
                <?= get_media_image_tag($media, 'image', '100vw', false) ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
