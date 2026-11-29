<?php
/** /admin/location-form.php — edit one district landing page. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/layout.php';

auth_require();

$id       = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$location = $id > 0 ? location_find($id) : null;

if (!$location) {
    flash('That area guide does not exist.', 'error');
    redirect('/admin/locations');
}

$form   = $location;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $form = array_merge($location, [
        'title'            => trim((string) ($_POST['title'] ?? '')),
        'intro'            => trim((string) ($_POST['intro'] ?? '')),
        'body'             => trim((string) ($_POST['body'] ?? '')),
        'meta_description' => trim((string) ($_POST['meta_description'] ?? '')),
        'status'           => ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft',
        'sort_order'       => (int) ($_POST['sort_order'] ?? 0),
        'image'            => trim((string) ($_POST['image_existing'] ?? '')),
    ]);

    if ($form['title'] === '') {
        $errors['title'] = 'A title is required — it is the page\'s <h1> and its search result heading.';
    }
    if ($form['intro'] === '') {
        $errors['intro'] = 'The opening line appears under the heading and in the share card.';
    }
    if (mb_strlen($form['meta_description']) > 165) {
        $errors['meta_description'] = 'Search engines cut this off around 160 characters.';
    }

    $words = str_word_count(strip_tags($form['body']));
    if ($form['status'] === 'published' && $words < 150) {
        $errors['body'] = "This page has {$words} words. Publishing it this thin is worse for the site than "
            . 'leaving it as a draft — search engines treat near-empty location pages as spam.';
    }

    $upload = upload_store($_FILES['image'] ?? null, 'area-' . $form['slug']);
    if ($upload && isset($upload['error'])) {
        $errors['image'] = $upload['error'];
    } elseif ($upload && isset($upload['path'])) {
        upload_delete((string) $location['image']);
        $form['image'] = $upload['path'];
    }

    if (!$errors) {
        location_save($form, $id);
        translations_save_request('location', $id, $_POST);
        flash('Saved “' . $form['title'] . '”.');

        redirect(($_POST['save_and_continue'] ?? '') !== ''
            ? '/admin/location-form.php?id=' . $id
            : '/admin/locations');
    }
}

$stats = location_stats((string) $location['district']);

// Translation panel state: submitted values survive a failed save.
$translationValues = translations_for_form('location', (int) ($id), $_POST);

admin_page(
    [
        'title'   => 'Edit area guide',
        'heading' => $form['title'] ?: 'Edit area guide',
        'lede'    => '/property-for-sale/' . $location['slug'],
        'actions' => '<a href="' . e(url('/admin/locations')) . '" class="rounded-full border border-stone-300 px-5 py-2.5 text-sm font-medium text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">Back to the list</a>',
    ],
    static function () use ($form, $errors, $stats, $translationValues): void {
        $err = static fn (string $key): string => isset($errors[$key])
            ? '<p class="mt-1.5 text-xs font-medium text-red-700">' . $errors[$key] . '</p>'
            : '';
        $ring = static fn (string $key): string => isset($errors[$key]) ? 'border-red-400' : '';
        $words = str_word_count(strip_tags((string) $form['body']));
        ?>

        <?php if ($errors): ?>
            <p role="alert" class="mb-6 rounded-xl bg-red-50 px-5 py-4 text-sm font-medium text-red-800 ring-1 ring-red-200">
                Nothing was saved — please correct the fields marked below.
            </p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[1.7fr_1fr]">
            <?= csrf_field() ?>
            <input type="hidden" name="image_existing" value="<?= e((string) $form['image']) ?>">

            <div class="space-y-6">
                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <label class="block">
                        <span class="adm-label">Page title (the h1)</span>
                        <input type="text" name="title" required value="<?= e((string) $form['title']) ?>" class="adm-input <?= $ring('title') ?>">
                        <?= $err('title') ?>
                    </label>

                    <label class="mt-5 block">
                        <span class="adm-label">Opening line</span>
                        <textarea name="intro" rows="2" required class="adm-input <?= $ring('intro') ?>"><?= e((string) $form['intro']) ?></textarea>
                        <?= $err('intro') ?>
                        <span class="mt-1.5 block text-xs text-stone-500">One sentence under the heading. Also used on the share card.</span>
                    </label>

                    <label class="mt-5 block">
                        <span class="adm-label">The guide <span class="font-normal normal-case tracking-normal text-stone-400">(<?= (int) $words ?> words)</span></span>
                        <textarea name="body" rows="24" class="adm-input <?= $ring('body') ?>"
                                  style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .8125rem; line-height: 1.7;"><?= e((string) $form['body']) ?></textarea>
                        <?= $err('body') ?>
                    </label>

                    <div class="mt-3 rounded-lg bg-stone-50 px-4 py-3 text-xs leading-relaxed text-stone-600">
                        <strong class="font-semibold text-stone-800">Formatting:</strong>
                        blank line between paragraphs,
                        <code class="rounded bg-white px-1 py-0.5 ring-1 ring-stone-200">##&nbsp;</code> for a subheading,
                        <code class="rounded bg-white px-1 py-0.5 ring-1 ring-stone-200">&gt;&nbsp;</code> for a pull quote.
                        <br>
                        <strong class="font-semibold text-stone-800">What to write:</strong>
                        what the market there is actually like, who buys and why, which areas suit whom, and what
                        you would warn a buyer about. Aim for 400 words or more of things that are only true of
                        this district.
                    </div>
                </section>

                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <label class="block">
                        <span class="adm-label">Search result description</span>
                        <textarea name="meta_description" rows="3" class="adm-input <?= $ring('meta_description') ?>"><?= e((string) $form['meta_description']) ?></textarea>
                        <?= $err('meta_description') ?>
                        <span class="mt-1.5 block text-xs text-stone-500">
                            The grey text under the link in Google. Around 150 characters.
                        </span>
                    </label>
                </section>

                <?php render(__DIR__ . '/partials/translations.php', [
                    'entity'  => 'location',
                    'english' => $form,
                    'values'  => $translationValues,
                ]); ?>
            </div>



            <aside class="space-y-6 lg:sticky lg:top-6 lg:self-start">
                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <h2 class="font-display text-lg font-medium text-stone-900">Publishing</h2>

                    <label class="mt-5 block">
                        <span class="adm-label">Status</span>
                        <select name="status" class="adm-input cursor-pointer">
                            <option value="draft" <?= $form['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= $form['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                        </select>
                    </label>

                    <label class="mt-5 block">
                        <span class="adm-label">Order</span>
                        <input type="number" name="sort_order" min="0" max="99" value="<?= (int) $form['sort_order'] ?>" class="adm-input">
                        <span class="mt-1.5 block text-xs text-stone-500">Lowest first, in the footer and the guide strip.</span>
                    </label>

                    <div class="mt-6 rounded-xl bg-sand-50 p-4 text-xs leading-relaxed text-stone-700 ring-1 ring-sand-200">
                        <p><strong class="font-semibold"><?= (int) $stats['total'] ?></strong> properties for sale in this district.</p>
                        <?php if ($stats['total'] < 3): ?>
                            <p class="mt-2 text-amber-800">
                                That is thin for a landing page. Consider leaving this as a draft until there is
                                more stock — the figures on the page come from the register, so an almost-empty
                                district looks empty to a visitor too.
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="mt-6 space-y-2 border-t border-stone-100 pt-5">
                        <button type="submit" class="w-full rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
                            Save changes
                        </button>
                        <button type="submit" name="save_and_continue" value="1"
                                class="w-full rounded-full border border-stone-300 px-6 py-3 text-sm font-medium text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">
                            Save and keep editing
                        </button>
                    </div>
                </section>

                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <h2 class="font-display text-lg font-medium text-stone-900">Header image</h2>
                    <div class="mt-4 aspect-[16/10] overflow-hidden rounded-xl bg-sand-100 ring-1 ring-stone-200">
                        <img id="loc-image-preview" src="<?= e(image_url((string) $form['image'], 600, 375)) ?>" alt=""
                             class="h-full w-full object-cover">
                    </div>
                    <label class="mt-4 block">
                        <span class="adm-label">Replace the image</span>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" id="loc-image-input"
                               class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-full file:border-0 file:bg-stone-900 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-stone-800">
                        <?= $err('image') ?>
                        <span class="mt-2 block text-xs text-stone-500">
                            A photograph of this district, not stock imagery, if at all possible.
                        </span>
                    </label>
                    <script>
                        (function () {
                            var input   = document.getElementById('loc-image-input');
                            var preview = document.getElementById('loc-image-preview');
                            input.addEventListener('change', function () {
                                if (input.files && input.files[0]) {
                                    preview.src = URL.createObjectURL(input.files[0]);
                                }
                            });
                        })();
                    </script>
                </section>
            </aside>
        </form>
        <?php
    }
);
