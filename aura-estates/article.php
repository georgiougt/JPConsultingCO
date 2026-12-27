<?php
/** /blog/<slug> — one blog article. */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$post = $slug !== '' ? post_find_by_slug($slug) : null;

if (!$post) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// Articles live under /blog/<slug>; the old /article?slug=… form redirects.
if ($_SERVER['REQUEST_METHOD'] === 'GET' && current_path() !== '/blog/' . $post['slug']) {
    header('Location: ' . post_url($post), true, 301);
    exit;
}

$more = array_slice(array_filter(
    posts_published(4),
    static fn (array $other): bool => $other['id'] !== $post['id']
), 0, 3);

page(
    [
        'title'       => page_title($post['title']),
        'description' => $post['excerpt'],
        'schema'      => [
            article_schema($post),
            breadcrumb_schema([
                ['name' => t('property.home'), 'path' => '/'],
                ['name' => t('nav.blog'), 'path' => '/blog'],
                ['name' => $post['title'], 'path' => '/blog/' . $post['slug']],
            ]),
        ],
        'header'      => 'solid',
        'canonical'   => '/blog/' . $post['slug'],
        // English text under a Russian or Greek address is a copy of the
        // English page until somebody translates it.
        'robots'      => in_array(current_locale(), untranslated_locales('/blog/' . $post['slug']), true)
            ? 'noindex, follow'
            : '',
        'image'       => $post['image'],
        'type'        => 'article',
    ],
    static function () use ($post, $more): void {
        ?>
        <article>
            <header class="bg-stone-900">
                <div class="mx-auto max-w-3xl px-5 pb-12 pt-16 text-center sm:px-8 sm:pb-16 sm:pt-20">
                    <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-sand-300">
                        <?= e(category_label($post['category'])) ?>
                    </p>
                    <h1 class="mt-5 font-display text-4xl font-medium leading-tight text-white sm:text-5xl"<?= fallback_lang($post, 'title') ?>>
                        <?= e($post['title']) ?>
                    </h1>
                    <p class="mt-6 text-sm text-stone-400">
                        <?= e($post['author']) ?> &middot;
                        <?= e(format_date($post['published_at'])) ?> &middot;
                        <?= e(t_plural('blog.read_time', reading_time($post['body']))) ?>
                    </p>
                </div>

                <div class="mx-auto max-w-5xl px-5 sm:px-8">
                    <div class="aspect-[16/9] overflow-hidden rounded-2xl">
                        <img src="<?= e(image_url($post['image'], 1400, 790)) ?>" alt=""
                             width="1400" height="790" fetchpriority="high" decoding="async"
                             class="h-full w-full object-cover">
                    </div>
                </div>
                <div class="h-16 sm:h-20"></div>
            </header>

            <div class="-mt-16 bg-stone-50 pb-20 pt-20 sm:-mt-20 sm:pb-24">
                <div class="mx-auto max-w-3xl px-5 sm:px-8">
                    <p class="font-display text-xl leading-relaxed text-stone-800 sm:text-2xl"<?= fallback_lang($post, 'excerpt') ?>>
                        <?= e($post['excerpt']) ?>
                    </p>
                    <div class="mt-8 border-t border-stone-200 pt-2">
                        <?php render(__DIR__ . '/partials/untranslated.php', ['record' => $post]); ?>
                        <div<?= fallback_lang($post, 'body') ?>><?= post_body_html($post['body']) ?></div>
                    </div>

                    <div class="mt-14 rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-stone-200">
                        <h2 class="font-display text-2xl font-medium text-stone-900"><?= e(t('article.cta_title')) ?></h2>
                        <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-stone-600">
                            <?= e(t('article.cta_lede')) ?>
                        </p>
                        <a href="<?= e(url('/contact')) ?>"
                           class="mt-6 inline-flex rounded-full bg-brand-600 px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
                            <?= e(t('article.cta_button')) ?>
                        </a>
                    </div>
                </div>
            </div>
        </article>

        <?php if ($more): ?>
            <section class="reveal border-t border-stone-200 bg-white py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                    <h2 class="font-display text-3xl font-medium text-stone-900"><?= e(t('article.more')) ?></h2>
                    <div class="mt-10 grid gap-7 sm:grid-cols-3">
                        <?php foreach ($more as $other): ?>
                            <article class="group relative">
                                <div class="aspect-[16/10] overflow-hidden rounded-xl bg-sand-100">
                                    <img src="<?= e(image_url($other['image'], 600, 375)) ?>" alt="" width="600" height="375" loading="lazy" decoding="async"
                                         class="h-full w-full object-cover transition-transform duration-600 group-hover:scale-110">
                                </div>
                                <p class="mt-4 text-[0.65rem] font-semibold uppercase tracking-wider text-brand-700"><?= e(category_label($other['category'])) ?></p>
                                <h3 class="mt-1.5 font-display text-lg font-medium leading-snug text-stone-900 transition-colors group-hover:text-brand-700">
                                    <a href="<?= e(post_url($other)) ?>"<?= fallback_lang($other, 'title') ?> class="after:absolute after:inset-0">
                                        <?= e($other['title']) ?>
                                    </a>
                                </h3>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
        <?php
    }
);
