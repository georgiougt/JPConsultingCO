/* JP Consulting Co, Direction 1 — header state, mobile drawer, scroll reveal. */
(function () {
    'use strict';

    /* 1. Transparent -> solid header. */
    var header = document.getElementById('site-header');
    if (header && header.dataset.variant !== 'solid') {
        var sync = function () {
            header.dataset.state = window.scrollY > 80 ? 'solid' : 'top';
        };
        sync();
        window.addEventListener('scroll', sync, { passive: true });
    }

    /* 2. Mobile drawer. */
    var toggle = document.getElementById('nav-toggle');
    var drawer = document.getElementById('mobile-nav');
    if (toggle && drawer) {
        toggle.addEventListener('click', function () {
            var open = drawer.classList.toggle('hidden') === false;
            toggle.setAttribute('aria-expanded', String(open));
            if (open && header) { header.dataset.state = 'solid'; }
        });
    }

    /* 4. Search bar: District -> Area cascade, rent ladder, min/max linking. */
    var form = document.querySelector('form[data-search]');
    if (form) {
        var payload  = JSON.parse(form.querySelector('[data-search-payload]').textContent);
        var district = form.querySelector('[data-search-district]');
        var area     = form.querySelector('[data-search-area]');
        var intent   = form.querySelector('[data-search-intent]');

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
            refill(area, payload.areas[key] || [], 'All of ' + district.options[district.selectedIndex].textContent);
        });

        intent.addEventListener('change', function () {
            var ladder = payload.prices[intent.value] || payload.prices.sale;

            form.querySelectorAll('[data-range="price"]').forEach(function (select) {
                var isMin = select.dataset.bound === 'min';
                refill(select, ladder, isMin ? 'No minimum' : 'No maximum');
            });
        });

        /* A minimum must never sit above the chosen maximum. */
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

    /* 3. Language menu. The links work without this — it only collapses them. */
    var langMenu = document.querySelector('[data-lang-menu]');
    if (langMenu) {
        var langButton = langMenu.querySelector('button');
        var langList   = langMenu.querySelector('ul');

        var closeLang = function () {
            langList.classList.add('hidden');
            langButton.setAttribute('aria-expanded', 'false');
        };

        langButton.addEventListener('click', function (event) {
            event.stopPropagation();
            var open = langList.classList.toggle('hidden');
            langButton.setAttribute('aria-expanded', String(!open));
        });

        document.addEventListener('click', function (event) {
            if (!langMenu.contains(event.target)) { closeLang(); }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { closeLang(); }
        });
    }

    /* 4. Reveal sections on first entry. */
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
    }, { rootMargin: '0px 0px -12% 0px', threshold: 0.05 });
    targets.forEach(function (el) { observer.observe(el); });
})();
