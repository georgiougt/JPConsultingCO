/* realestatemarket.cy, Direction 1 — header state, menus, search bar, enquiry
   forms, photo viewer, map, scroll reveal. Wording comes from the page, never
   from here: this file is the same in every language. */
(function () {
    'use strict';

    var each = function (list, fn) { Array.prototype.forEach.call(list, fn); };

    /* 1. Transparent -> solid header. An open drawer keeps it solid. */
    var header = document.getElementById('site-header');
    var toggle = document.getElementById('nav-toggle');
    var drawer = document.getElementById('mobile-nav');
    var drawerOpen = false;

    var syncHeader = function () {
        if (header && header.dataset.variant !== 'solid') {
            header.dataset.state = drawerOpen || window.scrollY > 80 ? 'solid' : 'top';
        }
    };
    syncHeader();
    window.addEventListener('scroll', syncHeader, { passive: true });

    /* 2. Mobile drawer. */
    if (toggle && drawer) {
        var backdrop = document.createElement('div');
        backdrop.className = 'nav-backdrop';

        var setDrawer = function (open, returnFocus) {
            if (open === drawerOpen) { return; }
            drawerOpen = open;
            drawer.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', String(open));
            document.documentElement.classList.toggle('is-locked', open);
            if (open) { document.body.appendChild(backdrop); } else { backdrop.remove(); }
            syncHeader();
            if (!open && returnFocus) { toggle.focus(); }
        };

        toggle.addEventListener('click', function () { setDrawer(!drawerOpen, false); });
        backdrop.addEventListener('click', function () { setDrawer(false, true); });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && drawerOpen) { setDrawer(false, true); }
        });
        // Tabbing out of the end of the menu closes it behind you.
        header.addEventListener('focusout', function (event) {
            if (drawerOpen && event.relatedTarget && !header.contains(event.relatedTarget)) { setDrawer(false, false); }
        });
        window.matchMedia('(min-width: 1024px)').addEventListener('change', function () { setDrawer(false, false); });
    }

    /* 3. Language menu. The links work without this — it only collapses them. */
    var langMenu = document.querySelector('[data-lang-menu]');
    if (langMenu) {
        var langButton = langMenu.querySelector('button');
        var langList   = langMenu.querySelector('ul');

        var setLang = function (open) {
            langList.classList.toggle('hidden', !open);
            langButton.setAttribute('aria-expanded', String(open));
        };

        langButton.addEventListener('click', function () { setLang(langList.classList.contains('hidden')); });
        document.addEventListener('click', function (event) {
            if (!langMenu.contains(event.target)) { setLang(false); }
        });
        langMenu.addEventListener('focusout', function (event) {
            if (event.relatedTarget && !langMenu.contains(event.relatedTarget)) { setLang(false); }
        });
        langMenu.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !langList.classList.contains('hidden')) {
                setLang(false);
                langButton.focus();
            }
        });
    }

    /* 4. Search bar: district and area pickers, rent ladder, min/max linking. */
    var form = document.querySelector('form[data-search]');
    if (form) {
        var payload  = JSON.parse(form.querySelector('[data-search-payload]').textContent);
        var intent   = form.querySelector('[data-search-intent]');

        var refill = function (select, pairs) {
            var previous = select.value;

            select.innerHTML = '';
            select.appendChild(new Option(payload.any, ''));
            pairs.forEach(function (pair) { select.appendChild(new Option(pair[1], pair[0])); });

            select.value = previous;
            if (select.selectedIndex === -1) { select.selectedIndex = 0; }
        };

        /* District and area. Both are plain tick boxes in a <details>, so they
           work without any of this. */
        var pickers = form.querySelectorAll('[data-picker]');
        var ticked  = function (picker) { return picker.querySelectorAll('input[type=checkbox]:checked'); };
        var plain   = function (text) {
            return text.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/ς/g, 'σ').replace(/[^\p{L}\p{N}]+/gu, '');
        };
        var sumUp = function (picker) {
            var names = Array.prototype.map.call(ticked(picker), function (box) { return box.nextElementSibling.textContent; });

            picker.querySelector('[data-picker-value]').textContent = !names.length ? payload.any
                : names.length <= 2 ? names.join(', ')
                : payload.selected.replace(':count', names.length);
        };

        var districts = form.querySelector('[data-picker="district"]');
        var areas     = form.querySelector('[data-picker="area"]');
        var find      = areas.querySelector('[data-picker-find]');

        /* The areas on show: those of the ticked districts, or all of them, and
           of those the ones that match what is typed. */
        var narrow = function () {
            var wanted = Array.prototype.map.call(ticked(districts), function (box) { return box.value; });
            var typed  = plain(find.value);
            var any    = false;

            each(areas.querySelectorAll('[data-district]'), function (group) {
                var inside = !wanted.length || wanted.indexOf(group.dataset.district) !== -1;
                var shown  = 0;

                each(group.querySelectorAll('.picker-option'), function (option) {
                    if (!inside) { option.querySelector('input').checked = false; }
                    option.hidden = typed !== '' && plain(option.textContent).indexOf(typed) === -1
                        && plain(option.dataset.en || '').indexOf(typed) === -1;
                    if (!option.hidden) { shown++; }
                });
                group.hidden = !inside || shown === 0;
                any = any || !group.hidden;
            });
            areas.querySelector('[data-picker-none]').hidden = any;
            sumUp(areas);
        };
        find.addEventListener('input', narrow);
        find.addEventListener('keydown', function (event) {
            // Enter ticks the only match rather than sending the whole form.
            if (event.key !== 'Enter') { return; }
            event.preventDefault();
            var left = Array.prototype.filter.call(areas.querySelectorAll('.picker-option'), function (option) {
                return !option.hidden && !option.closest('[data-district]').hidden;
            });
            if (find.value && left.length === 1) {
                left[0].querySelector('input').checked = true;
                find.value = '';
                narrow();
            }
        });

        var shut = function (picker, focus) {
            if (!picker.open) { return; }
            picker.open = false;
            if (focus) { picker.querySelector('summary').focus(); }
        };
        each(pickers, function (picker) {
            picker.addEventListener('change', function () {
                sumUp(picker);
                if (picker === districts) { narrow(); }
            });
            picker.addEventListener('toggle', function () {
                if (picker.open) {
                    picker.querySelector('.picker-panel').scrollIntoView({ block: 'nearest' });
                    each(pickers, function (other) { if (other !== picker) { shut(other, false); } });
                } else if (find.value && picker === areas) {
                    find.value = '';
                    narrow();
                }
            });
            picker.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && picker.open) { event.preventDefault(); shut(picker, true); }
            });
            picker.addEventListener('focusout', function (event) {
                if (event.relatedTarget && !picker.contains(event.relatedTarget)) { shut(picker, false); }
            });
            picker.querySelector('[data-picker-done]').addEventListener('click', function () { shut(picker, true); });
            picker.querySelector('[data-picker-clear]').addEventListener('click', function () {
                each(ticked(picker), function (box) { box.checked = false; });
                if (picker === areas) { find.value = ''; }
                sumUp(picker);
                narrow();
            });
            // The dimmed page behind the sheet on a phone is part of the panel's
            // shadow, so a click there lands outside and closes it.
            document.addEventListener('click', function (event) {
                if (!picker.contains(event.target)) { shut(picker, false); }
            });
        });
        narrow();

        /* Kinds of property and planning zones follow the chosen type, and some
           conditions belong to one register. What is hidden is not sent. */
        var type  = form.querySelector('[data-search-type]');
        var apply = function () {
            each(form.querySelectorAll('[data-for-type]'), function (group) {
                var idle = group.dataset.forType !== type.value;
                group.toggleAttribute('data-idle', idle);
                group.disabled = idle;
            });
            each(form.querySelectorAll('[data-only]'), function (pill) {
                var idle = pill.dataset.only !== intent.value;
                pill.toggleAttribute('data-idle', idle);
                pill.querySelector('input').disabled = idle;
            });
        };
        type.addEventListener('change', apply);
        intent.addEventListener('change', apply);
        // The Back button brings ticks back after this has run.
        window.addEventListener('pageshow', function () { apply(); narrow(); sumUp(districts); });
        apply();

        var links = [];

        intent.addEventListener('change', function () {
            var ladder = payload.prices[intent.value] || payload.prices.sale;

            each(form.querySelectorAll('[data-range="price"]'), function (select) { refill(select, ladder); });
            links.forEach(function (link) { link(); });
        });

        /* A minimum must never sit above the chosen maximum. */
        ['price', 'year', 'covered', 'plot'].forEach(function (name) {
            var min = form.querySelector('[data-range="' + name + '"][data-bound="min"]');
            var max = form.querySelector('[data-range="' + name + '"][data-bound="max"]');
            if (!min || !max) { return; }

            var sync = function () {
                var floor   = min.value ? Number(min.value) : null;
                var ceiling = max.value ? Number(max.value) : null;

                each(max.options, function (opt) {
                    opt.disabled = Boolean(opt.value) && floor !== null && Number(opt.value) < floor;
                });
                each(min.options, function (opt) {
                    opt.disabled = Boolean(opt.value) && ceiling !== null && Number(opt.value) > ceiling;
                });
            };

            min.addEventListener('change', sync);
            max.addEventListener('change', sync);
            links.push(sync);
            sync();
        });

        var searchToggle = form.querySelector('[data-search-toggle]');
        if (searchToggle) {
            var advanced = document.getElementById(searchToggle.getAttribute('aria-controls'));
            var chevron  = form.querySelector('[data-search-chevron]');

            searchToggle.addEventListener('click', function () {
                var open = advanced.dataset.open !== 'true';

                advanced.dataset.open = String(open);
                searchToggle.setAttribute('aria-expanded', String(open));
                if (chevron) { chevron.style.transform = open ? 'rotate(180deg)' : ''; }
            });
        }

        /* On a phone the register's search starts folded. */
        var filterToggle = form.querySelector('[data-filter-toggle]');
        if (filterToggle) {
            filterToggle.addEventListener('click', function () {
                var open = form.querySelector('[data-filter-body]').classList.toggle('is-open');
                filterToggle.setAttribute('aria-expanded', String(open));
            });
        }
    }

    each(document.querySelectorAll('[data-autosubmit]'), function (select) {
        select.addEventListener('change', function () { select.form.submit(); });
    });

    /* 5. After an enquiry is sent or refused, take the visitor to the answer. */
    var answer = document.querySelector('[data-form-answer]');
    if (answer) {
        var focusAnswer = function () {
            // Only while the visitor has not moved on to a field themselves.
            if (document.activeElement && document.activeElement !== document.body) { return; }
            answer.focus({ preventScroll: true });
        };
        focusAnswer();
        (answer.closest('#enquire') || answer).scrollIntoView();

        // Following #enquire, the browser drops the focus once more while the
        // page is still loading; put it back.
        var refocus = function () { setTimeout(focusAnswer, 0); };
        answer.addEventListener('blur', refocus);
        window.addEventListener('load', function () {
            refocus();
            setTimeout(function () { answer.removeEventListener('blur', refocus); }, 50);
        });
    }

    /* 6. The phone's call / enquire bar steps aside while the form is on screen. */
    var bar     = document.querySelector('[data-action-bar]');
    var enquire = document.getElementById('enquire');
    if (bar && enquire && 'IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            bar.classList.toggle('is-away', entries[entries.length - 1].isIntersecting);
        }, { rootMargin: '0px 0px -25% 0px' }).observe(enquire);
    }

    /* 7. The map belongs to someone else: it loads when it is asked for. */
    each(document.querySelectorAll('[data-map]'), function (holder) {
        holder.querySelector('button').addEventListener('click', function () {
            var frame = document.createElement('iframe');
            frame.src = holder.dataset.map;
            frame.title = holder.dataset.mapTitle;
            frame.className = 'absolute inset-0 h-full w-full border-0';
            frame.referrerPolicy = 'no-referrer-when-downgrade';
            frame.tabIndex = 0;
            holder.replaceChildren(frame);
            frame.focus();
        });
    });

    /* The map of a listing: the same promise, drawn by Leaflet so that it can
       show a neighbourhood instead of a point. */
    each(document.querySelectorAll('[data-street-map]'), function (holder) {
        var spot = JSON.parse(holder.dataset.streetMap);
        var link = holder.querySelector('a');

        link.addEventListener('click', function (event) {
            if (event.metaKey || event.ctrlKey || event.shiftKey) { return; }
            event.preventDefault();
            if (holder.dataset.loading) { return; }
            holder.dataset.loading = '1';

            var style = document.createElement('link');
            style.rel = 'stylesheet';
            style.href = spot.style;
            var script = document.createElement('script');
            script.src = spot.script;
            // Could not be loaded: follow the link after all.
            script.onerror = style.onerror = function () { window.location.href = link.href; };
            var parts = 2;
            script.onload = style.onload = function () {
                if (--parts > 0) { return; }
                holder.replaceChildren();
                var L   = window.L;
                var map = L.map(holder, { scrollWheelZoom: false }).setView([spot.lat, spot.lng], spot.exact ? 16 : 14);
                L.tileLayer(spot.tiles, { maxZoom: 19, attribution: spot.credit }).addTo(map);
                if (spot.exact) {
                    L.marker([spot.lat, spot.lng], {
                        keyboard: false,
                        icon: L.divIcon({ className: 'map-pin', iconSize: [28, 40], iconAnchor: [14, 38] })
                    }).addTo(map);
                } else {
                    L.circle([spot.lat, spot.lng], { radius: spot.radius, color: '#7a5313', weight: 2, fillColor: '#c2872a', fillOpacity: 0.22 }).addTo(map);
                }
                holder.tabIndex = -1;
                holder.focus({ preventScroll: true });
            };
            document.head.append(style, script);
        });
    });

    /* The film of a listing: nothing of it is fetched before this click. */
    each(document.querySelectorAll('[data-video]'), function (holder) {
        var link = holder.querySelector('a');
        var play = function (event) {
            if (event.metaKey || event.ctrlKey || event.shiftKey) { return; }
            event.preventDefault();
            var video = holder.querySelector('video');
            if (!video) {
                video = document.createElement('video');
                video.controls = true;
                video.playsInline = true;
                video.poster = link.querySelector('img').src;
                video.src = link.href;
                video.className = 'mx-auto block max-h-[80svh] w-full';
                holder.replaceChildren(video);
                // An upright film is taller than the picture it replaces.
                video.addEventListener('loadedmetadata', function () { holder.scrollIntoView({ block: 'center' }); }, { once: true });
            }
            holder.scrollIntoView({ block: 'center' });
            video.focus({ preventScroll: true });
            // Refused by a phone saving power: the controls are there.
            Promise.resolve(video.play()).catch(function () {});
        };
        link.addEventListener('click', play);
        each(document.querySelectorAll('[data-video-open]'), function (button) { button.addEventListener('click', play); });
    });

    /* 8. Photo viewer. <dialog> brings the focus trap, Escape and the return of
       focus; without it the photographs stay plain links. */
    var gallery = document.querySelector('[data-gallery]');
    if (gallery && typeof HTMLDialogElement === 'function') {
        var shots  = gallery.querySelectorAll('.gallery a');
        var words  = gallery.dataset;
        var at     = 0;
        var viewer = document.createElement('dialog');

        var make = function (tag, className, label, path) {
            var el = document.createElement(tag);
            el.className = className;
            if (label) {
                el.type = 'button';
                el.setAttribute('aria-label', label);
                el.innerHTML = '<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' + path + '"/></svg>';
            }
            viewer.appendChild(el);
            return el;
        };

        viewer.className = 'lightbox';
        viewer.setAttribute('aria-label', words.title);

        var stage = make('div', 'lightbox-stage');
        var photo = document.createElement('img');
        stage.appendChild(photo);
        var count = make('p', 'lightbox-count');
        count.setAttribute('aria-live', 'polite');
        var close = make('button', 'lightbox-close', words.close, 'M6 18 18 6M6 6l12 12');
        var prev  = make('button', 'lightbox-prev', words.prev, 'M15.75 19.5 8.25 12l7.5-7.5');
        var next  = make('button', 'lightbox-next', words.next, 'm8.25 4.5 7.5 7.5-7.5 7.5');
        prev.hidden = next.hidden = shots.length < 2;
        if (shots.length < 2) { prev.style.display = next.style.display = 'none'; }
        document.body.appendChild(viewer);

        var show = function (index) {
            at = (index + shots.length) % shots.length;
            photo.style.opacity = '0';
            photo.src = shots[at].href;
            photo.alt = shots[at].querySelector('img').alt;
            count.textContent = (at + 1) + ' / ' + shots.length;
            [at + 1, at - 1].forEach(function (near) {
                new Image().src = shots[(near + shots.length) % shots.length].href;
            });
        };
        photo.addEventListener('load', function () { photo.style.opacity = ''; });
        photo.addEventListener('error', function () { photo.style.opacity = ''; });

        var open = function (index) {
            show(index);
            viewer.showModal();
            document.documentElement.classList.add('is-locked');
            close.focus();
        };

        each(shots, function (link, index) {
            link.addEventListener('click', function (event) {
                if (event.metaKey || event.ctrlKey || event.shiftKey) { return; }
                event.preventDefault();
                open(index);
            });
        });
        var all = gallery.querySelector('[data-gallery-open]');
        if (all) { all.addEventListener('click', function () { open(0); }); }

        close.addEventListener('click', function () { viewer.close(); });
        prev.addEventListener('click', function () { show(at - 1); });
        next.addEventListener('click', function () { show(at + 1); });
        stage.addEventListener('click', function (event) {
            if (event.target === stage) { viewer.close(); }
        });
        viewer.addEventListener('close', function () {
            document.documentElement.classList.remove('is-locked');
        });
        viewer.addEventListener('keydown', function (event) {
            var step = { ArrowLeft: at - 1, ArrowRight: at + 1, Home: 0, End: shots.length - 1 }[event.key];
            if (step !== undefined) {
                event.preventDefault();
                show(step);
            }
        });

        var startX = null;
        stage.addEventListener('touchstart', function (event) {
            startX = event.touches.length === 1 ? event.touches[0].clientX : null;
        }, { passive: true });
        stage.addEventListener('touchend', function (event) {
            if (startX === null || shots.length < 2) { return; }
            var moved = event.changedTouches[0].clientX - startX;
            startX = null;
            if (Math.abs(moved) > 45) { show(moved < 0 ? at + 1 : at - 1); }
        });
    }

    /* 9. Reveal sections on first entry. */
    var targets = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -12% 0px', threshold: 0.05 });
        each(targets, function (el) { observer.observe(el); });
    } else {
        each(targets, function (el) { el.classList.add('is-visible'); });
    }

    /* Everything above ran: partials/head.php may leave .js on. */
    window.jpReady = true;
})();
