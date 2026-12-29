# realestatemarket.cy — Cyprus Property Front-End

One brand, three layout directions for the Cyprus property market. Each direction is a
self-contained PHP module: a composition root (`index.php`), a mock dataset (`data/`),
modular view partials (`partials/`) and its own behaviour script (`assets/app.js`).
They share the helper file in `shared/`.

| # | Direction | Folder | Approach | Palette |
|---|-----------|--------|----------|---------|
| 1 | Coastal Luxury | `aura-estates/` | Editorial portal for prime coastal stock (Limassol / Paphos) | `stone-50` / `stone-900` with a `brand` gold accent, Playfair Display + Inter |
| 2 | Neighbourhood Guide | `neighbourhood-guide/` | Area-first: choose the place, then the property | Warm paper whites, ink text, a sea-blue accent, Fraunces + Inter |
| 3 | Investor Hub | `elysian-cyprus/` | Conversion-led hub for expats and investors, laid out as a bento grid | White ground, ivory `#FAF5E9` tiles, green `#009B4D`, tangerine `#FFCC00`, Sora + Inter |
| 4 | AuraGlass Cyprus | `auraglass-cyprus/` | Immersive Glassmorphic PropTech Portal & interactive search engine | Frosted glass (`backdrop-blur-md bg-white/10 border-white/20`), emerald & cyan ambient mesh, Outfit + Plus Jakarta Sans |

Directions 1 and 3 still sit in folders named after their original pitch brands; Direction 4 sits in `auraglass-cyprus/`; the
client chose the name realestatemarket.cy for Direction 1 in December 2026; the other three, kept as pitches, still say JP Consulting Co / AuraGlass Cyprus. Rename them if you'd rather they read
`direction-1-coastal/` and `direction-3-investor/`; nothing outside `README.md`
depends on the names.

## Brand facts used across all four

Everything below is placeholder content — replace before anything goes live.

| | |
|---|---|
| Trading name | realestatemarket.cy (Direction 1); JP Consulting Co / AuraGlass Cyprus (the pitches) |
| Legal entity | JP Consulting Co Ltd — confirm with the client that the company keeps its name |
| Registration | Blank until the client supplies it; hidden while blank |
| Head office | 28 Oktovriou Avenue 249, Olympic Residence, 3035 Limassol |
| Offices | Limassol, Larnaca, London |
| Phone | +357 25 000 000 |
| Email | `private@realestatemarket.cy` (Direction 1, mailbox not created yet); `invest@` (Direction 3), `proptech@` (Direction 4) `@jpconsulting.co` |
| Listing IDs | `JP-####` / `AG-####` |

## Running

Any PHP 8 install will serve them — no build step, no dependencies
(Tailwind arrives from the CDN, images from Pexels).

```bash
php -S localhost:8080 -t . router.php
```

The `router.php` argument matters for Direction 1, which now uses extensionless
URLs (`/for-sale`, `/about`); without it those paths fall through to the wrong
file. The other three directions are single pages and do not care.

Then open `http://localhost:8080/aura-estates/`, `/neighbourhood-guide/`,
`/elysian-cyprus/` or `/auraglass-cyprus/`.

To show the admin panel, fill it with the demo listings first and allow full-size
photographs (PHP's own limit is 2 MB). Then open
`http://localhost:8080/aura-estates/admin/`; the password is `changeme-now`.

```bash
php aura-estates/bin/seed.php && php aura-estates/bin/seed-locations.php && php aura-estates/bin/seed-translations.php
php -d upload_max_filesize=20M -d post_max_size=100M -S localhost:8080 -t . router.php
```

In production Apache or LiteSpeed reads `aura-estates/.htaccess`, which does the
same rewriting and denies `src/`, `storage/`, `bin/` and the other private folders.
See [Going live](#going-live).

**Direction 1 has one build step, for CSS only.** Tailwind used to arrive as a
CDN script that generated styles in the browser on every page load — 407KB of
JavaScript. It is now compiled to a 34KB stylesheet. PHP needs no build, and the
built file is committed, so deployment is still a file copy. After changing any
Tailwind class, rebuild:

```bash
cd aura-estates && npm install && npm run build   # or: npm run watch
```

The other three directions still use the CDN; they are pitch pages, not the
build.

## Structure

```
shared/helpers.php          e(), euro(), euro_short(), pexels(), render()

aura-estates/               Direction 1 — Coastal Luxury (the chosen build)
  index.php                 home: hero + search, featured, residency, journal
  for-sale.php              sales register      \ both are thin wrappers around
  for-rent.php              lettings register   / partials/listing-screen.php
  property.php              one listing in full + enquiry form
  about.php                 mission, commitments, team, offices
  blog.php                  article index with category filter
  article.php               one article
  contact.php               enquiry form, offices, map
  location.php              /property-for-sale/<district> — area landing pages
  search.php                form target: redirects to /for-sale or /for-rent
  locale.php                front controller for /ru/… and /el/… URLs
  sitemap.php               /sitemap.xml, generated from the database
  robots.php                /robots.txt, with the absolute Sitemap line
  404.php                   not-found page
  privacy.php               privacy and cookie page (needs a lawyer's approval)
  .htaccess                 Apache: canonical 301s, rewrites, denies src/ etc.

  src/bootstrap.php         loads everything below; defines page() and nav
  src/config.php            brand details and paths — all placeholder
  src/db.php                PDO/SQLite connection, schema, settings helpers
  src/properties.php        the only file that knows listing SQL
  src/posts.php             blog repository + article body renderer
  src/locations.php         district pages: copy from the DB, numbers computed
  src/enquiries.php         enquiry capture and validation
  src/auth.php              sessions, password hash, CSRF, flash, redirect
  src/uploads.php           MIME-checked image uploads
  src/url.php               url(), asset(), current_path(), image_url(),
                            absolute_url() for canonical and og: tags
  src/i18n.php              locales, t(), plural rules, translated route slugs,
                            hreflang alternates, the language switcher's links
  src/routing.php           English path -> script, shared by Apache and the
                            dev router through locale.php
  src/translations.php      translations of DB content: overlay, save, progress
  src/seo.php               schema.org builders (JSON-LD) and the home FAQ
  src/errors.php            debug locally, clean 500 + logging in production
  src/mail.php              enquiry notifications, with header-injection guards
  src/throttle.php          per-IP throttling, honeypot and form timing checks

  admin/login.php           the only unauthenticated admin screen
  admin/logout.php          POST only
  admin/index.php           dashboard: tallies, latest enquiries, recent stock
  admin/properties.php      list, filter, feature-toggle, delete
  admin/property-form.php   add/edit one property, with image upload
  admin/locations.php       area-guide list, with word counts and thin warnings
  admin/location-form.php   edit one district guide
  admin/posts.php           article list
  admin/post-form.php       write/edit an article
  admin/enquiries.php       inbox: new / dealt with / all
  admin/settings.php        change the admin password + go-live checklist
  admin/partials/layout.php admin chrome (sidebar, flash, warnings)
  admin/partials/translations.php  the Russian/Greek panel on all three forms

  package.json              Tailwind build only — the site has no runtime deps
  tailwind.config.js        the theme, previously inlined as a CDN config
  assets/tailwind.src.css   build input: directives + site chrome + admin CSS
  assets/tailwind.css       BUILT FILE — run `npm run build` after class changes
  bin/seed.php              seeds the placeholder register — php bin/seed.php
  bin/seed-locations.php    seeds the five district guides (draft copy)
  bin/backup.php            nightly copy of the database and photographs
  bin/seed-translations.php seeds ru/el for the five district guides
  lang/en.php               UI strings — the reference catalogue
  lang/ru.php               Russian UI strings
  lang/el.php               Greek UI strings
  storage/                  the SQLite file (not web-accessible)
  uploads/                  uploaded photographs (never executed)
  data/search.php           search vocabulary: districts, areas, types, ladders
  data/properties.php       now only the residency strip + seed source
  partials/                 head, header, footer, hero, search, listings,
                            property-card, page-hero, journal, lifestyle
  assets/app.js             header state, mobile drawer, search cascade, reveal

neighbourhood-guide/        Direction 2 — Neighbourhood Guide
  index.php
  data/areas.php            areas + lifestyle traits, spotlight, sample homes
  data/search.php           this direction's search vocabulary
  partials/search.php       this direction's search panel
  partials/head.php         Tailwind config, filter + reveal styling
  partials/header.php       sticky light header
  partials/hero.php         editorial hero + horizontal photo band
  partials/areas.php        lifestyle filter + the grid it controls
  partials/area-card.php    one area: character, distances, price per m²
  partials/spotlight.php    long-form area profile with an honest two-column verdict
  partials/homes.php        "what that buys you" evidence strip
  partials/footer.php       closing CTA + footer
  assets/app.js             mobile drawer, lifestyle filter, scroll reveal

elysian-cyprus/             Direction 3 — Investor Hub
  index.php
  data/content.php          wizard steps, benefits, stats, opportunities
  data/search.php           this direction's search vocabulary
  partials/head.php         Tailwind config: palette, .tile, wizard/radio CSS
  partials/search.php       this direction's search form
  partials/head.php         Tailwind config, wizard step/radio-card CSS
  partials/header.php       utility strip + main nav
  partials/hero.php         investor hero + lead-capture panel + stat bar
  partials/wizard.php       3-step shortlist wizard with summary panel
  partials/why-cyprus.php   4-card value proposition grid (inline SVG icons)
  partials/opportunities.php
  partials/footer.php
  assets/app.js             mobile drawer, wizard state machine
```

## Direction 1 is now a site, not a page

The client signed off Direction 1 on 2026-09-22, so `aura-estates/` was built out
from a single scrolling page into the six-page site plus admin panel described in
the brief. The other three directions are untouched pitch pages.

**Data.** Listings, articles and enquiries live in SQLite
(`storage/jpconsulting.sqlite`, created on first run). Nothing in the views reads
a file any more; they read the repositories in `src/`. Seed the placeholder
register with:

```bash
php aura-estates/bin/seed.php
```

Add `--fresh` to empty the tables first. The seeder is idempotent — running it
twice will not duplicate anything.

**Admin panel.** `/admin/`. One administrator, one password, stored only as a
`password_hash()` digest. A new site makes up a random first password and leaves it
in `storage/first-admin-password.txt`, which the web server refuses to serve; the
file is deleted once a new password is chosen in Settings. The documented
`changeme-now` opens nothing but PHP's own dev server on your machine.

It covers: properties (list, filter by register/status, search by reference, add,
edit, one-click feature toggle, delete), a photo gallery per property (several
uploads at once, order, cover, delete), blog articles, district guides, and an
enquiry inbox: new / dealt with / flagged / all, with a reply-by-email link and a
mark on any enquiry whose notification email could not be sent.

Photographs are checked on their real type, turned upright, scaled to 2400px with a
960px copy for cards, and re-encoded, which also strips the GPS position phones
store. The original is not kept. A price of 0 shows as "Price on application".
Renaming a listing or article redirects its old address to the new one.

**Security posture.** Every admin form carries a CSRF token and nothing is saved
without it. If a session ends mid-edit, logging in again carries the typed text over. `src/`, `storage/` and `bin/` are denied in both the dev
router and `.htaccess`, and `uploads/` has PHP execution switched off. Article
bodies are escaped rather than rendered as HTML, so an editor cannot inject
markup. Sessions use `HttpOnly` and `SameSite=Lax` cookies, and set `Secure` once
the site is served over HTTPS.

**SEO and URL hygiene.** Every page carries a unique `<title>`, description,
`<link rel="canonical">`, Open Graph and Twitter card tags, with per-property and
per-article share images. Filtered views (`/for-sale?district=paphos&page=2`)
canonicalise back to `/for-sale`, so the register is not indexed as dozens of
near-duplicates. `/sitemap.xml` is generated from the database and `/robots.txt`
carries the absolute sitemap URL for whichever host the site lands on.

Content has clean paths — `/property/villa-thalassa` and
`/blog/limassol-marina-five-years-on`, built by `property_url()` and `post_url()`
so the shape is one edit away. The old query-string forms 301 to them, and so
does a lookup by reference (`/property/rem-1042`).

URLs are canonicalised with single-hop 301s: `/about/`, `/about.php`, `/About`
and `/index.php` all redirect to one address, query strings intact. Admin URLs
and every non-GET request are excluded, because a 301 on a POST drops the form
body. **The one rule left to set is the canonical host** — the HTTPS and www /
non-www redirects are written in `.htaccess` but commented out, because they need
the real domain. Uncomment them at launch or link equity splits four ways.

**Errors.** `src/errors.php` shows the raw exception on PHP's dev server at a local
address (or with `APP_DEBUG=1`) and a plain apology page everywhere else, logging to
`storage/error.log` either way. A visitor cannot switch it on with a forged Host.

**Enquiries and email.** A submitted enquiry is stored and then emailed to
`notify_email` in `src/config.php`, with `Reply-To` set to the enquirer so the
office can answer directly. The send happens *after* the record is saved, so a
mail failure loses a notification and never an enquiry.

Delivery depends on DNS that only the client's domain owner can set, and without
it these notifications will be filtered as spam:

| Record | Why |
|---|---|
| **SPF** | Authorises the host's mail servers to send as the domain |
| **DKIM** | Signs outgoing mail so it cannot be forged in transit |
| **DMARC** | Tells receivers what to do when SPF or DKIM fails |

`mail_from` must be an address on the site's own domain, or SPF fails by
definition. If the host's local MTA proves unreliable, `send_mail()` in
`src/mail.php` is the single function to repoint at an SMTP relay.

**Form abuse.** Nothing a visitor sends is thrown away. An enquiry that trips the
hidden honeypot field, arrives within three seconds, or comes from a page whose
session has expired is stored with a flag and shown under "Flagged"; all but the
honeypot ones are emailed too, marked `[Check]`. An address may store 20 enquiries an
hour (typing mistakes do not count) and try the admin login 8 times in 15 minutes. IP
addresses are never stored raw, only as a salted hash, erased after 30 days.

If the site sits behind a CDN or proxy, list its addresses under `trusted_proxies` in
`src/config.php`. Otherwise all visitors look like one and share those limits.

**District landing pages.** `/property-for-sale/limassol` and friends exist
because the filtered register canonicalises away to `/for-sale`, which left
"property for sale in Limassol" — the query an estate agency most wants — with
nowhere to land. Each page is a filter view promoted to a real page: editorial
copy written per district, plus a stat strip, an area breakdown and a listings
grid all computed from the live register, so nothing on the page goes stale.

Only Limassol and Paphos are published. Larnaca, Famagusta and Nicosia are
seeded as drafts because they hold one listing each, and a landing page showing
one property is thin content whatever the copy says — which search engines
punish harder than having no page at all. Publish them from the admin panel
once the real register is loaded. The edit form refuses to publish a page under
150 words and flags anything under 3 listings.

**The copy in `bin/seed-locations.php` is a draft for the client to replace.**
It is deliberately qualitative — the character of each market, who buys there,
what to watch — and quotes no invented statistics, because a location page with
made-up numbers is worse than one with none. Limassol runs to 279 words and
Paphos 246; 400+ is the target, and the client's own market knowledge is what
makes these pages rank rather than the template around them.

**The name.** `name`, `legal` and the email addresses are in `src/config.php`, the logo is
`wordmark()` in `src/helpers.php`, and `ref_prefix` starts new listing references
(REM-1043). The database file keeps its old name so that existing data is found.

**Search.** Types, kinds, zones, conditions and the price steps are in `data/search.php`
(labels in `lang/`); the 267 areas, in three languages, are in `data/areas.php`. District and
area take several answers (`?district[]=limassol&area[]=marina`); areas narrow their own
district only.

**Photographs and video.** A listing takes up to 30 photographs and one video of two minutes.
The form sends each photograph on its own to `admin/media.php`, which stores it as WebP. The
video is converted in the editor's browser (H.264, 720p, about 2 Mbit/s; `assets/admin-media.js`
with the Mediabunny library) because shared hosting has no ffmpeg, then sent in pieces of up to
4 MB. Files whose form was never saved are deleted after two days. Visitors download a video
only when they press play.

**Maps.** The map is drawn by Leaflet from OpenStreetMap's own tile server, when the visitor
asks for it. That server is free for light use; for a busy site point `MAP_TILES` in
`src/seo.php` at a paid provider. In "roughly" mode the page never contains the real position.

**Home page photograph.** `assets/images/limassol-seafront*.webp`, from Pexels photo
8332870 by Mikhail Nilov (free for commercial use), recoloured to golden hour. It was
taken while the One tower was still under construction, cranes included. To replace
it, keep the file names and the 1.97:1 shape, with the towers in the right half.

**Still placeholder.** Every listing, price, photograph, team member, office
address and phone number. `/admin/settings` shows a live go-live checklist.

## Going live

1. **Upload the contents of `aura-estates/`** to the web root. It no longer needs
   anything outside that folder. `bin/build-static.py`, `bin/static-preview.js`,
   `node_modules/` and `package*.json` are not needed on the server. PHP 8.1 or later
   with `pdo_sqlite`, `mbstring`, `gd` and `fileinfo`. Do not run `bin/seed.php`: it
   fills the site with the demo listings.
2. **Never replace the whole folder on a later deploy.** `storage/` (listings,
   enquiries, password) and `uploads/` (photographs) are the client's live data.
3. **Fill in `src/config.php`**, or override it in a git-ignored
   `src/config.local.php` that returns an array: `origin` (the final `https://`
   address), `reg` (blank hides it, and the agency must show it), phone, email,
   address, `whatsapp` (blank hides the button), `notify_email` and `mail_from`.
   Offices other than the head office are in `contact.php`, the team in `about.php`.
4. **Log in** with the password from `storage/first-admin-password.txt` and change it.
5. **HTTPS and one host name:** set the real domain in the commented block in
   `.htaccess` and uncomment it.
6. **Email:** set SPF, DKIM and DMARC, then send a real enquiry and see it arrive.
7. **Backups:** a nightly cron job for `php bin/backup.php`. It keeps 14 days in
   `storage/backups/`; copy that folder off the server too.
8. **Legal:** the client's advocate approves the FAQ, residency text and `/privacy`.

Claims removed until the client can support them: €1.4B represented, €480M
transacted, 18 years / since 2009, 11 people, "licensed", professional indemnity
cover, every property visited and title-checked, never acting for both sides, and a
reply within one working day.

## The search

Every direction has **its own** search — its own `data/search.php` vocabulary, its own
`partials/search.php` markup, its own behaviour inside its `assets/app.js`. Nothing is
shared, so a folder can be lifted out and run as a standalone site, and each direction
is free to argue for a different layout:

| Direction | Layout | Intent control | Price ladder |
|---|---|---|---|
| 1 Coastal Luxury | One cream pill, hairline dividers, small-caps label over each field, icon-only button | Dropdown | Starts at €500K — prime stock only |
| 2 Neighbourhood Guide | Two bands: **where** (buy/rent, district, area, search) above **what** (type, bedrooms, price, reference) | Buy/Rent segmented toggle | From €100K, whole register |
| 3 Investor Hub | Plain labelled form on a white tile, two rows of four, footer bar with the advanced toggle and submit | Dropdown | From €150K, includes whole buildings and tenanted portfolios |

All of them carry the same fields — **For sale / For rent · District · Area · Type ·
Bedrooms · Price (min) · Price (max) · Reference**, and behind Advanced filters
**Year of construction · Total covered area · Plot area · Condition** — and all three
behave the same way:

- **District narrows Area.** Pick Paphos and the Area control drops from all 41 areas
  to the 10 in Paphos, relabelled "All of Paphos". With no district chosen it lists
  every area alphabetically.
- **Buying and renting get different money.** Switching to For rent swaps both price
  controls from the sale ladder (€100K–€5M) to a monthly one (€300–€12,000/mo).
- **Min and max stay consistent.** Choose a €500K minimum and everything below it is
  disabled in the maximum — the same for year, covered area and plot size.
- **Degrades safely.** It is a plain GET form to `/search`; without JavaScript every
  field still submits, you just lose the cascade and the ladder swap. In Direction 1
  `/search` is a real endpoint that redirects to `/for-sale` or `/for-rent`; in the
  other three it is still an unbuilt target.

To change the vocabulary for one site — add a district, retitle a property type, move
the price steps — edit that direction's `data/search.php`. Changing all three means
three edits; that is the trade for three genuinely independent sites.

## Three languages

The site publishes in **English, Russian and Greek**. Russian is the language the
high-net-worth Limassol buyer actually searches in; Greek is the domestic market —
Cypriot buyers, sellers and landlords, plus the Nicosia and Larnaca demand that never
shows up in the English figures.

**URLs.** English keeps the bare root, because that is what is already indexed and
moving it to `/en/` would throw that away. The other two sit under a prefix, and the
route segment is translated too — a transliterated slug rather than Cyrillic or Greek
script, because a percent-encoded URL is unreadable in a result listing:

```
/for-sale                      /ru/prodazha-nedvizhimosti      /el/akinita-pros-polisi
/for-rent                      /ru/arenda-nedvizhimosti        /el/akinita-pros-enoikiasi
/about                         /ru/o-kompanii                  /el/i-etaireia
/contact                       /ru/kontakty                    /el/epikoinonia
/property/<slug>               /ru/obekt/<slug>                /el/akinito/<slug>
/property-for-sale/<district>  /ru/nedvizhimost/<district>     /el/akinita/<district>
```

Record slugs stay the same in all three, so one property is one `<slug>` everywhere.

**The rule that keeps this simple: internal paths are always English.** A template
writes `url('/for-sale')` whatever language it is rendering, and `current_path()`
answers `/for-sale` whatever language was requested. The translation happens at the
two edges only — on the way out in `url()`, on the way in in `locale_resolve()`.
Nothing in between needs a language branch, which is why adding the two locales
touched the templates for their *strings* and almost never for their *links*.

Apache and the dev router both send `/ru/…` and `/el/…` to `locale.php`, which asks
`src/routing.php` which script answers the English path behind the request. One
rewrite rule rather than one per route per language.

**UI strings** live in `lang/en.php`, `lang/ru.php` and `lang/el.php` — the same keys in
each. `t('nav.for_sale')` looks up the current locale, falls back to English,
then to the key itself, so a gap degrades to readable English rather than a blank page.

Counted nouns go through `t_plural()`, because Russian has three plural forms and the
rule is not "more than one" — 21 спальня takes the same form as 1, while 5 and 11 do
not. Listing titles are built from a per-language *pattern* rather than concatenation,
since the word order differs:

```
Villa Thalassa, Germasogeia, Limassol — 5 bed villa for sale
Вилла Таласса, Гермасойя, Лимасол — вилла, 5 спален, на продажу
Βίλα Θάλασσα, Γερμασόγεια, Λεμεσός — βίλα 5 υπνοδωματίων προς πώληση
```

**Editorial content** — property descriptions, articles, district guides — is the
agency's own writing, so it is stored, not hard-coded. The `translations` table holds
one row per field per language, and every property, post and district form carries a
Translations panel with a tab per language and the English original beside each box.

Nothing is machine-translated. A field left blank falls back to the English and the
public page says so in a short note, because English shown silently inside a Russian
page reads as a broken site, whereas an honest note reads as one that has not got to
that listing yet.

`php bin/seed-translations.php` fills Russian and Greek for the five district guides —
titles, intros and meta descriptions, which are the head terms in all three languages.
The long editorial body of each guide is deliberately left for the agency.

**For search engines:** every page carries a reciprocal, self-referencing `hreflang`
set with an `x-default` pointing at English, the canonical is the locale's own URL,
and `sitemap.xml` lists all three versions of every page with the same alternates
attached. To add a fourth language: add it to `locales()`, add its route slugs, copy
`lang/en.php`, and add the prefix to the one rewrite rule in `.htaccess`.

## Notes

- **Independence.** `shared/helpers.php` serves the three pitch directions; Direction 1
  has its own copy in `src/helpers.php` so it can be deployed alone.
- **Data swap.** Every template reads from the arrays in `data/`. Replace those
  files with a repository or API call and nothing in the views changes.
- **Escaping.** All dynamic text goes through `e()`. The only raw output is the
  inline icon set in `why-cyprus.php`, which is author-controlled markup.
- **Responsiveness.** Verified at 375px and 1440px. The search row runs as a single
  line on wide screens (icon-only button), two columns on tablets, and a stacked
  full-width column with a labelled button on phones.
- **Accessibility.** Semantic landmarks throughout, `aria-expanded` on both mobile
  drawers, `aria-pressed` on the filter controls, visible focus rings, and
  `prefers-reduced-motion` guards on every animation.
- **Direction 3 is a bento.** Every section is a grid of rounded tiles of unequal
  span — hero (a full-width tile carrying the headline and the search, then image,
  stat and lead-capture tiles on the row beneath),
  a four-tile stat strip, the wizard as a green progress rail beside an ivory question
  tile, "Why Cyprus" as 3+3 then 2+2+2 with a photo tile closing the row, and
  opportunities as wide / small / three equal / full-width. Tiles share one `.tile`
  class in `partials/head.php`; only the fill changes. Palette: white ground, ivory
  `#FAF5E9` resting tiles, green `#009B4D` and tangerine `#FFCC00` for emphasis.
- **Photography.** Direction 2 uses photographs of actual Cyprus locations — Limassol
  Marina, Paphos, the Peyia sea caves, the Larnaca promenade, Protaras, old Nicosia.
  Directions 1 and 3 use generic property imagery; swap it for the client's own shoots.
- **Placeholders.** Pexels URLs are sized through `pexels()`; all copy, prices,
  yields, contact details and the registration number are illustrative.

## History

Direction 2 was originally a dark, map-first "PropTech" discovery engine. It was
scrapped on the client's call and rebuilt as the neighbourhood guide described above.
