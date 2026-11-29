/* JP Consulting Co, Direction 3 — mobile nav + the three-step shortlist wizard. */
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

    /* --- Search panel: District -> Area, sale/rent ladders, min/max linking. --- */
    var searchForm = document.querySelector('form[data-search]');
    if (searchForm) {
        var payload  = JSON.parse(searchForm.querySelector('[data-search-payload]').textContent);
        var district = searchForm.querySelector('[data-search-district]');
        var area     = searchForm.querySelector('[data-search-area]');
        var intent   = searchForm.querySelector('[data-search-intent]');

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
                refill(area, everywhere, 'All areas');
                return;
            }
            refill(area, payload.areas[key] || [], 'All of ' + district.options[district.selectedIndex].textContent);
        });

        intent.addEventListener('change', function () {
            var ladder = payload.prices[intent.value] || payload.prices.sale;

            searchForm.querySelectorAll('[data-range="price"]').forEach(function (select) {
                var isMin = select.dataset.bound === 'min';
                refill(select, ladder, isMin ? 'No minimum' : 'No maximum');
            });
        });

        ['price', 'year', 'covered', 'plot'].forEach(function (name) {
            var min = searchForm.querySelector('[data-range="' + name + '"][data-bound="min"]');
            var max = searchForm.querySelector('[data-range="' + name + '"][data-bound="max"]');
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

        var searchToggle = searchForm.querySelector('[data-search-toggle]');
        if (searchToggle) {
            var advanced = document.getElementById(searchToggle.getAttribute('aria-controls'));
            var chevron  = searchForm.querySelector('[data-search-chevron]');

            searchToggle.addEventListener('click', function () {
                var open = advanced.hidden;

                advanced.hidden = !open;
                searchToggle.setAttribute('aria-expanded', String(open));
                if (chevron) { chevron.style.transform = open ? 'rotate(180deg)' : ''; }
            });
        }
    }

    /* --- Wizard. --- */
    var form = document.getElementById('wizard-form');
    if (!form) { return; }

    var panels  = Array.prototype.slice.call(form.querySelectorAll('[data-step-panel]'));
    var markers = Array.prototype.slice.call(document.querySelectorAll('[data-step-marker]'));
    var back    = document.getElementById('wizard-back');
    var next    = document.getElementById('wizard-next');
    var submit  = document.getElementById('wizard-submit');
    var hint    = document.getElementById('wizard-hint');

    var last    = panels.length;          /* Final panel is the summary. */
    var current = 1;

    function answeredOn(step) {
        var panel = panels[step - 1];
        if (!panel || step === last) { return true; }
        return !!panel.querySelector('input[type="radio"]:checked');
    }

    function paintSummary() {
        form.querySelectorAll('[data-summary]').forEach(function (cell) {
            var checked = form.querySelector('input[name="' + cell.dataset.summary + '"]:checked');
            cell.textContent = checked ? checked.dataset.answerTitle : '—';
        });
    }

    function show(step) {
        current = Math.min(Math.max(step, 1), last);

        panels.forEach(function (panel, index) {
            panel.classList.toggle('is-active', index + 1 === current);
        });

        markers.forEach(function (marker) {
            var number = Number(marker.dataset.stepMarker);
            marker.classList.toggle('is-active', number === current);
            marker.classList.toggle('is-done', number < current);
        });

        back.disabled = current === 1;
        next.classList.toggle('hidden', current === last);
        submit.classList.toggle('hidden', current !== last);

        /* The prompt only appears when someone tries to skip a step. */
        if (hint) { hint.classList.add('hidden'); }

        if (current === last) { paintSummary(); }
    }

    /* Selecting an option advances the wizard — one tap per step. */
    form.addEventListener('change', function (event) {
        if (event.target.matches('[data-answer]')) {
            if (hint) { hint.classList.add('hidden'); }
            window.setTimeout(function () { show(current + 1); }, 220);
        }
    });

    next.addEventListener('click', function () {
        if (!answeredOn(current)) {
            if (hint) { hint.classList.remove('hidden'); }
            return;
        }
        show(current + 1);
    });

    back.addEventListener('click', function () { show(current - 1); });

    show(1);
})();
