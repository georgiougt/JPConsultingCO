<?php
/** /admin/property-form.php — add or edit one property. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/layout.php';

auth_require();

$vocab  = property_vocabulary();
$id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;

$property = $isEdit ? property_find($id) : null;

if ($isEdit && !$property) {
    flash('That property no longer exists.', 'error');
    redirect('/admin/properties');
}

/* Defaults for a new listing. */
$form = $property ?? [
    'ref'         => property_next_ref(),
    'title'       => '',
    'intent'      => 'sale',
    'status'      => 'draft',
    'district'    => '',
    'area'        => '',
    'type'        => 'villa',
    'price'       => '',
    'beds'        => 3,
    'baths'       => 2,
    'covered'     => '',
    'plot'        => '',
    'year_built'  => '',
    'condition'   => 'resale',
    'badges'      => [],
    'blurb'       => '',
    'description' => '',
    'image'       => '',
    'featured'    => 0,
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $form = [
        'ref'         => strtoupper(trim((string) ($_POST['ref'] ?? ''))),
        'title'       => trim((string) ($_POST['title'] ?? '')),
        'intent'      => ($_POST['intent'] ?? 'sale') === 'rent' ? 'rent' : 'sale',
        'status'      => isset(property_status_labels()[$_POST['status'] ?? '']) ? (string) $_POST['status'] : 'draft',
        'district'    => (string) ($_POST['district'] ?? ''),
        'area'        => (string) ($_POST['area'] ?? ''),
        'type'        => (string) ($_POST['type'] ?? 'villa'),
        'price'       => (int) ($_POST['price'] ?? 0),
        'beds'        => (int) ($_POST['beds'] ?? 0),
        'baths'       => (int) ($_POST['baths'] ?? 0),
        'covered'     => (int) ($_POST['covered'] ?? 0),
        'plot'        => (int) ($_POST['plot'] ?? 0),
        'year_built'  => ($_POST['year_built'] ?? '') !== '' ? (int) $_POST['year_built'] : null,
        'condition'   => (string) ($_POST['condition'] ?? 'resale'),
        'badges'      => array_values(array_filter(array_map(
            'trim',
            explode(',', (string) ($_POST['badges'] ?? ''))
        ))),
        'blurb'       => trim((string) ($_POST['blurb'] ?? '')),
        'description' => trim((string) ($_POST['description'] ?? '')),
        'image'       => trim((string) ($_POST['image_existing'] ?? '')),
        'featured'    => isset($_POST['featured']) ? 1 : 0,
    ];

    /* Validation. */
    if ($form['title'] === '') {
        $errors['title'] = 'A title is required.';
    }
    if ($form['ref'] === '') {
        $errors['ref'] = 'A reference is required.';
    } else {
        $clash = db()->prepare('SELECT id FROM properties WHERE ref = ? AND id IS NOT ?');
        $clash->execute([$form['ref'], $isEdit ? $id : null]);
        if ($clash->fetchColumn()) {
            $errors['ref'] = 'That reference is already in use.';
        }
    }
    if ($form['price'] <= 0) {
        $errors['price'] = 'Enter the price (or the monthly rent).';
    }
    if ($form['district'] === '' || !isset($vocab['districts'][$form['district']])) {
        $errors['district'] = 'Choose a district.';
    }
    if ($form['area'] === '') {
        $errors['area'] = 'Choose an area.';
    }
    if ($form['blurb'] === '') {
        $errors['blurb'] = 'The one-line summary appears on every card — it is required.';
    }

    /* Image: an upload replaces whatever is there, otherwise the existing one stays. */
    $upload = upload_store($_FILES['image'] ?? null, $form['ref']);
    if ($upload && isset($upload['error'])) {
        $errors['image'] = $upload['error'];
    } elseif ($upload && isset($upload['path'])) {
        $previous      = (string) ($property['image'] ?? '');
        $form['image'] = $upload['path'];
        upload_delete($previous);
    }

    if (!$errors) {
        $form['slug'] = $isEdit
            ? property_unique_slug($form['title'], $id)
            : property_unique_slug($form['title']);

        $savedId = property_save($form, $isEdit ? $id : null);

        // After the record, so a brand-new listing has an id to hang them on.
        translations_save_request('property', $savedId, $_POST);

        flash($isEdit
            ? 'Saved ' . $form['ref'] . ' — ' . $form['title'] . '.'
            : 'Added ' . $form['ref'] . ' — ' . $form['title'] . '.');

        redirect(($_POST['save_and_continue'] ?? '') !== ''
            ? '/admin/property-form.php?id=' . $savedId
            : '/admin/properties');
    }
}

// Translation panel state: submitted values survive a failed save.
$translationValues = translations_for_form('property', (int) ($isEdit ? $id : 0), $_POST);

admin_page(
    [
        'title'   => $isEdit ? 'Edit property' : 'Add a property',
        'heading' => $isEdit ? $form['title'] ?: 'Edit property' : 'Add a property',
        'lede'    => $isEdit
            ? 'Reference ' . $form['ref'] . '. Changes are live as soon as the status is Published.'
            : 'New listings start as a draft and stay off the public site until you publish them.',
        'actions' => '<a href="' . e(url('/admin/properties')) . '" class="rounded-full border border-stone-300 px-5 py-2.5 text-sm font-medium text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">Back to the list</a>',
    ],
    static function () use ($form, $errors, $vocab, $isEdit, $id, $translationValues): void {
        $err = static function (string $key) use ($errors): string {
            return isset($errors[$key])
                ? '<p class="mt-1.5 text-xs font-medium text-red-700">' . e($errors[$key]) . '</p>'
                : '';
        };
        $ring = static fn (string $key): string => isset($errors[$key]) ? 'border-red-400' : '';

        $areaChoices = isset($vocab['districts'][$form['district']])
            ? $vocab['districts'][$form['district']]['areas']
            : [];
        ?>

        <?php if ($errors): ?>
            <p role="alert" class="mb-6 rounded-xl bg-red-50 px-5 py-4 text-sm font-medium text-red-800 ring-1 ring-red-200">
                Nothing was saved — please correct the fields marked below.
            </p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
            <?= csrf_field() ?>
            <input type="hidden" name="image_existing" value="<?= e((string) $form['image']) ?>">

            <!-- Main details -->
            <div class="space-y-6">
                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <h2 class="font-display text-lg font-medium text-stone-900">The listing</h2>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <label class="sm:col-span-2">
                            <span class="adm-label">Title</span>
                            <input type="text" name="title" required value="<?= e((string) $form['title']) ?>"
                                   placeholder="Villa Thalassa" class="adm-input <?= $ring('title') ?>">
                            <?= $err('title') ?>
                        </label>

                        <label>
                            <span class="adm-label">Reference</span>
                            <input type="text" name="ref" required value="<?= e((string) $form['ref']) ?>"
                                   class="adm-input <?= $ring('ref') ?>">
                            <?= $err('ref') ?>
                        </label>

                        <label>
                            <span class="adm-label">Register</span>
                            <select name="intent" class="adm-input cursor-pointer">
                                <option value="sale" <?= $form['intent'] === 'sale' ? 'selected' : '' ?>>For sale</option>
                                <option value="rent" <?= $form['intent'] === 'rent' ? 'selected' : '' ?>>To rent</option>
                            </select>
                        </label>

                        <label class="sm:col-span-2">
                            <span class="adm-label">One-line summary</span>
                            <input type="text" name="blurb" required value="<?= e((string) $form['blurb']) ?>"
                                   placeholder="Infinity-edge pool and 40m of private shoreline, minutes from Limassol Marina."
                                   class="adm-input <?= $ring('blurb') ?>">
                            <?= $err('blurb') ?>
                            <span class="mt-1.5 block text-xs text-stone-500">Shown on every card and in search results.</span>
                        </label>

                        <label class="sm:col-span-2">
                            <span class="adm-label">Full description</span>
                            <textarea name="description" rows="10"
                                      placeholder="Leave a blank line between paragraphs."
                                      class="adm-input"><?= e((string) $form['description']) ?></textarea>
                            <span class="mt-1.5 block text-xs text-stone-500">Blank lines become paragraphs on the property page.</span>
                        </label>
                    </div>
                </section>

                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <h2 class="font-display text-lg font-medium text-stone-900">Location</h2>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <label>
                            <span class="adm-label">District</span>
                            <select name="district" id="district" class="adm-input cursor-pointer <?= $ring('district') ?>">
                                <option value="">Choose a district</option>
                                <?php foreach ($vocab['districts'] as $key => $district): ?>
                                    <option value="<?= e($key) ?>" <?= $form['district'] === $key ? 'selected' : '' ?>>
                                        <?= e($district['label']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?= $err('district') ?>
                        </label>

                        <label>
                            <span class="adm-label">Area</span>
                            <select name="area" id="area" class="adm-input cursor-pointer <?= $ring('area') ?>">
                                <option value="">Choose an area</option>
                                <?php foreach ($areaChoices as $key => $label): ?>
                                    <option value="<?= e($key) ?>" <?= $form['area'] === $key ? 'selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?= $err('area') ?>
                        </label>
                    </div>

                    <!-- District -> area cascade, same vocabulary as the public search. -->
                    <script type="application/json" id="area-map">
                        <?= json_encode(array_map(
                            static fn (array $d): array => $d['areas'],
                            $vocab['districts']
                        ), JSON_HEX_TAG | JSON_HEX_AMP) ?>
                    </script>
                    <script>
                        (function () {
                            var map      = JSON.parse(document.getElementById('area-map').textContent);
                            var district = document.getElementById('district');
                            var area     = document.getElementById('area');

                            district.addEventListener('change', function () {
                                var areas = map[district.value] || {};
                                area.innerHTML = '<option value="">Choose an area</option>';
                                Object.keys(areas).forEach(function (key) {
                                    area.appendChild(new Option(areas[key], key));
                                });
                            });
                        })();
                    </script>
                </section>

                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <h2 class="font-display text-lg font-medium text-stone-900">Specification</h2>

                    <div class="mt-5 grid gap-5 sm:grid-cols-3">
                        <label>
                            <span class="adm-label">Type</span>
                            <select name="type" class="adm-input cursor-pointer">
                                <?php foreach ($vocab['types'] as $key => $label): ?>
                                    <option value="<?= e($key) ?>" <?= $form['type'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <label>
                            <span class="adm-label">Price (&euro;)</span>
                            <input type="number" name="price" min="0" step="1000" required
                                   value="<?= e((string) $form['price']) ?>"
                                   class="adm-input <?= $ring('price') ?>">
                            <?= $err('price') ?>
                            <span class="mt-1.5 block text-xs text-stone-500">
                                Monthly rent for a letting, total price for a sale.
                            </span>
                        </label>

                        <label>
                            <span class="adm-label">Bedrooms</span>
                            <input type="number" name="beds" min="0" max="30" value="<?= e((string) $form['beds']) ?>" class="adm-input">
                        </label>

                        <label>
                            <span class="adm-label">Bathrooms</span>
                            <input type="number" name="baths" min="0" max="30" value="<?= e((string) $form['baths']) ?>" class="adm-input">
                        </label>

                        <label>
                            <span class="adm-label">Covered area (m²)</span>
                            <input type="number" name="covered" min="0" value="<?= e((string) $form['covered']) ?>" class="adm-input">
                        </label>

                        <label>
                            <span class="adm-label">Plot area (m²)</span>
                            <input type="number" name="plot" min="0" value="<?= e((string) $form['plot']) ?>" class="adm-input">
                            <span class="mt-1.5 block text-xs text-stone-500">Leave 0 for apartments.</span>
                        </label>

                        <label>
                            <span class="adm-label">Year built</span>
                            <input type="number" name="year_built" min="1800" max="2100" value="<?= e((string) $form['year_built']) ?>" class="adm-input">
                        </label>

                        <label>
                            <span class="adm-label">Condition</span>
                            <select name="condition" class="adm-input cursor-pointer">
                                <?php foreach ($vocab['conditions'] as $key => $label): ?>
                                    <?php if ($key === 'any') { continue; } ?>
                                    <option value="<?= e($key) ?>" <?= $form['condition'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <label class="sm:col-span-2">
                            <span class="adm-label">Badges</span>
                            <input type="text" name="badges"
                                   value="<?= e(implode(', ', (array) $form['badges'])) ?>"
                                   placeholder="Sea View, New Build"
                                   class="adm-input">
                            <span class="mt-1.5 block text-xs text-stone-500">Comma separated. They appear on the card image.</span>
                        </label>
                    </div>
                </section>

                <?php render(__DIR__ . '/partials/translations.php', [
                    'entity'  => 'property',
                    'english' => $form,
                    'values'  => $translationValues,
                ]); ?>
            </div>

            <!-- Sidebar: publishing and photograph -->
            <aside class="space-y-6 lg:sticky lg:top-6 lg:self-start">
                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <h2 class="font-display text-lg font-medium text-stone-900">Publishing</h2>

                    <label class="mt-5 block">
                        <span class="adm-label">Status</span>
                        <select name="status" class="adm-input cursor-pointer">
                            <?php foreach (property_status_labels() as $key => $label): ?>
                                <option value="<?= e($key) ?>" <?= $form['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="mt-1.5 block text-xs text-stone-500">Only drafts are hidden from the public site.</span>
                    </label>

                    <label class="mt-5 flex items-start gap-3">
                        <input type="checkbox" name="featured" value="1" <?= $form['featured'] ? 'checked' : '' ?>
                               class="mt-0.5 h-4 w-4 rounded border-stone-300 text-brand-600 focus:ring-brand-600">
                        <span>
                            <span class="block text-sm font-medium text-stone-900">Feature on the home page</span>
                            <span class="block text-xs text-stone-500">Featured properties lead the collection grid.</span>
                        </span>
                    </label>

                    <div class="mt-6 space-y-2 border-t border-stone-100 pt-5">
                        <button type="submit"
                                class="w-full rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
                            <?= $isEdit ? 'Save changes' : 'Add property' ?>
                        </button>
                        <button type="submit" name="save_and_continue" value="1"
                                class="w-full rounded-full border border-stone-300 px-6 py-3 text-sm font-medium text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">
                            Save and keep editing
                        </button>
                    </div>
                </section>

                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <h2 class="font-display text-lg font-medium text-stone-900">Photograph</h2>

                    <div class="mt-4 aspect-[4/3] overflow-hidden rounded-xl bg-sand-100 ring-1 ring-stone-200">
                        <img id="image-preview" src="<?= e(image_url((string) $form['image'], 600, 450)) ?>" alt=""
                             class="h-full w-full object-cover">
                    </div>

                    <label class="mt-4 block">
                        <span class="adm-label">Replace the photograph</span>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" id="image-input"
                               class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-full file:border-0 file:bg-stone-900 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-stone-800">
                        <?= $err('image') ?>
                        <span class="mt-2 block text-xs text-stone-500">JPEG, PNG or WebP, up to 6MB. Landscape works best.</span>
                    </label>

                    <script>
                        (function () {
                            var input   = document.getElementById('image-input');
                            var preview = document.getElementById('image-preview');
                            input.addEventListener('change', function () {
                                if (input.files && input.files[0]) {
                                    preview.src = URL.createObjectURL(input.files[0]);
                                }
                            });
                        })();
                    </script>
                </section>

                <?php if ($isEdit): ?>
                    <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                        <h2 class="font-display text-lg font-medium text-stone-900">Danger zone</h2>
                        <p class="mt-2 text-xs leading-relaxed text-stone-600">
                            Deleting removes the listing and its uploaded photograph. It cannot be undone.
                        </p>
                    </section>
                <?php endif; ?>
            </aside>
        </form>

        <?php if ($isEdit): ?>
            <!-- Kept outside the edit form: nested forms are invalid HTML. -->
            <form method="post" action="<?= e(url('/admin/properties')) ?>" class="mt-6"
                  onsubmit="return confirm('Delete this property permanently? This cannot be undone.');">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <button type="submit" class="text-sm font-semibold text-red-700 hover:underline">
                    Delete this property
                </button>
            </form>
        <?php endif; ?>
        <?php
    }
);
