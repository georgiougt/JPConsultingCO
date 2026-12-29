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
    'type'        => 'house',
    'subtype'     => '',
    'zoning'      => '',
    'lat'         => null,
    'lng'         => null,
    'map_mode'    => 'off',
    'video'       => '',
    'video_poster' => '',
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
$saved   = $photos;  // what the listing has now, before anything in this form
$deleted = [];
$where   = $property && $property['lat'] !== null ? $property['lat'] . ', ' . $property['lng'] : '';
$newVideo = $newPoster = '';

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
        'subtype'     => input_string($_POST, 'subtype'),
        'zoning'      => input_string($_POST, 'zoning'),
        'map_mode'    => input_string($_POST, 'map_mode'),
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
       and stays, at the end. New ones were sent ahead (admin/media.php). */
    $new     = pending_known(is_array($_POST['photo_added'] ?? null) ? $_POST['photo_added'] : []);
    $photos  = array_values(array_unique(array_merge($photos, $new)));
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

    /* The video, sent ahead in the same way. */
    $newVideo  = pending_known([input_string($_POST, 'video_added')])[0] ?? '';
    $newPoster = $newVideo !== '' ? pending_known([input_string($_POST, 'poster_added')])[0] ?? '' : '';
    $dropVideo = isset($_POST['video_delete']) && $newVideo === '';
    $form['video']        = $newVideo !== '' ? $newVideo : ($dropVideo ? '' : (string) ($property['video'] ?? ''));
    $form['video_poster'] = $newVideo !== '' ? $newPoster : ($dropVideo ? '' : (string) ($property['video_poster'] ?? ''));

    /* The place on the map. */
    $where = input_string($_POST, 'coordinates');
    $spot  = coordinates_parse($where);
    [$form['lat'], $form['lng']] = $spot ?? [null, null];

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
        // Left over from another type: not an error, just no longer true.
        if (!isset($vocab['subtypes'][$form['type']][$form['subtype']])) {
            $form['subtype'] = '';
        }
        if ($form['type'] !== 'plot' || !isset($vocab['zonings'][$form['zoning']])) {
            $form['zoning'] = '';
        }
        if (!in_array($form['map_mode'], ['area', 'exact'], true)) {
            $form['map_mode'] = 'off';
        }
        if ($where !== '' && !$spot) {
            $errors['coordinates'] = 'That is not a place in Cyprus. Click on the map, or paste the numbers Google Maps gives, such as 34.7071, 33.0226. Its short links (maps.app.goo.gl) do not contain them.';
        } elseif ($form['map_mode'] !== 'off' && !$spot) {
            $errors['coordinates'] = 'Click on the map to say where the property is, or choose “No map”.';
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
        if (count($shown) - count($deleted) + $sent > PROPERTY_MAX_PHOTOS) {
            $errors['photos'] = 'A listing takes up to ' . PROPERTY_MAX_PHOTOS . ' photographs. Delete some first.';
        }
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
                $savedId = db_transaction(static function () use ($form, $isEdit, $id, $property, $shown, $deleted, $added, $new, $newVideo, $newPoster): int {
                    // Whatever was sent ahead becomes this listing's, once.
                    if (!pending_claim(array_merge($new, array_filter([$newVideo, $newPoster])))) {
                        throw new RuntimeException('A photograph of this form was saved or cleared away meanwhile.');
                    }

                    // Read again under the lock: someone else may have added or
                    // deleted a photograph since the form was opened.
                    $current = $isEdit && ($row = property_find($id)) ? property_images($row) : [];
                    $gallery = array_merge(
                        array_values(array_intersect(array_diff($shown, $deleted), array_merge($current, $new))),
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
            if ($property && $form['video'] !== $property['video']) {
                upload_discard([$property['video'], $property['video_poster']]);
            }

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
    static function () use ($form, $errors, $problem, $vocab, $isEdit, $id, $translationValues, $photos, $photoKey, $deleted, $saved, $where, $newVideo, $newPoster): void {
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

        <form method="post" enctype="multipart/form-data" id="property-form" class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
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

                    <div class="mt-6 border-t border-stone-100 pt-5">
                        <fieldset>
                            <legend class="adm-label">Map on the property page</legend>
                            <div class="mt-2 flex flex-wrap gap-x-6 gap-y-2 text-sm text-stone-800">
                                <?php foreach ([
                                    'off'   => 'No map',
                                    'area'  => 'Roughly: a circle around the neighbourhood',
                                    'exact' => 'The exact spot',
                                ] as $mode => $label): ?>
                                    <label class="flex items-center gap-2">
                                        <input type="radio" name="map_mode" value="<?= $mode ?>" <?= $form['map_mode'] === $mode ? 'checked' : '' ?>>
                                        <?= e($label) ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                        <div id="pin-map" class="relative z-0 mt-4 h-80 overflow-hidden rounded-xl bg-sand-100 ring-1 ring-stone-200"></div>
                        <label class="mt-4 block">
                            <span class="adm-label">Place on the map</span>
                            <input type="text" name="coordinates" value="<?= e($where) ?>" autocomplete="off"
                                   placeholder="34.7071, 33.0226" class="adm-input <?= $ring('coordinates') ?>">
                            <?= $err('coordinates') ?>
                            <span class="mt-1.5 block text-xs text-stone-500">
                                Click on the map to drop the pin and drag it to move it. Or, in Google Maps, right-click the
                                property, click the numbers to copy them, and paste them here.
                            </span>
                        </label>
                    </div>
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

                        <label data-kind>
                            <span class="adm-label">Kind</span>
                            <select name="subtype" id="subtype" class="adm-input cursor-pointer">
                                <option value="">Not stated</option>
                                <?php foreach ($vocab['subtypes'] as $type => $kinds): ?>
                                    <optgroup label="<?= e($vocab['types'][$type]) ?>">
                                        <?php foreach ($kinds as $key => $label): ?>
                                            <option value="<?= e($key) ?>" <?= $form['subtype'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                            <span class="mt-1.5 block text-xs text-stone-500">Shown instead of the type, for example “Villa”.</span>
                        </label>

                        <label data-zone>
                            <span class="adm-label">Planning zone</span>
                            <select name="zoning" class="adm-input cursor-pointer">
                                <option value="">Not stated</option>
                                <?php foreach ($vocab['zonings'] as $key => $label): ?>
                                    <option value="<?= e($key) ?>" <?= $form['zoning'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="mt-1.5 block text-xs text-stone-500">For land only.</span>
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
                        (function () {
                            var type   = document.getElementById('type');
                            var kind   = document.getElementById('subtype');
                            var groups = Array.prototype.slice.call(kind.querySelectorAll('optgroup'));

                            /* Only the kinds of the chosen type, and a zone for land only. */
                            var follow = function () {
                                var name = type.options[type.selectedIndex].text;
                                var mine = false;
                                groups.forEach(function (group) {
                                    if (group.label === name) { kind.appendChild(group); mine = true; } else { group.remove(); }
                                });
                                document.querySelector('[data-kind]').hidden = !mine;
                                document.querySelector('[data-zone]').hidden = type.value !== 'plot';
                            };
                            follow();
                            type.addEventListener('change', function () {
                                kind.value = '';
                                follow();
                                /* Land has no rooms: do not leave a new listing's 3 and 2 on it. */
                                if (type.value === 'plot') {
                                    document.getElementById('beds').value = 0;
                                    document.getElementById('baths').value = 0;
                                }
                            });
                        })();
                    </script>
                </section>

                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <div class="flex items-baseline justify-between gap-4">
                        <h2 class="font-display text-lg font-medium text-stone-900">Photographs</h2>
                        <span class="text-sm text-stone-600" id="photo-count"><?= count($photos) ?> of <?= PROPERTY_MAX_PHOTOS ?></span>
                    </div>
                    <p class="mt-1.5 text-sm text-stone-600">
                        The first one is the cover, shown on every card. Drag them into order, or type a position.
                        Changes here take effect when you save.
                    </p>

                    <?php
                    /** One photograph; $path '' is the blank that new ones are made from. */
                    $tile = static function (string $path, int $i) use ($photoKey, $photos, $deleted, $saved): void {
                        $key   = $path !== '' ? $photoKey($path) : '';
                        $label = $path !== '' ? 'photograph ' . ($i + 1) : 'new photograph';
                        ?>
                        <li class="photo-tile" draggable="true">
                            <img src="<?= $path !== '' ? e(image_url($path, 400, 300)) : 'data:,' ?>" alt="<?= e(ucfirst($label)) ?>" loading="lazy" draggable="false"
                                 class="aspect-[4/3] w-full rounded-lg bg-sand-100 object-cover">
                            <?php if ($path === '' || !in_array($path, $saved, true)): ?>
                                <input type="hidden" name="photo_added[]" value="<?= e($path) ?>">
                            <?php endif; ?>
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
                        <?php
                    };
                    ?>
                    <ol class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3" id="photo-list"<?= $photos ? '' : ' hidden' ?>>
                        <?php foreach ($photos as $i => $path) { $tile($path, $i); } ?>
                    </ol>
                    <template id="photo-template"><?php $tile('', 99); ?></template>

                    <label class="mt-5 block">
                        <span class="adm-label">Add photographs</span>
                        <input type="file" name="photos[]" multiple data-photo-input accept="image/jpeg,image/png,image/webp,image/heic,image/heif"
                               class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-full file:border-0 file:bg-stone-900 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-stone-800">
                        <?= $err('photos') ?>
                        <span class="mt-2 block text-xs font-medium text-stone-700" id="photo-note" role="status"></span>
                        <span class="mt-2 block text-xs text-stone-500">
                            Choose as many as you like at once, up to <?= PROPERTY_MAX_PHOTOS ?> for a listing. Landscape works best.
                            They are resized and converted to WebP, and the location a phone stores in them is removed.
                        </span>
                    </label>
                </section>

                <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                    <h2 class="font-display text-lg font-medium text-stone-900">Video</h2>
                    <p class="mt-1.5 text-sm text-stone-600">
                        One video of up to two minutes. Visitors download it only if they press play.
                    </p>

                    <video id="video-show" controls playsinline preload="none"
                           class="mt-5 max-h-96 w-full max-w-lg rounded-xl bg-stone-900"
                           <?php if ($form['video'] !== ''): ?>src="<?= e(base_url() . '/' . $form['video']) ?>"<?php endif; ?>
                           <?php if ($form['video_poster'] !== ''): ?>poster="<?= e(image_url($form['video_poster'], 960, 540)) ?>"<?php endif; ?>
                           <?= $form['video'] === '' ? 'hidden' : '' ?>></video>
                    <?php if ($form['video'] !== '' && $newVideo === ''): ?>
                        <label class="mt-3 flex items-center gap-2 text-sm text-red-700">
                            <input type="checkbox" name="video_delete" value="1"> Delete the video when I save
                        </label>
                    <?php endif; ?>
                    <input type="hidden" name="video_added" value="<?= e($newVideo) ?>">
                    <input type="hidden" name="poster_added" value="<?= e($newPoster) ?>">

                    <label class="mt-5 block">
                        <span class="adm-label"><?= $form['video'] !== '' ? 'Replace the video' : 'Choose a video' ?></span>
                        <input type="file" id="video-input" accept="video/*"
                               class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-full file:border-0 file:bg-stone-900 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-stone-800">
                    </label>
                    <div class="mt-3 flex items-center gap-4">
                        <progress id="video-bar" max="1" value="0" class="h-2 w-full max-w-xs" aria-label="Progress of the video" hidden></progress>
                        <button type="button" id="video-stop" class="text-sm font-semibold text-red-700 hover:underline" hidden>Stop</button>
                    </div>
                    <p class="mt-2 text-xs font-medium text-stone-700" id="video-note" role="status"></p>
                    <p class="mt-2 text-xs text-stone-500">
                        It is made smaller on this computer before it is sent, which can take as long as the video lasts.
                        Use an up-to-date Chrome, Edge or Safari.
                    </p>
                </section>

                <link rel="stylesheet" href="<?= e(asset('assets/vendor/leaflet.css')) ?>">
                <script type="application/json" id="property-media"><?= json_encode([
                    'endpoint'   => url('/admin/media.php'),
                    'converter'  => asset('assets/vendor/mediabunny.min.js'),
                    'maxPhotos'  => PROPERTY_MAX_PHOTOS,
                    'maxSide'    => UPLOAD_MAX_SIDE,
                    'maxSeconds' => VIDEO_MAX_SECONDS,
                    'chunk'      => video_chunk_bytes(),
                    'tiles'      => MAP_TILES,
                    'credit'     => MAP_CREDIT,
                    'centres'    => array_map(
                        static fn (array $geo): array => [$geo['lat'], $geo['lng']],
                        array_filter(array_combine(array_keys($vocab['districts']), array_map('district_geo', array_keys($vocab['districts']))))
                    ),
                ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES) ?></script>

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
                            Deleting removes the listing, its translations, photographs and video. It cannot be undone.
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
        <script src="<?= e(asset('assets/vendor/leaflet.js')) ?>" defer></script>
        <script src="<?= e(asset('assets/admin-media.js')) ?>" defer></script>
        <?php
    }
);
