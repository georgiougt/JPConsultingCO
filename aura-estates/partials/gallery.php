<?php
/**
 * A listing's photographs: cover first, then a mosaic (a swipeable strip on a
 * phone). Every one is a link to the full photograph; app.js turns those links
 * into a viewer. Layout per number of photographs is in assets/tailwind.src.css.
 *
 * @var array $property  a hydrated row from the properties table
 */
$photos = property_images($property) ?: [''];
$total  = count($photos);
$name   = $property['title'] . ', ' . $property['location'];

// 1, 2, 3 (also 4) and 5 (or more) are the layouts there are.
$layout = match (true) {
    $total >= 5 => 5,
    $total >= 3 => 3,
    default     => $total,
};
?>
<div class="relative"
     <?php if ($photos[0] !== ''): ?>
     data-gallery
     data-title="<?= e(t('gallery.title', ['name' => $property['title']])) ?>"
     data-close="<?= e(t('gallery.close')) ?>"
     data-prev="<?= e(t('gallery.previous')) ?>"
     data-next="<?= e(t('gallery.next')) ?>"
     <?php endif; ?>>
    <ul class="gallery -mx-5 scroll-px-5 px-5 sm:mx-0 sm:px-0" data-count="<?= $layout ?>">
        <?php foreach ($photos as $i => $photo): ?>
            <?php
            $alt = $total > 1 ? t('gallery.photo', ['name' => $name, 'number' => $i + 1, 'total' => $total]) : $name;
            ?>
            <li>
                <?php if ($photo === ''): ?>
                    <img src="<?= e(image_url('', 1800, 900)) ?>" alt="" class="h-full w-full object-cover">
                <?php else: ?>
                    <a href="<?= e(image_url($photo, 1920, 1280)) ?>">
                        <img src="<?= e($i === 0 ? image_url($photo, 1800, $total === 1 ? 900 : 1200) : image_url($photo, 900, 675)) ?>"
                             <?php if ($i === 0): ?>srcset="<?= e(image_url($photo, 900, $total === 1 ? 450 : 600)) ?> 900w, <?= e(image_url($photo, 1800, $total === 1 ? 900 : 1200)) ?> 1800w"
                             sizes="<?= $total === 1 ? '100vw' : '(min-width: 640px) 62vw, 90vw' ?>"<?php endif; ?>
                             alt="<?= e($alt) ?>"
                             <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?> decoding="async">
                    </a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <?php if ($property['video'] !== ''): ?>
        <a href="#video" data-video-open
           class="absolute bottom-3 left-3 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2.5 text-xs font-semibold text-stone-900 shadow-lg transition-colors hover:bg-sand-100 sm:bottom-4 sm:left-4">
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.6v14.8a.8.8 0 0 0 1.2.7l12-7.4a.8.8 0 0 0 0-1.4l-12-7.4A.8.8 0 0 0 7 4.6Z" /></svg>
            <?= e(t('property.video_watch')) ?>
        </a>
    <?php endif; ?>

    <?php if ($total > 1): ?>
        <button type="button" data-gallery-open
                class="js-only absolute bottom-3 right-3 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2.5 text-xs font-semibold text-stone-900 shadow-lg transition-colors hover:bg-sand-100 sm:bottom-4 sm:right-4">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v14H4zM4 15l4.5-4.5L13 15l3-3 4 4M15.5 9h.01" />
            </svg>
            <?= e(t('gallery.view_all', ['count' => $total])) ?>
        </button>
    <?php endif; ?>
</div>
