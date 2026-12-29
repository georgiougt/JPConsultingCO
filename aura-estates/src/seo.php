<?php
/**
 * Structured data (JSON-LD).
 *
 * Search engines will read a listing page and show a price, a bed count and a
 * location in the result itself — but only if the page states them in a form
 * that is not prose. Every builder here returns a plain array; head.php does
 * the encoding, so nothing in this file has to think about escaping.
 *
 * Vocabulary: https://schema.org. The types used are the ones Google actually
 * consumes for property (RealEstateListing, Residence, Offer, BreadcrumbList).
 */

declare(strict_types=1);

// The street map on the property pages and in the panel.
const MAP_TILES  = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
const MAP_CREDIT = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>';

if (!function_exists('district_geo')) {
    /**
     * Approximate centre of each district we publish.
     *
     * Used for the geo block on a listing. These are district centroids, not
     * the address of the house — exact coordinates are deliberately withheld
     * for privately-held stock, and a district-level point is what the portals
     * publish too.
     */
    function district_geo(string $district): ?array
    {
        return [
            'limassol'  => ['lat' => 34.7071, 'lng' => 33.0226, 'region' => 'Limassol District'],
            'paphos'    => ['lat' => 34.7754, 'lng' => 32.4245, 'region' => 'Paphos District'],
            'larnaca'   => ['lat' => 34.9182, 'lng' => 33.6201, 'region' => 'Larnaca District'],
            'famagusta' => ['lat' => 35.0125, 'lng' => 34.0583, 'region' => 'Famagusta District'],
            'nicosia'   => ['lat' => 35.1856, 'lng' => 33.3823, 'region' => 'Nicosia District'],
        ][$district] ?? null;
    }
}

if (!function_exists('organization_id')) {
    /**
     * The agency's identifier in the graph. Always the English root: the three
     * languages describe one business, not three.
     */
    function organization_id(): string
    {
        return site_origin() . url('/', default_locale()) . '#organization';
    }
}

if (!function_exists('website_id')) {
    /** The site's identifier in the graph; one site in three languages. */
    function website_id(): string
    {
        return site_origin() . url('/', default_locale()) . '#website';
    }
}

if (!function_exists('page_title')) {
    /**
     * A page title with the agency's name after it, when there is room.
     * Results cut titles at roughly 60 to 70 characters, and what is cut should
     * never be the part that says what the page is.
     */
    function page_title(string $title): string
    {
        $full = $title . ' — ' . site('name');

        return mb_strlen($full) <= 70 ? $full : $title;
    }
}

if (!function_exists('register_indexing')) {
    /**
     * How search engines should treat one view of a listings register.
     *
     * Page two and beyond of the plain register is a real page: its own
     * canonical, indexable. A filtered or re-sorted view is a slice of the
     * register: noindex, and canonical to the register itself.
     *
     * @param  array $filters  from property_filters_from_request()
     * @return array{canonical: string, robots: string}
     */
    function register_indexing(string $path, array $filters): array
    {
        $isFiltered = ($filters['sort'] ?? 'newest') !== 'newest'
            || (bool) array_filter(
                $filters,
                static fn ($value, string $key): bool => !in_array($key, ['intent', 'sort', 'page'], true)
                    && $value !== null
                    && $value !== ''
                    && $value !== [],
                ARRAY_FILTER_USE_BOTH
            );
        $page = (int) ($filters['page'] ?? 1);

        return [
            'canonical' => $path . (!$isFiltered && $page > 1 ? '?page=' . $page : ''),
            'robots'    => $isFiltered ? 'noindex, follow' : '',
        ];
    }
}

if (!function_exists('organization_schema')) {
    /**
     * The agency itself. Emitted on every page with a stable @id so the other
     * blocks can point at it by reference instead of repeating the details.
     */
    function organization_schema(): array
    {
        $address = site('address');

        return array_filter([
            '@type'  => 'RealEstateAgent',
            '@id'    => organization_id(),
            'name'   => site('name'),
            'legalName' => site('legal'),
            'url'    => absolute_url('/'),
            'logo'   => absolute_image(default_share_image(), 512, 512),
            'image'  => absolute_image(default_share_image(), 1200, 630),
            'description' => t('about.description'),
            'telephone' => site('phone'),
            'email'     => site('email'),
            'priceRange' => '€€€€',
            'address' => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => $address[0] ?? '',
                'addressLocality' => t('district.limassol'),
                'postalCode'      => '3035',
                'addressCountry'  => 'CY',
            ],
            'areaServed' => array_values(array_map(
                static fn (array $d): array => ['@type' => 'AdministrativeArea', 'name' => $d['label']],
                property_vocabulary()['districts']
            )),
            // The registration number is what a buyer checks an agency against.
            // Left out, like the wording on the pages, until config has it.
            'identifier' => (string) site('reg') !== '' ? [
                '@type' => 'PropertyValue',
                'name'  => 'Cyprus Estate Agents Registration',
                'value' => site('reg'),
            ] : null,
        ]);
    }
}

if (!function_exists('website_schema')) {
    /** Enables the search box treatment on a branded result. */
    function website_schema(): array
    {
        return [
            '@type' => 'WebSite',
            '@id'   => website_id(),
            'url'   => absolute_url('/'),
            'name'  => site('name'),
            'publisher' => ['@id' => organization_id()],
            'inLanguage' => current_locale(),
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => [
                    '@type'       => 'EntryPoint',
                    'urlTemplate' => absolute_url('/for-sale') . '?reference={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }
}

if (!function_exists('breadcrumb_schema')) {
    /**
     * @param array<int, array{name: string, path: string}> $trail
     */
    function breadcrumb_schema(array $trail): array
    {
        $items = [];
        foreach ($trail as $index => $crumb) {
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $index + 1,
                'name'     => $crumb['name'],
                'item'     => absolute_url($crumb['path']),
            ];
        }

        return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }
}

if (!function_exists('property_schema')) {
    /**
     * One listing, as a RealEstateListing wrapping the residence and the offer.
     *
     * Sold and withdrawn stock is still described, but the offer availability
     * says so rather than advertising a price that is no longer obtainable.
     */
    function property_schema(array $property): array
    {
        $vocab    = property_vocabulary();
        $district = (string) $property['district'];
        $geo      = district_geo($district);
        $label    = $vocab['districts'][$district]['label'] ?? ucfirst($district);
        $isRent   = $property['intent'] === 'rent';

        $availability = match ($property['status']) {
            'sold', 'let'  => 'https://schema.org/SoldOut',
            'under-offer'  => 'https://schema.org/LimitedAvailability',
            default        => 'https://schema.org/InStock',
        };

        // A villa and a flat are different schema types; getting this right is
        // the difference between appearing in a house search and a generic one.
        $isLand        = !in_array($property['type'], ['house', 'apartment'], true);
        $residenceType = match ($property['type']) {
            'plot'                   => 'Place',
            'apartment'              => 'Apartment',
            'house'                  => 'SingleFamilyResidence',
            default                  => 'Place',
        };

        $residence = [
            '@type' => $residenceType,
            'name'  => $property['title'],
            'address' => array_filter([
                '@type'           => 'PostalAddress',
                'addressLocality' => $label,
                'addressRegion'   => $geo['region'] ?? null,
                'addressCountry'  => 'CY',
            ]),
        ];

        // Land has no rooms or floor area, and "0 bedrooms" is worse than
        // nothing. A Place takes its size as an additional property.
        if (!$isLand) {
            $residence += array_filter([
                'numberOfBedrooms'       => (int) $property['beds'],
                'numberOfBathroomsTotal' => (int) $property['baths'],
            ]);
            if ((int) $property['covered'] > 0) {
                $residence['floorSize'] = [
                    '@type'    => 'QuantitativeValue',
                    'value'    => (int) $property['covered'],
                    'unitCode' => 'MTK',
                ];
            }
        }
        if ((int) $property['plot'] > 0) {
            $size = ['value' => (int) $property['plot'], 'unitCode' => 'MTK'];
            if ($isLand) {
                $residence['additionalProperty'] = ['@type' => 'PropertyValue', 'name' => t('search.plot')] + $size;
            } else {
                $residence['lotSize'] = ['@type' => 'QuantitativeValue'] + $size;
            }
        }
        if (!$isLand && !empty($property['year_built'])) {
            $residence['yearBuilt'] = (int) $property['year_built'];
        }
        $map = property_map($property);
        if ($map || $geo) {
            $residence['geo'] = [
                '@type'     => 'GeoCoordinates',
                'latitude'  => $map['lat'] ?? $geo['lat'],
                'longitude' => $map['lng'] ?? $geo['lng'],
            ];
        }

        $offer = [
            '@type'         => 'Offer',
            'price'         => (int) $property['price'],
            'priceCurrency' => 'EUR',
            'availability'  => $availability,
            'url'           => absolute_url('/property/' . $property['slug']),
            'seller'        => ['@id' => organization_id()],
        ];

        // A rent figure without a period is meaningless — and schema treats a
        // bare price on a letting as a purchase price.
        if ($isRent) {
            $offer['@type'] = 'Offer';
            $offer['priceSpecification'] = [
                '@type'             => 'UnitPriceSpecification',
                'price'             => (int) $property['price'],
                'priceCurrency'     => 'EUR',
                'unitCode'          => 'MON',
                'billingIncrement'  => 1,
            ];
        }

        return array_filter([
            '@type'       => 'RealEstateListing',
            '@id'         => absolute_url('/property/' . $property['slug']) . '#listing',
            'url'         => absolute_url('/property/' . $property['slug']),
            'name'        => $property['title'] . ', ' . $property['location'],
            'description' => $property['blurb'] !== '' ? $property['blurb'] : null,
            'image'       => absolute_image($property['image'], 1200, 800),
            'datePosted'  => !empty($property['created_at'])
                ? date('c', strtotime((string) $property['created_at']))
                : null,
            'identifier'  => $property['ref'],
            'provider'    => ['@id' => organization_id()],
            'about'       => $residence,
            // Price on application: no figure to publish, and 0 would be a lie.
            'offers'      => (int) $property['price'] > 0 ? $offer : null,
        ], static fn ($v): bool => $v !== null);
    }
}

if (!function_exists('property_itemlist_schema')) {
    /**
     * A register page, as an ordered list of listing URLs.
     *
     * Deliberately a list of references rather than the full listing bodies:
     * repeating every property in full on the index and again on its own page
     * is duplication, and the detail belongs on the page that owns it.
     */
    function property_itemlist_schema(array $items, string $name): array
    {
        $elements = [];
        foreach ($items as $index => $property) {
            $elements[] = [
                '@type'    => 'ListItem',
                'position' => $index + 1,
                'url'      => absolute_url('/property/' . $property['slug']),
                'name'     => $property['title'] . ', ' . $property['location'],
            ];
        }

        return [
            '@type'           => 'ItemList',
            'name'            => $name,
            'numberOfItems'   => count($elements),
            'itemListOrder'   => 'https://schema.org/ItemListOrderAscending',
            'itemListElement' => $elements,
        ];
    }
}

if (!function_exists('article_schema')) {
    /** One journal entry. */
    function article_schema(array $post): array
    {
        return array_filter([
            '@type'         => 'Article',
            '@id'           => absolute_url('/blog/' . $post['slug']) . '#article',
            'headline'      => $post['title'],
            'description'   => $post['excerpt'] !== '' ? $post['excerpt'] : null,
            'image'         => absolute_image($post['image'], 1200, 675),
            'datePublished' => !empty($post['published_at'])
                ? date('c', strtotime((string) $post['published_at']))
                : null,
            'dateModified'  => !empty($post['updated_at'])
                ? date('c', strtotime((string) $post['updated_at']))
                : null,
            'author'        => ['@type' => 'Organization', 'name' => $post['author'] ?: site('name')],
            'publisher'     => ['@id' => organization_id()],
            'articleSection' => !empty($post['category']) ? category_label((string) $post['category']) : null,
            'mainEntityOfPage' => absolute_url('/blog/' . $post['slug']),
            // The language the text is really in, not the one of the menus.
            'inLanguage'    => in_array('body', $post['_untranslated'] ?? [], true)
                ? default_locale()
                : current_locale(),
        ], static fn ($v): bool => $v !== null);
    }
}

if (!function_exists('faq_schema')) {
    /**
     * @param array<int, array{q: string, a: string}> $pairs
     */
    function faq_schema(array $pairs): array
    {
        $entities = [];
        foreach ($pairs as $pair) {
            $entities[] = [
                '@type'          => 'Question',
                'name'           => $pair['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $pair['a']],
            ];
        }

        return ['@type' => 'FAQPage', 'mainEntity' => $entities];
    }
}

if (!function_exists('collection_page_schema')) {
    /** A district or register page, described as a page about a place. */
    function collection_page_schema(string $name, string $description, string $path): array
    {
        return [
            '@type'       => 'CollectionPage',
            'name'        => $name,
            'description' => $description,
            'url'         => absolute_url($path),
            'isPartOf'    => ['@id' => website_id()],
            'about'       => ['@id' => organization_id()],
        ];
    }
}

if (!function_exists('home_faqs')) {
    /**
     * The questions buyers actually type before they type a search.
     *
     * These target informational queries that currently send traffic to law
     * firms and portals rather than to agencies ("cost of buying property in
     * Cyprus", "can foreigners buy property in Cyprus", the €300,000 residency
     * route). Answering them on the site is what puts it in that conversation.
     *
     * The text lives in the language catalogues so the Russian and Greek
     * versions carry real answers rather than English ones — these are the
     * highest-intent queries in both of those markets too.
     *
     * NOTE FOR THE CLIENT: these state tax and immigration positions as of
     * 2026, in three languages. They are the agency's public statements once
     * published — have all three read by the firm's lawyer before launch, and
     * reviewed when the rules move.
     */
    function home_faqs(): array
    {
        $faqs = [];
        for ($i = 1; $i <= 5; $i++) {
            $faqs[] = ['q' => t('faq.q' . $i), 'a' => t('faq.a' . $i)];
        }

        return $faqs;
    }
}
