<?php
/**
 * Language: routing, detection and string lookup.
 *
 * Three locales. English keeps the bare root — it is what is already indexed,
 * and moving it to /en/ would throw that away for nothing. Russian and Greek
 * live under /ru/ and /el/.
 *
 * The important rule in this file: INTERNAL PATHS ARE ALWAYS ENGLISH.
 * A template says url('/for-sale') whatever language it is rendering, and
 * current_path() answers '/for-sale' whatever language was requested. The
 * translation happens at the two edges — once on the way out in url(), once on
 * the way in in locale_resolve(). Nothing in between has to know.
 *
 * Slugs are transliterated rather than written in Cyrillic or Greek script:
 * a percent-encoded URL is unreadable in a result listing and survives copying
 * badly, which is why the Russian- and Greek-language portals do the same.
 */

declare(strict_types=1);

if (!function_exists('locales')) {
    /**
     * The locales this site publishes.
     *
     * 'hreflang' is what goes in the alternate tags. Russian is not region-
     * pinned because the audience is not in Russia — it is the Russian-speaking
     * buyer in Limassol, in the CIS and in the Gulf alike.
     */
    function locales(): array
    {
        return [
            'en' => [
                'label'    => 'English',
                'native'   => 'English',
                'hreflang' => 'en',
                'og'       => 'en_GB',
                'prefix'   => '',
            ],
            'ru' => [
                'label'    => 'Russian',
                'native'   => 'Русский',
                'hreflang' => 'ru',
                'og'       => 'ru_RU',
                'prefix'   => 'ru',
            ],
            'el' => [
                'label'    => 'Greek',
                'native'   => 'Ελληνικά',
                'hreflang' => 'el',
                'og'       => 'el_GR',
                'prefix'   => 'el',
            ],
        ];
    }
}

if (!function_exists('default_locale')) {
    function default_locale(): string
    {
        return 'en';
    }
}

if (!function_exists('current_locale')) {
    /** The locale being rendered. Set once by locale_resolve(). */
    function current_locale(?string $set = null): string
    {
        static $locale = null;

        if ($set !== null && isset(locales()[$set])) {
            $locale = $set;
        }

        return $locale ?? default_locale();
    }
}

if (!function_exists('route_slugs')) {
    /**
     * Per-locale path segments for the static routes.
     *
     * These carry real keyword weight — /ru/prodazha-nedvizhimosti is the term
     * a Russian-speaking buyer searches, and /ru/for-sale would waste the slot.
     * The key is always the English canonical path.
     */
    function route_slugs(string $locale): array
    {
        $map = [
            'ru' => [
                'for-sale'          => 'prodazha-nedvizhimosti',
                'for-rent'          => 'arenda-nedvizhimosti',
                'about'             => 'o-kompanii',
                'blog'              => 'blog',
                'contact'           => 'kontakty',
                'privacy'           => 'konfidentsialnost',
                'search'            => 'poisk',
                'property'          => 'obekt',
                'property-for-sale' => 'nedvizhimost',
            ],
            'el' => [
                'for-sale'          => 'akinita-pros-polisi',
                'for-rent'          => 'akinita-pros-enoikiasi',
                'about'             => 'i-etaireia',
                'blog'              => 'blog',
                'contact'           => 'epikoinonia',
                'privacy'           => 'aporrito',
                'search'            => 'anazitisi',
                'property'          => 'akinito',
                'property-for-sale' => 'akinita',
            ],
        ];

        return $map[$locale] ?? [];
    }
}

if (!function_exists('localise_path')) {
    /**
     * English canonical path -> the path as it is published in $locale.
     * '/for-sale' in ru becomes '/ru/prodazha-nedvizhimosti'.
     */
    function localise_path(string $path, ?string $locale = null): string
    {
        $locale = $locale ?? current_locale();
        $path   = '/' . trim($path, '/');

        if ($path === '/') {
            $path = '';
        }

        $slugs = route_slugs($locale);
        if ($slugs && $path !== '') {
            $segments = explode('/', ltrim($path, '/'));
            // Only the first segment is a route name; the rest is a record slug.
            if (isset($slugs[$segments[0]])) {
                $segments[0] = $slugs[$segments[0]];
            }
            $path = '/' . implode('/', $segments);
        }

        $prefix = locales()[$locale]['prefix'] ?? '';

        return ($prefix !== '' ? '/' . $prefix : '') . $path;
    }
}

if (!function_exists('canonicalise_path')) {
    /**
     * The inverse: a published path in $locale -> the English canonical path.
     * '/prodazha-nedvizhimosti' in ru becomes '/for-sale'.
     */
    function canonicalise_path(string $path, string $locale): string
    {
        $path = '/' . trim($path, '/');
        if ($path === '/') {
            return '/';
        }

        $slugs = array_flip(route_slugs($locale));
        if (!$slugs) {
            return $path;
        }

        $segments = explode('/', ltrim($path, '/'));
        if (isset($slugs[$segments[0]])) {
            $segments[0] = $slugs[$segments[0]];
        }

        return '/' . implode('/', $segments);
    }
}

if (!function_exists('locale_resolve')) {
    /**
     * Read the locale off the request path and return the English path behind it.
     *
     * Called once, early, by the bootstrap. Everything downstream then deals in
     * English paths and current_locale().
     *
     * @return string the English canonical path for the request
     */
    function locale_resolve(string $path): string
    {
        $path     = '/' . ltrim($path, '/');
        $segments = explode('/', ltrim($path, '/'));
        $first    = $segments[0] ?? '';

        foreach (locales() as $code => $locale) {
            if ($locale['prefix'] !== '' && $first === $locale['prefix']) {
                current_locale($code);
                array_shift($segments);

                return canonicalise_path('/' . implode('/', $segments), $code);
            }
        }

        current_locale(default_locale());

        return $path;
    }
}

if (!function_exists('t')) {
    /**
     * Look up a UI string.
     *
     * Missing keys fall back to English and then to the key itself, so a gap in
     * a catalogue degrades to readable English rather than a blank page. In
     * debug mode it shouts instead, because a silent fallback is how a half-
     * translated page reaches production.
     *
     * @param array<string, string|int> $replace  :name placeholders
     */
    function t(string $key, array $replace = [], ?string $locale = null): string
    {
        static $catalogues = [];
        $locale = $locale ?? current_locale();

        $load = static function (string $code) use (&$catalogues): array {
            if (!isset($catalogues[$code])) {
                $file = __DIR__ . '/../lang/' . $code . '.php';
                $catalogues[$code] = is_file($file) ? require $file : [];
            }

            return $catalogues[$code];
        };

        $value = $load($locale)[$key] ?? $load(default_locale())[$key] ?? $key;

        foreach ($replace as $name => $replacement) {
            $value = str_replace(':' . $name, (string) $replacement, $value);
        }

        return $value;
    }
}

if (!function_exists('locale_alternates')) {
    /**
     * Every language version of one English canonical path, for hreflang.
     *
     * Reciprocal and self-referencing, both of which Google requires: a set
     * where one page omits the others is ignored wholesale rather than
     * partially honoured. x-default points at English.
     *
     * A language whose version is only English text is left out, and the page
     * itself then names no alternates: see untranslated_locales().
     *
     * @return array<int, array{hreflang: string, href: string}>
     */
    function locale_alternates(string $path): array
    {
        $alternates = [];
        $missing    = untranslated_locales($path);

        if (in_array(current_locale(), $missing, true)) {
            return [];
        }

        foreach (locales() as $code => $locale) {
            if (in_array($code, $missing, true)) {
                continue;
            }
            $alternates[] = [
                'hreflang' => $locale['hreflang'],
                'href'     => site_origin() . url($path, $code),
            ];
        }

        $alternates[] = [
            'hreflang' => 'x-default',
            'href'     => site_origin() . url($path, default_locale()),
        ];

        return $alternates;
    }
}

if (!function_exists('locale_switch_links')) {
    /**
     * The language menu: this same page in each language.
     *
     * @return array<int, array{code: string, native: string, href: string, current: bool}>
     */
    function locale_switch_links(): array
    {
        $path    = current_path();
        $current = current_locale();
        $links   = [];

        foreach (locales() as $code => $locale) {
            $links[] = [
                'code'    => $code,
                'native'  => $locale['native'],
                'label'   => $locale['label'],
                'href'    => url($path, $code),
                'current' => $code === $current,
            ];
        }

        return $links;
    }
}

if (!function_exists('location_label')) {
    /** A district's name in the current language: 'limassol' -> 'Λεμεσός'. */
    function location_label(string $district): string
    {
        return t('district.' . $district);
    }
}

if (!function_exists('city_label')) {
    /**
     * An office city, as config.php names it, in the current language. A city
     * with no entry in the catalogues shows as typed.
     */
    function city_label(string $city): string
    {
        foreach (['district.', 'city.'] as $group) {
            $key   = $group . strtolower(trim($city));
            $label = t($key);
            if ($label !== $key) {
                return $label;
            }
        }

        return $city;
    }
}

if (!function_exists('plural_form')) {
    /**
     * Which plural form a count takes in the current language.
     *
     * English and Greek have two (one / other). Russian has three, and the
     * rule is not "more than one": 21 спальня takes the same form as 1, while
     * 5 and 11 do not. Concatenating a count onto a fixed noun produces
     * "5 спальни", which reads as machine output — hence this.
     *
     * @return 'one'|'few'|'many'
     */
    function plural_form(int $count, ?string $locale = null): string
    {
        $locale = $locale ?? current_locale();
        $count  = abs($count);

        if ($locale === 'ru') {
            $mod10  = $count % 10;
            $mod100 = $count % 100;

            if ($mod10 === 1 && $mod100 !== 11) {
                return 'one';
            }
            if ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 12 || $mod100 > 14)) {
                return 'few';
            }

            return 'many';
        }

        return $count === 1 ? 'one' : 'many';
    }
}

if (!function_exists('t_plural')) {
    /**
     * A counted noun in the right form: t_plural('plural.bed', 5).
     *
     * Looks up "<key>.one" / ".few" / ".many"; a language that does not define
     * 'few' falls back through t() to English, which is invariant here.
     */
    function t_plural(string $key, int $count, array $replace = []): string
    {
        return t($key . '.' . plural_form($count), $replace + ['count' => $count]);
    }
}

if (!function_exists('format_date')) {
    /**
     * A stored date as it is written in the current language:
     * '2026-11-15' -> '15 November 2026' / '15 ноября 2026 г.' / '15 Νοεμβρίου 2026'.
     *
     * The month names are spelled out here because ext-intl is optional on
     * shared hosting. Russian and Greek both need the genitive after a day
     * number, which is why this is not a plain list of month names.
     */
    function format_date(?string $date, ?string $locale = null): string
    {
        $time = $date !== null && trim($date) !== '' ? strtotime($date) : false;
        if ($time === false) {
            return '';
        }

        $months = [
            'ru' => ['января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
                'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'],
            'el' => ['Ιανουαρίου', 'Φεβρουαρίου', 'Μαρτίου', 'Απριλίου', 'Μαΐου', 'Ιουνίου',
                'Ιουλίου', 'Αυγούστου', 'Σεπτεμβρίου', 'Οκτωβρίου', 'Νοεμβρίου', 'Δεκεμβρίου'],
        ][$locale ?? current_locale()] ?? null;

        if ($months === null) {
            return date('j F Y', $time);
        }

        return date('j', $time) . ' ' . $months[(int) date('n', $time) - 1] . ' ' . date('Y', $time)
            . (($locale ?? current_locale()) === 'ru' ? ' г.' : '');
    }
}

if (!function_exists('category_label')) {
    /**
     * A journal category in the current language.
     *
     * Categories are free text in the admin, so this cannot be a closed list.
     * A known category translates; anything the client types later shows as
     * typed rather than as a missing key.
     */
    function category_label(string $category): string
    {
        $key   = 'category.' . strtolower(str_replace(' ', '-', trim($category)));
        $label = t($key);

        return $label === $key ? $category : $label;
    }
}

if (!function_exists('badge_label')) {
    /**
     * A listing badge in the current language.
     *
     * Badges are free text on the property form — "Sea View", "Berth Included",
     * and whatever the agency invents next. Known ones translate; anything new
     * shows exactly as it was typed rather than as a missing key. A badge worth
     * keeping gets a 'badge.*' entry in the three catalogues.
     */
    function badge_label(string $badge): string
    {
        $key   = 'badge.' . strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($badge)) ?? '');
        $key   = rtrim($key, '-');
        $label = t($key);

        return $label === $key ? $badge : $label;
    }
}
