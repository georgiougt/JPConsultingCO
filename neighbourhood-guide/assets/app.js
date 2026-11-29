/* JP Consulting Co, Direction 2 — mobile nav, lifestyle filter, scroll reveal. */
(function () {
    'use strict';

    /* --- Mobile navigation. --- */
    var toggle = document.getElementById('nav-toggle');
    var drawer = document.getElementById('mobile-nav');
    if (toggle && drawer) {
        toggle.addEventListener('click', function () {
            var open = drawer.classList.toggle('hidden') === false;
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    /* --- Search panel: District -> Area, buy/rent ladders, min/max linking. --- */
    var form = document.querySelector('form[data-search]');
    if (form) {
        var payload  = JSON.parse(form.querySelector('[data-search-payload]').textContent);
        var district = form.querySelector('[data-search-district]');
        var area     = form.querySelector('[data-search-area]');
        var intents  = form.querySelectorAll('[data-search-intent]');

        var everywhere = [];
        Object.keys(payload.areas).forEach(function (key) {
            everywhere = everywhere.concat(payload.areas[key]);
        });
        everywhere.sort(function (a, b) { return a[1].localeCompare(b[1]); });

        var refill = function (select, pairs, placeholder) {
            var previous = select.value;

            select.innerHTML = '';
            select.appendChild(new Option(placeholder, ''));
            pairs.forEach(function (pair) { select.appendChild(new Option(pair[1], pair[0])); });

            select.value = previous;
            if (select.selectedIndex === -1) { select.selectedIndex = 0; }
        };

        district.addEventListener('change', function () {
            var key = district.value;

            if (!key) {
                refill(area, everywhere, 'Any area');
                return;
            }
            refill(area, payload.areas[key] || [], 'Anywhere in ' + district.options[district.selectedIndex].textContent);
        });

        /* Buy and rent are different conversations about money. */
        intents.forEach(function (radio) {
            radio.addEventListener('change', function () {
                var ladder = payload.prices[radio.value] || payload.prices.sale;

                form.querySelectorAll('[data-range="price"]').forEach(function (select) {
                    var isMin = select.dataset.bound === 'min';
                    refill(select, ladder, isMin ? 'No minimum' : 'No maximum');
                });
            });
        });

        ['price', 'year', 'covered', 'plot'].forEach(function (name) {
            var min = form.querySelector('[data-range="' + name + '"][data-bound="min"]');
            var max = form.querySelector('[data-range="' + name + '"][data-bound="max"]');
            if (!min || !max) { return; }

            var sync = function () {
                var floor   = min.value ? Number(min.value) : null;
                var ceiling = max.value ? Number(max.value) : null;

                Array.prototype.forEach.call(max.options, function (opt) {
                    opt.disabled = Boolean(opt.value) && floor !== null && Number(opt.value) < floor;
                });
                Array.prototype.forEach.call(min.options, function (opt) {
                    opt.disabled = Boolean(opt.value) && ceiling !== null && Number(opt.value) > ceiling;
                });
            };

            min.addEventListener('change', sync);
            max.addEventListener('change', sync);
            sync();
        });

        var searchToggle = form.querySelector('[data-search-toggle]');
        if (searchToggle) {
            var advanced = document.getElementById(searchToggle.getAttribute('aria-controls'));
            var chevron  = form.querySelector('[data-search-chevron]');

            searchToggle.addEventListener('click', function () {
                var open = advanced.hidden;

                advanced.hidden = !open;
                searchToggle.setAttribute('aria-expanded', String(open));
                if (chevron) { chevron.style.transform = open ? 'rotate(180deg)' : ''; }
            });
        }
    }

    /* --- Lifestyle filter.
       Chips combine with AND: "By the sea" + "Quiet" shows only areas that are both. --- */
    var chips = Array.prototype.slice.call(document.querySelectorAll('[data-filter]'));
    var cards = Array.prototype.slice.call(document.querySelectorAll('[data-area]'));
    var count = document.getElementById('area-count');
    var empty = document.getElementById('area-empty');

    var ON  = ['border-ink-900', 'bg-ink-900', 'text-white'];
    var OFF = ['border-paper-200', 'text-ink-700', 'hover:border-ink-900'];

    function paint(chip, selected) {
        chip.setAttribute('aria-pressed', String(selected));
        (selected ? OFF : ON).forEach(function (c) { chip.classList.remove(c); });
        (selected ? ON : OFF).forEach(function (c) { chip.classList.add(c); });
    }

    function selected() {
        return chips
            .filter(function (chip) { return chip.getAttribute('aria-pressed') === 'true'; })
            .map(function (chip) { return chip.dataset.filter; })
            .filter(function (slug) { return slug !== 'all'; });
    }

    function apply() {
        var wanted = selected();
        var shown  = 0;

        cards.forEach(function (card) {
            var traits = card.dataset.traits.split(' ');
            var match  = wanted.every(function (slug) { return traits.indexOf(slug) !== -1; });

            card.hidden = !match;
            if (match) { shown += 1; }
        });

        if (count) { count.textContent = shown; }
        if (empty) { empty.hidden = shown !== 0; }
    }

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            if (chip.dataset.filter === 'all') {
                chips.forEach(function (other) { paint(other, other === chip); });
            } else {
                paint(chip, chip.getAttribute('aria-pressed') !== 'true');

                var any = selected().length > 0;
                chips.forEach(function (other) {
                    if (other.dataset.filter === 'all') { paint(other, !any); }
                });
            }

            apply();
        });
    });

    /* --- Reveal sections on first entry. --- */
    var targets = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
        targets.forEach(function (el) { el.classList.add('is-visible'); });
        return;
    }
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -10% 0px', threshold: 0.04 });
    targets.forEach(function (el) { observer.observe(el); });
})();
