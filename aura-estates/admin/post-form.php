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

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $form = [
        'title'        => trim((string) ($_POST['title'] ?? '')),
        'category'     => trim((string) ($_POST['category'] ?? 'Market update')),
        'excerpt'      => trim((string) ($_POST['excerpt'] ?? '')),
        'body'         => trim((string) ($_POST['body'] ?? '')),
        'image'        => trim((string) ($_POST['image_existing'] ?? '')),
        'author'       => trim((string) ($_POST['author'] ?? '')) ?: site('name'),
        'status'       => ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft',
        'published_at' => trim((string) ($_POST['published_at'] ?? '')) ?: date('Y-m-d'),
    ];

    if ($form['title'] === '') {
        $errors['title'] = 'A title is required.';
    }
    if ($form['excerpt'] === '') {
        $errors['excerpt'] = 'The standfirst appears on the blog index — it is required.';
    }
    if (mb_strlen($form['body']) < 50) {
        $errors['body'] = 'The article body is too short.';
    }
    if (!strtotime($form['published_at'])) {
        $errors['published_at'] = 'That is not a date we can read.';
    }

    $upload = upload_store($_FILES['image'] ?? null, slugify($form['title'] ?: 'article'));
    if ($upload && isset($upload['error'])) {
        $errors['image'] = $upload['error'];
    } elseif ($upload && isset($upload['path'])) {
        $previous      = (string) ($post['image'] ?? '');
        $form['image'] = $upload['path'];
        upload_delete($previous);
    }

    if (!$errors) {
        $form['slug']         = $isEdit ? post_unique_slug($form['title'], $id) : post_unique_slug($form['title']);
        $form['published_at'] = date('Y-m-d H:i:s', strtotime($form['published_at']));

        $savedId = post_save($form, $isEdit ? $id : null);
        translations_save_request('post', $savedId, $_POST);
        flash($isEdit ? 'Saved “' . $form['title'] . '”.' : 'Published “' . $form['title'] . '”.');

        redirect(($_POST['save_and_continue'] ?? '') !== ''
            ? '/admin/post-form.php?id=' . $savedId
            : '/admin/posts');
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
    static function () use ($form, $errors, $categories, $isEdit, $translationValues): void {
        $err = static fn (string $key): string => isset($errors[$key])
            ? '<p class="mt-1.5 text-xs font-medium text-red-700">' . e($errors[$key]) . '</p>'
            : '';
        $ring = static fn (string $key): string => isset($errors[$key]) ? 'border-red-400' : '';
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
                               value="<?= e(date('Y-m-d', strtotime((string) $form['published_at']))) ?>"
                               class="adm-input <?= $ring('published_at') ?>">
                        <?= $err('published_at') ?>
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
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" id="post-image-input"
                               class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-full file:border-0 file:bg-stone-900 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-stone-800">
                        <?= $err('image') ?>
                    </label>
                    <script>
                        (function () {
                            var input   = document.getElementById('post-image-input');
                            var preview = document.getElementById('post-image-preview');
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
