<?php
/** /blog — market updates, guides and area notes. */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

$category   = trim((string) ($_GET['category'] ?? ''));
$categories = post_categories();
$posts      = posts_published(0, $category);

$lead = $category === '' && $posts ? array_shift($posts) : null;

page(
    [
        'title'       => page_title(t('blog.head')),
        'description' => t('blog.description'),
        'schema'      => [
            breadcrumb_schema([
                ['name' => t('property.home'), 'path' => '/'],
                ['name' => t('nav.blog'), 'path' => '/blog'],
            ]),
        ],
        'header'      => 'solid',
        'canonical'   => '/blog',
        // One category is a slice of this page, like a filtered register.
        'robots'      => $category !== '' ? 'noindex, follow' : '',
        'image'       => 'https://images.pexels.com/photos/2062426/pexels-photo-2062426.jpeg',
    ],
    static function () use ($posts, $lead, $categories, $category): void {
        render(__DIR__ . '/partials/page-hero.php', [
            'eyebrow' => t('blog.eyebrow'),
            'title'   => t('blog.h1'),
            'lede'    => t('blog.lede'),
            'image'   => 'https://images.pexels.com/photos/2062426/pexels-photo-2062426.jpeg',
        ]);
        ?>

        <section class="bg-stone-50 py-14 sm:py-20">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">

                <!-- Category filter -->
                <?php if ($categories): ?>
                    <ul class="flex flex-wrap gap-2 border-b border-stone-200 pb-8">
                        <li>
                            <a href="<?= e(url('/blog')) ?>"
                               class="inline-block rounded-full px-4 py-2 text-sm font-medium transition-colors <?= $category === '' ? 'bg-stone-900 text-white' : 'border border-stone-300 text-stone-700 hover:border-brand-600 hover:text-brand-700' ?>">
                                <?= e(t('blog.all')) ?>
                            </a>
                        </li>
                        <?php foreach ($categories as $name): ?>
                            <li>
                                <a href="<?= e(url('/blog')) ?>?category=<?= e(rawurlencode($name)) ?>"
                                   class="inline-block rounded-full px-4 py-2 text-sm font-medium transition-colors <?= $category === $name ? 'bg-stone-900 text-white' : 'border border-stone-300 text-stone-700 hover:border-brand-600 hover:text-brand-700' ?>">
                                    <?= e(category_label($name)) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <!-- Lead article -->
                <?php if ($lead): ?>
                    <article class="group mt-12 grid gap-8 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200 lg:grid-cols-2">
                        <div class="aspect-[16/10] overflow-hidden bg-sand-100 lg:aspect-auto lg:h-full">
                            <img src="<?= e(image_url($lead['image'], 1000, 700)) ?>" alt="" width="1000" height="700" loading="lazy" decoding="async"
                                 class="h-full w-full object-cover transition-transform duration-600 group-hover:scale-105">
                        </div>
                        <div class="flex flex-col justify-center p-8 lg:py-12 lg:pr-12">
                            <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-brand-700">
                                <?= e(category_label($lead['category'])) ?> &middot; <?= e(format_date($lead['published_at'])) ?>
                            </p>
                            <h2 class="mt-4 font-display text-3xl font-medium leading-tight text-stone-900 transition-colors group-hover:text-brand-700 sm:text-4xl">
                                <a href="<?= e(post_url($lead)) ?>"<?= fallback_lang($lead, 'title') ?>><?= e($lead['title']) ?></a>
                            </h2>
                            <p class="mt-4 text-base leading-relaxed text-stone-600"<?= fallback_lang($lead, 'excerpt') ?>><?= e($lead['excerpt']) ?></p>
                            <p class="mt-6 text-xs uppercase tracking-wider text-stone-500">
                                <?= e(t_plural('blog.read_time', reading_time($lead['body']))) ?>
                            </p>
                        </div>
                    </article>
                <?php endif; ?>

                <?php if (!$posts && !$lead): ?>
                    <p class="mt-16 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-20 text-center text-sm text-stone-600">
                        <?= e(t('blog.empty')) ?>
                    </p>
                <?php endif; ?>

                <!-- The rest -->
                <?php if ($posts): ?>
                    <div class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($posts as $post): ?>
                            <article class="group relative flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200/70 transition-all duration-400 hover:-translate-y-1 hover:shadow-xl">
                                <div class="aspect-[16/10] overflow-hidden bg-sand-100">
                                    <img src="<?= e(image_url($post['image'], 700, 440)) ?>" alt="" width="700" height="440" loading="lazy" decoding="async"
                                         class="h-full w-full object-cover transition-transform duration-600 group-hover:scale-110">
                                </div>
                                <div class="flex flex-1 flex-col p-6">
                                    <p class="text-[0.65rem] font-semibold uppercase tracking-wider text-brand-700">
                                        <?= e(category_label($post['category'])) ?>
                                    </p>
                                    <h3 class="mt-2 font-display text-xl font-medium leading-snug text-stone-900 transition-colors group-hover:text-brand-700">
                                        <a href="<?= e(post_url($post)) ?>"<?= fallback_lang($post, 'title') ?> class="after:absolute after:inset-0">
                                            <?= e($post['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="mt-3 flex-1 text-sm leading-relaxed text-stone-600"<?= fallback_lang($post, 'excerpt') ?>><?= e($post['excerpt']) ?></p>
                                    <p class="mt-5 border-t border-stone-100 pt-4 text-xs text-stone-500">
                                        <?= e(format_date($post['published_at'])) ?>
                                        &middot; <?= e(t_plural('blog.read_time', reading_time($post['body']))) ?>
                                    </p>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }
);
