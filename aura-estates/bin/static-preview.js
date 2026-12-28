/*
 * Static preview only. bin/build-static.py copies this into the GitHub Pages
 * build; the PHP site never loads it.
 *
 * On Pages there is no server to receive an enquiry, run a search or log a
 * member of staff in. Rather than let those 404 or fail silently, this says
 * so in the visitor's language and keeps navigation working.
 */
(function () {
    var lang = (document.documentElement.lang || 'en').slice(0, 2);

    var copy = {
        en: {
            banner: 'Preview — enquiries, search filters and the staff area are switched off on this copy.',
            form: 'Enquiries are switched off in this preview. Please call or email the office instead.'
        },
        ru: {
            banner: 'Предпросмотр — запросы, фильтры поиска и вход для сотрудников в этой копии отключены.',
            form: 'В режиме предпросмотра запросы отключены. Пожалуйста, позвоните или напишите в офис.'
        },
        el: {
            banner: 'Προεπισκόπηση — τα ερωτήματα, τα φίλτρα αναζήτησης και η είσοδος προσωπικού είναι απενεργοποιημένα.',
            form: 'Τα ερωτήματα είναι απενεργοποιημένα στην προεπισκόπηση. Παρακαλώ καλέστε ή στείλτε email στο γραφείο.'
        }
    };
    var t = copy[lang] || copy.en;

    /* 1. A small, dismissible notice so nobody mistakes this for the live site. */
    var banner = document.createElement('div');
    banner.setAttribute('role', 'status');
    banner.style.cssText = 'position:fixed;left:16px;right:16px;bottom:16px;z-index:60;max-width:560px;'
        + 'margin:0 auto;display:flex;gap:12px;align-items:center;padding:12px 16px;border-radius:14px;'
        + 'background:#1c1917;color:#f5f5f4;font:500 13px/1.45 Inter,system-ui,sans-serif;'
        + 'box-shadow:0 10px 30px rgba(0,0,0,.25)';
    var text = document.createElement('span');
    text.textContent = t.banner;
    text.style.flex = '1';
    var close = document.createElement('button');
    close.type = 'button';
    close.setAttribute('aria-label', '×');
    close.textContent = '×';
    close.style.cssText = 'background:none;border:0;color:inherit;font-size:20px;line-height:1;cursor:pointer;padding:0 4px';
    banner.appendChild(text);
    banner.appendChild(close);
    document.body.appendChild(banner);

    /* Keep it clear of the Call / Enquire bar on a property page, and leave
       room under the footer so its last lines can still be read. */
    var bar = document.querySelector('[data-action-bar]');
    var footer = document.querySelector('footer');
    function place() {
        var above = bar ? Math.max(0, window.innerHeight - bar.getBoundingClientRect().top) : 0;
        if (!bar || !bar.offsetHeight || above > bar.offsetHeight + 1) { above = 0; }
        banner.style.bottom = (above + 16) + 'px';
        if (footer) { footer.style.paddingBottom = (banner.offsetHeight + 32) + 'px'; }
    }
    place();
    window.addEventListener('scroll', place, { passive: true });
    window.addEventListener('resize', place);
    if (bar) { bar.addEventListener('transitionend', place); }
    close.addEventListener('click', function () {
        window.removeEventListener('scroll', place);
        window.removeEventListener('resize', place);
        if (bar) { bar.removeEventListener('transitionend', place); }
        if (footer) { footer.style.paddingBottom = ''; }
        banner.remove();
    });

    /* 2. Forms that post to the server: explain instead of failing. */
    document.querySelectorAll('form').forEach(function (form) {
        if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post') { return; }
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            var note = form.querySelector('[data-preview-note]');
            if (!note) {
                note = document.createElement('p');
                note.setAttribute('data-preview-note', '');
                note.setAttribute('role', 'alert');
                note.style.cssText = 'margin-top:16px;padding:12px 16px;border-radius:10px;'
                    + 'background:#fef3c7;color:#78350f;font-size:14px';
                form.appendChild(note);
            }
            note.textContent = t.form;
        });
    });

    /* 3. The search bar: go to the right register in the current language.
          The first two links in the main navigation are always For sale and
          For rent, already translated, so no URL is duplicated here. */
    var nav = document.querySelectorAll('#site-header nav[aria-label] a');
    if (nav.length >= 2) {
        document.querySelectorAll('form[data-search]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                var intent = form.querySelector('[name="intent"]');
                window.location.href = (intent && intent.value === 'rent' ? nav[1] : nav[0]).href;
            });
        });
    }

    /* 4. The staff area does not exist here. */
    document.querySelectorAll('a[href$="/admin"], a[href*="/admin/"]').forEach(function (link) {
        (link.closest('li') || link).remove();
    });
})();
