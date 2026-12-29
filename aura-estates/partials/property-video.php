<?php
/**
 * The film of a listing. Only a still picture is loaded; the video itself is
 * fetched when someone presses play. Without script it is a link to the file.
 *
 * @var array $property
 */
$poster = (string) $property['video_poster'] !== '' ? $property['video_poster'] : $property['image'];
?>
<h2 class="mt-12 font-display text-2xl font-medium text-stone-900"><?= e(t('property.video')) ?></h2>
<div id="video" class="mt-5 scroll-mt-24 overflow-hidden rounded-2xl bg-stone-900" data-video>
    <a href="<?= e(base_url() . '/' . $property['video']) ?>" class="group relative block aspect-video">
        <img src="<?= e(image_url($poster, 1200, 675)) ?>" alt="" loading="lazy" decoding="async" class="h-full w-full object-contain">
        <span class="absolute inset-0 flex items-center justify-center bg-stone-900/25 transition-colors group-hover:bg-stone-900/10">
            <span class="flex h-20 w-20 items-center justify-center rounded-full bg-white text-stone-900 shadow-xl transition-transform duration-300 group-hover:scale-105">
                <svg class="ml-1 h-8 w-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.6v14.8a.8.8 0 0 0 1.2.7l12-7.4a.8.8 0 0 0 0-1.4l-12-7.4A.8.8 0 0 0 7 4.6Z" /></svg>
            </span>
        </span>
        <span class="sr-only"><?= e(t('property.video_play')) ?></span>
    </a>
</div>
