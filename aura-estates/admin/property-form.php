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
    'featured'    => 0,
];

$errors  = [];
$problem = admin_post_problem();
$photos  = $property ? property_images($property) : [];
$deleted = [];

/* Photographs are named in the form by a short key, not by their path. */
$photoKey = static fn (string $path): string => substr(md5($path), 0, 12);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST) {
    $form = [
        'ref'         => strtoupper(input_string($_POST, 'ref')),
        'title'       => input_string($_POST, 'title'),
        'intent'      => input_string($_POST, 'intent') === 'rent' ? 'rent' : 'sale',
        'status'      => input_string($_POST, 'status'),
        'district'    => input_string($_POST, 'district'),
        'area'        => input_string($_POST, 'area'),
        'type'        => input_string($_POST, 'type'),
        'price'       => input_string($_POST, 'price'),
        'beds'        => input_string($_POST, 'beds'),
        'baths'       => input_string($_POST, 'baths'),
        'covered'     => input_string($_POST, 'covered'),
        'plot'        => input_string($_POST, 'plot'),
        'year_built'  => input_string($_POST, 'year_built'),
        'condition'   => input_string($_POST, 'condition'),
        'badges'      => array_values(array_filter(array_map('trim', explode(',', input_string($_POST, 'badges'))))),
        'blurb'       => input_string($_POST, 'blurb'),
        'description' => input_string($_POST, 'description'),
        'featured'    => isset($_POST['featured']) ? 1 : 0,
    ];

    /* The gallery as asked for: new order, cover first, less the ticked ones.
       A photograph the form does not mention was added elsewhere meanwhile
       and stays, at the end. */
    $order = is_array($_POST['photo_order'] ?? null) ? $_POST['photo_order'] : [];
    $rank  = [];
    foreach ($photos as $i => $path) {
        $place = (int) input_string($order, $photoKey($path)) ?: 1000 + $i;
        // Moved to a place already taken: the one that moved goes in front.
        $rank[$path] = [$place, $place === $i + 1 ? 1 : 0, $i];
    }
    $cover = input_string($_POST, 'photo_cover');
    foreach ($photos as $i => $path) {
        // Still on the present cover, the button says nothing: the order decides.
        if ($i > 0 && $photoKey($path) === $cover) {
            $rank[$path] = [0, 0, 0];
        }
    }
    uasort($rank, static fn (array $a, array $b): int => $a <=> $b);
    $shown   = array_keys($rank);
    $deleted = array_values(array_filter(
        $shown,
        static fn (string $path): bool => isset($_POST['photo_delete']) && is_array($_POST['photo_delete'])
            && in_array($photoKey($path), $_POST['photo_delete'], true)
    ));

    if ($problem === '') {
        /* Validation. The browser checks most of this first; nothing here relies on it. */
        if ($form['title'] === '') {
            $errors['title'] = 'A title is required.';
        }
        if (search_key($form['ref']) === '') {
            $errors['ref'] = 'A reference is required, for example ' . property_next_ref() . '.';
        } else {
            $clash = db()->prepare('SELECT id FROM properties WHERE ref = ? AND id IS NOT ?');
            $clash->execute([$form['ref'], $isEdit ? $id : null]);
            if ($clash->fetchColumn()) {
                $errors['ref'] = 'That reference is already in use.';
            }
        }
        if ($form['price'] === '') {
            $errors['price'] = 'Enter the price or the monthly rent, or 0 for “Price on application”.';
        } elseif (whole_number($form['price']) === null) {
            $errors['price'] = 'Enter whole euros, digits only.';
        }
        foreach (['beds' => 30, 'baths' => 30, 'covered' => 1000000, 'plot' => 100000000] as $field => $most) {
            $number = whole_number($form[$field]);
            if ($number === null || $number > $most) {
                $errors[$field] = 'Enter a whole number from 0 to ' . number_format($most) . '.';
            }
        }
        if ($form['year_built'] !== '' && (!ctype_digit($form['year_built'])
            || $form['year_built'] < 1800 || $form['year_built'] > 2100)) {
            $errors['year_built'] = 'Enter a year such as 2024, or leave it blank.';
        }
        if (!isset($vocab['districts'][$form['district']])) {
            $errors['district'] = 'Choose a district.';
        } elseif (!isset($vocab['districts'][$form['district']]['areas'][$form['area']])) {
            $errors['area'] = 'Choose an area in this district.';
        }
        if (!isset($vocab['types'][$form['type']])) {
            $errors['type'] = 'Choose a type.';
        }
        if ($form['condition'] === 'any' || !isset($vocab['conditions'][$form['condition']])) {
            $errors['condition'] = 'Choose a condition.';
        }
        if (!isset(property_status_labels()[$form['status']])) {
            $errors['status'] = 'Choose a status.';
        }
        if ($form['blurb'] === '') {
            $errors['blurb'] = 'The one-line summary appears on every card — it is required.';
        }

        /* Photographs last: nothing is written to disk for a form that goes back. */
        $sent  = count(upload_files('photos'));
        $added = $errors ? ['paths' => [], 'error' => ''] : upload_store('photos', $form['ref']);
        if ($added['error'] !== '') {
            $errors['photos'] = $added['error'];
        }
        if ($errors && $sent > 0) {
            $errors['photos'] = trim(($errors['photos'] ?? '') . ' Please choose the new photographs again: a browser does not keep them.');
        }

        if (!$errors) {
            foreach (['price', 'beds', 'baths', 'covered', 'plot'] as $field) {
                $form[$field] = whole_number($form[$field]);
            }
            $form['year_built'] = $form['year_built'] !== '' ? (int) $form['year_built'] : null;

            try {
                $savedId = db_transaction(static function () use ($form, $isEdit, $id, $property, $shown, $deleted, $added): int {
                    // Read again under the lock: someone else may have added or
                    // deleted a photograph since the form was opened.
                    $current = $isEdit && ($row = property_find($id)) ? property_images($row) : [];
                    $gallery = array_merge(
                        array_values(array_intersect(array_diff($shown, $deleted), $current)),
                        array_values(array_diff($current, $shown)),
                        $added['paths']
                    );
                    $form['image'] = $gallery[0] ?? '';

                    // The address changes only with the title.
                    $form['slug'] = $isEdit && $form['title'] === $property['title']
                        ? $property['slug']
                        : property_unique_slug($form['title'], $isEdit ? $id : null, $form['ref']);

                    $savedId = property_save($form, $isEdit ? $id : null);
                    property_images_save($savedId, $gallery);
                    // After the record, so a brand-new listing has an id to hang them on.
                    translations_save_request('property', $savedId, $_POST);

                    return $savedId;
                });
            } catch (Throwable $e) {
                upload_discard($added['paths']);
                throw $e;
            }

            // Only now that nothing refers to them any more.
            upload_discard($deleted);

            $message = ($isEdit ? 'Saved ' : 'Added ') . $form['ref'] . ' — ' . $form['title'] . '.';
            if ($sent > 0 && $sent >= (int) ini_get('max_file_uploads')) {
                $message .= ' The server takes ' . $sent . ' photographs at a time: check that none is missing and add the rest now.';
            }
            flash($message);

            redirect(input_string($_POST, 'save_and_continue') !== ''
                ? '/admin/property-form.php?id=' . $savedId
                : '/admin/properties');
        }
    }

    $photos = $shown;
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
    static function () use ($form, $errors, $problem, $vocab, $isEdit, $id, $translationValues, $photos, $photoKey, $deleted): void {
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

        <?php admin_problem_box($errors ? 'Nothing was saved — please correct the fields marked below.' : $problem); ?>

        <form method="post" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
            <?= csrf_field() ?>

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
                            <select name="type" id="type" class="adm-input cursor-pointer <?= $ring('type') ?>">
                                <?php foreach ($vocab['types'] as $key => $label): ?>
                                    <option value="<?= e($key) ?>" <?= $form['type'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= $err('type') ?>
                        </label>

                        <label>
                            <span class="adm-label">Price (&euro;)</span>
                            <input type="number" name="price" min="0" step="1" required
                                   value="<?= e((string) $form['price']) ?>"
                                   class="adm-input <?= $ring('price') ?>">
                            <?= $err('price') ?>
                            <span class="mt-1.5 block text-xs text-stone-500">
                                Monthly rent for a letting, total price for a sale. 0 shows &ldquo;Price on application&rdquo;.
                            </span>
                        </label>

                        <label>
                            <span class="adm-label">Bedrooms</span>
                            <input type="number" name="beds" id="beds" min="0" max="30" value="<?= e((string) $form['beds']) ?>" class="adm-input <?= $ring('beds') ?>">
                            <?= $err('beds') ?>
                            <span class="mt-1.5 block text-xs text-stone-500">0 for land, or a studio.</span>
                        </label>

                        <label>
                            <span class="adm-label">Bathrooms</span>
                            <input type="number" name="baths" id="baths" min="0" max="30" value="<?= e((string) $form['baths']) ?>" class="adm-input <?= $ring('baths') ?>">
                            <?= $err('baths') ?>
                        </label>

                        <label>
                            <span class="adm-label">Covered area (m²)</span>
                            <input type="number" name="covered" min="0" value="<?= e((string) $form['covered']) ?>" class="adm-input <?= $ring('covered') ?>">
                            <?= $err('covered') ?>
                        </label>

                        <label>
                            <span class="adm-label">Plot area (m²)</span>
                            <input type="number" name="plot" min="0" value="<?= e((string) $form['plot']) ?>" class="adm-input <?= $ring('plot') ?>">
                            <?= $err('plot') ?>
                            <span class="mt-1.5 block text-xs text-stone-500">Leave 0 for apartments.</span>
                        </label>

                        <label>
                            <span class="adm-label">Year built</span>
                            <input type="number" name="year_built" min="1800" max="2100" value="<?= e((string) $form['year_built']) ?>" class="adm-input <?= $ring('year_built') ?>">
                            <?= $err('year_built') ?>
                        </label>

                        <label>
                            <span class="adm-label">Condition</span>
                            <select name="condition" class="adm-input cursor-pointer">
                                <?php foreach ($vocab['conditions'] as $key => $label): ?>
                                    <?php if ($key === 'any') { continue; } ?>
                                    <option value="<?= e($key) ?>" <?= $form['condition'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= $err('condition') ?>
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

                    <script>
                        /* Land has no rooms: do not leave a new listing's 3 and 2 on it. */
                        document.getElementById('type').addEventListener('change', function () {
                            if (this.value === 'plot') {
                                document.getElementById('beds').value = 0;
                                document.getElementById('baths').value = 0;
                            }
                        });
                    </script>
                </section>

                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <h2 class="font-display text-lg font-medium text-stone-900">Photographs</h2>
                    <p class="mt-1.5 text-sm text-stone-600">
                        The first one is the cover, shown on every card. Changes here take effect when you save.
                    </p>

                    <?php if ($photos): ?>
                        <ol class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3" id="photo-list">
                            <?php foreach ($photos as $i => $path): ?>
                                <?php $key = $photoKey($path); $label = 'photograph ' . ($i + 1); ?>
                                <li class="rounded-xl bg-stone-50 p-2 ring-1 ring-stone-200">
                                    <img src="<?= e(image_url($path, 400, 300)) ?>" alt="<?= e(ucfirst($label)) ?>" loading="lazy"
                                         class="aspect-[4/3] w-full rounded-lg bg-sand-100 object-cover">
                                    <div class="mt-2 space-y-2 px-1 text-xs text-stone-700">
                                        <label class="flex items-center gap-2">
                                            <input type="radio" name="photo_cover" value="<?= e($key) ?>" <?= $i === 0 ? 'checked' : '' ?>>
                                            Cover<span class="sr-only">: <?= e($label) ?></span>
                                        </label>
                                        <label class="flex items-center gap-2">
                                            Position
                                            <input type="number" name="photo_order[<?= e($key) ?>]" value="<?= $i + 1 ?>" min="1" max="<?= count($photos) ?>"
                                                   aria-label="Position of <?= e($label) ?>"
                                                   class="w-14 rounded-md border border-stone-300 bg-white px-2 py-1">
                                        </label>
                                        <label class="flex items-center gap-2 text-red-700">
                                            <input type="checkbox" name="photo_delete[]" value="<?= e($key) ?>" <?= in_array($path, $deleted, true) ? 'checked' : '' ?>>
                                            Delete<span class="sr-only"> <?= e($label) ?></span>
                                        </label>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php endif; ?>

                    <label class="mt-5 block">
                        <span class="adm-label"><?= $photos ? 'Add photographs' : 'Choose photographs' ?></span>
                        <input type="file" name="photos[]" multiple data-photos="" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-full file:border-0 file:bg-stone-900 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-stone-800">
                        <?= $err('photos') ?>
                        <span class="mt-2 block text-xs text-stone-500">
                            JPEG, PNG or WebP, up to <?= e(upload_size_label(upload_limit())) ?> each and
                            <?= (int) ini_get('max_file_uploads') ?> at a time. Landscape works best. They are resized
                            for the web, and the location a phone stores in them is removed.
                        </span>
                    </label>

                    <script>
                        /* Moving a photograph renumbers the others, and position 1 and the
                           cover are the same thing. Without this script the numbers and the
                           buttons still work; the server sorts it out on saving. */
                        (function () {
                            var list = document.getElementById('photo-list');
                            if (!list) { return; }

                            var renumber = function () {
                                Array.prototype.forEach.call(list.children, function (item, i) {
                                    item.querySelector('input[type=number]').value = i + 1;
                                    item.querySelector('input[type=radio]').checked = i === 0;
                                });
                            };
                            list.addEventListener('change', function (event) {
                                var item = event.target.closest('li');
                                if (event.target.type === 'radio') {
                                    list.insertBefore(item, list.firstElementChild);
                                } else if (event.target.type === 'number') {
                                    var place = Math.max(1, Math.min(list.children.length, parseInt(event.target.value, 10) || 1));
                                    list.removeChild(item);
                                    list.insertBefore(item, list.children[place - 1] || null);
                                } else {
                                    return;
                                }
                                renumber();
                                event.target.focus();
                            });
                        })();
                    </script>
                </section>

                <?php render(__DIR__ . '/partials/translations.php', [
                    'entity'  => 'property',
                    'english' => $form,
                    'values'  => $translationValues,
                ]); ?>
            </div>

            <!-- Sidebar: publishing -->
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
                        <?= $err('status') ?>
                        <span class="mt-1.5 block text-xs text-stone-500">Only drafts are hidden. Sold and let listings stay online, last in the list, and are not counted.</span>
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

                <?php if ($isEdit): ?>
                    <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                        <h2 class="font-display text-lg font-medium text-stone-900">Danger zone</h2>
                        <p class="mt-2 text-xs leading-relaxed text-stone-600">
                            Deleting removes the listing, its translations and its photographs. It cannot be undone.
                        </p>
                        <!-- Belongs to the form below the page: nested forms are invalid HTML. -->
                        <button type="submit" form="delete-property"
                                class="mt-4 text-sm font-semibold text-red-700 hover:underline">
                            Delete this property
                        </button>
                    </section>
                <?php endif; ?>
            </aside>
        </form>

        <?php if ($isEdit): ?>
            <form method="post" action="<?= e(url('/admin/properties')) ?>" id="delete-property"
                  onsubmit="return confirm('Delete this property permanently? This cannot be undone.');">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
            </form>
        <?php endif; ?>
        <?php admin_upload_script(); ?>
        <?php
    }
);
