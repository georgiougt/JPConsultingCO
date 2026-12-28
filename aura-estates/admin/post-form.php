<?php
/** /admin/post-form.php — write or edit one article. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/layout.php';

auth_require();

$id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;
$post   = $isEdit ? post_find($id) : null;

if ($isEdit && !$post) {
    flash('That article no longer exists.', 'error');
    redirect('/admin/posts');
}

$categories = ['Market update', 'Residency', 'Guides', 'Locations', 'News'];
if ($post && !in_array($post['category'], $categories, true)) {
    $categories[] = (string) $post['category'];
}

$form = $post ?? [
    'title'        => '',
    'category'     => 'Market update',
    'excerpt'      => '',
    'body'         => '',
    'image'        => '',
    'author'       => site('name'),
    'status'       => 'draft',
    'published_at' => date('Y-m-d'),
];

$errors  = [];
$problem = admin_post_problem();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST) {
    $form = [
        'title'        => input_string($_POST, 'title'),
        'category'     => input_string($_POST, 'category') ?: 'Market update',
        'excerpt'      => input_string($_POST, 'excerpt'),
        'body'         => input_string($_POST, 'body'),
        'image'        => (string) ($post['image'] ?? ''),
        'author'       => input_string($_POST, 'author') ?: site('name'),
        'status'       => input_string($_POST, 'status') === 'published' ? 'published' : 'draft',
        'published_at' => input_string($_POST, 'published_at') ?: date('Y-m-d'),
    ];

    if ($problem === '') {
        if ($form['title'] === '') {
            $errors['title'] = 'A title is required.';
        }
        if ($form['excerpt'] === '') {
            $errors['excerpt'] = 'The standfirst appears on the blog index — it is required.';
        }
        if (mb_strlen($form['body']) < 50) {
            $errors['body'] = 'The article body is too short.';
        }
        $day = DateTimeImmutable::createFromFormat('!Y-m-d', $form['published_at']);
        if (!$day || $day->format('Y-m-d') !== $form['published_at']) {
            $errors['published_at'] = 'That is not a date we can read. Write it as 2026-12-31.';
        }

        // Last, and only when the rest is in order: nothing is written to disk for a
        // form that goes back, and the old picture goes only after the save.
        $sent  = count(upload_files('image'));
        $added = $errors ? ['paths' => [], 'error' => ''] : upload_store('image', $form['title'] ?: 'article');
        if ($added['error'] !== '') {
            $errors['image'] = $added['error'];
        }
        if ($errors && $sent > 0) {
            $errors['image'] = trim(($errors['image'] ?? '') . ' Please choose the picture again: a browser does not keep it.');
        }

        if (!$errors) {
            $previous      = $form['image'];
            $form['image'] = $added['paths'][0] ?? $previous;
            // The address changes only with the title, the time only with the day.
            $form['slug'] = $isEdit && $form['title'] === $post['title']
                ? $post['slug']
                : post_unique_slug($form['title'], $isEdit ? $id : null);
            $form['published_at'] = $isEdit && str_starts_with((string) $post['published_at'], $form['published_at'])
                ? $post['published_at']
                : $day->format('Y-m-d H:i:s');

            try {
                $savedId = db_transaction(static function () use ($form, $isEdit, $id): int {
                    $savedId = post_save($form, $isEdit ? $id : null);
                    translations_save_request('post', $savedId, $_POST);

                    return $savedId;
                });
            } catch (Throwable $e) {
                upload_discard($added['paths']);
                throw $e;
            }
            if ($added['paths']) {
                upload_delete($previous);
            }

            flash(match (true) {
                $form['status'] === 'draft'      => 'Saved “' . $form['title'] . '” as a draft. It is not on the site yet.',
                $form['published_at'] > now()    => 'Saved “' . $form['title'] . '”. It will appear on ' . $day->format('j F Y') . '.',
                default                          => 'Saved “' . $form['title'] . '”. It is on the site.',
            });

            redirect(input_string($_POST, 'save_and_continue') !== ''
                ? '/admin/post-form.php?id=' . $savedId
                : '/admin/posts');
        }
    }
}

// Translation panel state: submitted values survive a failed save.
$translationValues = translations_for_form('post', (int) ($isEdit ? $id : 0), $_POST);

admin_page(
    [
        'title'   => $isEdit ? 'Edit article' : 'Write an article',
        'heading' => $isEdit ? ($form['title'] ?: 'Edit article') : 'Write an article',
        'actions' => '<a href="' . e(url('/admin/posts')) . '" class="rounded-full border border-stone-300 px-5 py-2.5 text-sm font-medium text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">Back to the list</a>',
    ],
    static function () use ($form, $errors, $problem, $categories, $isEdit, $translationValues): void {
        $err = static fn (string $key): string => isset($errors[$key])
            ? '<p class="mt-1.5 text-xs font-medium text-red-700">' . e($errors[$key]) . '</p>'
            : '';
        $ring = static fn (string $key): string => isset($errors[$key]) ? 'border-red-400' : '';
        ?>

        <?php admin_problem_box($errors ? 'Nothing was saved — please correct the fields marked below.' : $problem); ?>

        <form method="post" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1.7fr)_minmax(0,1fr)]">
            <?= csrf_field() ?>

            <div class="space-y-6">
                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <label class="block">
                        <span class="adm-label">Title</span>
                        <input type="text" name="title" required value="<?= e((string) $form['title']) ?>"
                               class="adm-input <?= $ring('title') ?>">
                        <?= $err('title') ?>
                    </label>

                    <label class="mt-5 block">
                        <span class="adm-label">Standfirst</span>
                        <textarea name="excerpt" rows="3" required
                                  placeholder="One or two sentences summarising the piece."
                                  class="adm-input <?= $ring('excerpt') ?>"><?= e((string) $form['excerpt']) ?></textarea>
                        <?= $err('excerpt') ?>
                    </label>

                    <label class="mt-5 block">
                        <span class="adm-label">Article</span>
                        <textarea name="body" rows="22" required
                                  class="adm-input <?= $ring('body') ?>" style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .8125rem; line-height: 1.7;"><?= e((string) $form['body']) ?></textarea>
                        <?= $err('body') ?>
                    </label>

                    <div class="mt-3 rounded-lg bg-stone-50 px-4 py-3 text-xs leading-relaxed text-stone-600">
                        <strong class="font-semibold text-stone-800">Formatting:</strong>
                        leave a blank line between paragraphs. Start a line with
                        <code class="rounded bg-white px-1 py-0.5 ring-1 ring-stone-200">##&nbsp;</code> for a subheading
                        or <code class="rounded bg-white px-1 py-0.5 ring-1 ring-stone-200">&gt;&nbsp;</code> for a pull quote.
                        HTML is escaped, not rendered.
                    </div>
                </section>

                <?php render(__DIR__ . '/partials/translations.php', [
                    'entity'  => 'post',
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
                        <span class="adm-label">Category</span>
                        <select name="category" class="adm-input cursor-pointer">
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= e($category) ?>" <?= $form['category'] === $category ? 'selected' : '' ?>><?= e($category) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label class="mt-5 block">
                        <span class="adm-label">Publication date</span>
                        <input type="date" name="published_at"
                               value="<?= e(substr((string) $form['published_at'], 0, 10)) ?>"
                               class="adm-input <?= $ring('published_at') ?>">
                        <?= $err('published_at') ?>
                        <span class="mt-1.5 block text-xs text-stone-500">A published article with a later date appears on that day.</span>
                    </label>

                    <label class="mt-5 block">
                        <span class="adm-label">Author</span>
                        <input type="text" name="author" value="<?= e((string) $form['author']) ?>" class="adm-input">
                    </label>

                    <div class="mt-6 space-y-2 border-t border-stone-100 pt-5">
                        <button type="submit" class="w-full rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
                            <?= $isEdit ? 'Save changes' : 'Save article' ?>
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
                        <img id="post-image-preview" src="<?= e(image_url((string) $form['image'], 600, 375)) ?>" alt=""
                             class="h-full w-full object-cover">
                    </div>
                    <label class="mt-4 block">
                        <span class="adm-label">Replace the image</span>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" data-photos="post-image-preview"
                               class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-full file:border-0 file:bg-stone-900 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-stone-800">
                        <?= $err('image') ?>
                        <span class="mt-2 block text-xs text-stone-500">JPEG, PNG or WebP, up to <?= e(upload_size_label(upload_limit())) ?>. Resized for the web.</span>
                    </label>
                </section>
            </aside>
        </form>
        <?php admin_upload_script(); ?>
        <?php
    }
);
