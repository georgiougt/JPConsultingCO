<?php
/**
 * Seed Russian and Greek for the district landing pages.
 *
 * These five are the strongest commercial pages on the site, and their titles
 * are the head terms in all three languages — «недвижимость в Лимасоле»,
 * «ακίνητα προς πώληση στη Λεμεσό». Leaving them in English would waste the
 * translated URLs they sit on.
 *
 * Only title, intro and meta_description are seeded. The long editorial `body`
 * is the agency's own writing and is left to the agency: until it is filled in
 * through the admin, those pages show the English with a visible note.
 *
 * Idempotent — running it twice overwrites with the same values.
 *
 *   php bin/seed-translations.php
 */

declare(strict_types=1);

// Command line only: over the web this would overwrite the client's work. Some
// hosts run cron through php-cgi, so ask about the request, not just the SAPI.
if (isset($_SERVER['REQUEST_METHOD'])) {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../src/bootstrap.php';

$copy = [
    'limassol' => [
        'ru' => [
            'title' => 'Продажа недвижимости в Лимасоле',
            'intro' => 'Самый дорогой район острова и единственный, где покупатели переезжают по работе так же часто, как приобретают второй дом.',
            'meta_description' => 'Виллы, пентхаусы у марины и апартаменты на продажу в Лимасоле: от прибрежной дороги в Амафусе до старого города. Честные советы realestatemarket.cy.',
        ],
        'el' => [
            'title' => 'Ακίνητα προς πώληση στη Λεμεσό',
            'intro' => 'Η ακριβότερη επαρχία του νησιού, και η μόνη όπου οι αγοραστές μετακομίζουν για εργασία εξίσου συχνά με όσους αγοράζουν δεύτερη κατοικία.',
            'meta_description' => 'Βίλες, ρετιρέ στη μαρίνα και διαμερίσματα προς πώληση στη Λεμεσό, από τον παραλιακό της Αμαθούντας ως την παλιά πόλη. Ειλικρινείς συμβουλές.',
        ],
    ],
    'paphos' => [
        'ru' => [
            'title' => 'Продажа недвижимости в Пафосе',
            'intro' => 'Рынок вилл: здесь чаще покупают по желанию, чем по необходимости, а цены медленнее, чем в Лимасоле, меняются в обе стороны. Это может сыграть и за вас, и против — смотря когда вы покупаете.',
            'meta_description' => 'Виллы и дома с видом на море на продажу в Пафосе — от Корал Бэй и Пейи до Афродайт Хиллз и Полиса. Обзор по районам от realestatemarket.cy.',
        ],
        'el' => [
            'title' => 'Ακίνητα προς πώληση στην Πάφο',
            'intro' => 'Αγορά με έμφαση στις βίλες, όπου ο κόσμος αγοράζει από επιλογή και όχι από ανάγκη. Κινείται πιο αργά από τη Λεμεσό και προς τις δύο κατευθύνσεις, κάτι που λειτουργεί υπέρ ή εναντίον σας ανάλογα με το πότε αγοράζετε.',
            'meta_description' => 'Βίλες και κατοικίες με θέα θάλασσα προς πώληση στην Πάφο, από τον Κόλπο Κοραλλίων και την Πέγεια ως τα Aphrodite Hills και την Πόλη Χρυσοχούς.',
        ],
    ],
    'larnaca' => [
        'ru' => [
            'title' => 'Продажа недвижимости в Ларнаке',
            'intro' => 'Исторически самый доступный район и тот, что изменился сильнее всех по мере развития окрестностей аэропорта.',
            'meta_description' => 'Апартаменты и дома на продажу в Ларнаке — от набережной Маккензи до Ороклини и Перволии. Обзор рынка от realestatemarket.cy.',
        ],
        'el' => [
            'title' => 'Ακίνητα προς πώληση στη Λάρνακα',
            'intro' => 'Ιστορικά η επαρχία με τις πιο προσιτές τιμές, και εκείνη που άλλαξε περισσότερο καθώς αναπτύχθηκε η περιοχή γύρω από το αεροδρόμιο.',
            'meta_description' => 'Διαμερίσματα και κατοικίες προς πώληση στη Λάρνακα, από το Μακένζυ ως την Ορόκλινη και τα Περβόλια. Οδηγός αγοράς από τη realestatemarket.cy.',
        ],
    ],
    'famagusta' => [
        'ru' => [
            'title' => 'Продажа недвижимости в Фамагусте и Протарасе',
            'intro' => 'Самый сезонный рынок на острове: высокий спрос на аренду летом, по-настоящему тихая зима и цены, в которых учтено и то и другое.',
            'meta_description' => 'Виллы и дома для отдыха на продажу в Протарасе, Айя-Напе и районе Фамагусты. Обзор сезонного рынка от realestatemarket.cy.',
        ],
        'el' => [
            'title' => 'Ακίνητα προς πώληση στην Αμμόχωστο και τον Πρωταρά',
            'intro' => 'Η πιο εποχική αγορά του νησιού: έντονη ζήτηση για ενοικίαση το καλοκαίρι, πραγματικά ήσυχοι χειμώνες και τιμές που αντανακλούν και τα δύο.',
            'meta_description' => 'Βίλες και εξοχικές κατοικίες προς πώληση στον Πρωταρά, την Αγία Νάπα και την επαρχία Αμμοχώστου. Οδηγός για μια εποχική αγορά.',
        ],
    ],
    'nicosia' => [
        'ru' => [
            'title' => 'Продажа недвижимости в Никосии',
            'intro' => 'Столица, вдали от моря, и единственный район, где покупатель обычно киприот, а объект — дом для жизни, а не инвестиция.',
            'meta_description' => 'Таунхаусы и апартаменты на продажу в Никосии — от старого города в крепостных стенах до Энгоми и Строволоса. Консультации от realestatemarket.cy.',
        ],
        'el' => [
            'title' => 'Ακίνητα προς πώληση στη Λευκωσία',
            'intro' => 'Η πρωτεύουσα, στην ενδοχώρα, και η μόνη επαρχία όπου ο αγοραστής είναι συνήθως Κύπριος και το ακίνητο συνήθως κατοικία παρά επένδυση.',
            'meta_description' => 'Κατοικίες και διαμερίσματα προς πώληση στη Λευκωσία, από την παλιά πόλη μέσα στα τείχη ως την Έγκωμη και τον Στρόβολο. Οδηγός από τη realestatemarket.cy.',
        ],
    ],
];

$written = 0;

foreach ($copy as $district => $byLocale) {
    $stmt = db()->prepare('SELECT id FROM locations WHERE district = ?');
    $stmt->execute([$district]);
    $id = (int) $stmt->fetchColumn();

    if ($id === 0) {
        echo "  skipped {$district} — no such district on the register\n";
        continue;
    }

    foreach ($byLocale as $locale => $fields) {
        foreach ($fields as $field => $value) {
            translation_save('location', $id, $field, $locale, $value);
            $written++;
        }
    }

    echo "  {$district} → ru, el\n";
}

echo "\nWrote {$written} translations.\n";
echo "The editorial body of each district page is deliberately NOT seeded —\n";
echo "fill it in through the admin, or the page shows the English with a note.\n";
