(() => {
    'use strict';
    const t = (source, parameters = {}) => globalThis.siteTranslate ? globalThis.siteTranslate(source, parameters) : source.replace(/:([A-Za-z0-9_]+)/g, (match, key) => parameters[key] ?? match);

    const dialog = document.getElementById('batikImageDialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const preview = document.getElementById('batikImagePreview');
    const caption = document.getElementById('batikImageCaption');

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[data-batik-image]');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

        event.preventDefault();
        preview.src = link.href;
        preview.alt = link.dataset.imageAlt;
        caption.textContent = link.dataset.caption;
        dialog.showModal();
        document.body.classList.add('batik-image-open');
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });

    dialog.addEventListener('close', () => {
        document.body.classList.remove('batik-image-open');
        preview.removeAttribute('src');
    });
})();

(() => {
    'use strict';
    const t = (source, parameters = {}) => globalThis.siteTranslate ? globalThis.siteTranslate(source, parameters) : source.replace(/:([A-Za-z0-9_]+)/g, (match, key) => parameters[key] ?? match);

    const byId = (id) => document.getElementById(id);
    const steps = [...document.querySelectorAll('[data-process-step]')];
    if (!steps.length || !byId('guideControls')) return;

    const ids = steps.map((step) => Number(step.dataset.processStep));
    const buttons = [...document.querySelectorAll('[data-guide-step]')];
    const starts = [...document.querySelectorAll('[data-start-guide]')];
    const guideOnly = [...document.querySelectorAll('[data-guide-only]')];
    let stagePicker;
    const stageSelect = byId('guideJump');
    if (stageSelect) {
        import('./designer-selects.js').then(({ enhanceDesignerSelects }) => {
            stagePicker = enhanceDesignerSelects([stageSelect], { idPrefix: 'guideStage', classPrefix: 'guide-stage' });
            window.matchMedia('(min-width: 992px)').addEventListener('change', () => stagePicker.close());
        }).catch(() => { /* Keep the native picker if the enhancement cannot load. */ });
    }
    const storageKey = 'rbb-batik-guide-v1';
    let current = ids[0], completed = new Set(), guided = false;

    try {
        const saved = JSON.parse(localStorage.getItem(storageKey));
        if (saved?.version === 1) {
            if (ids.includes(saved.current)) current = saved.current;
            if (Array.isArray(saved.completed)) completed = new Set(saved.completed.filter((id) => ids.includes(id)));
        }
    } catch { /* The guide also works without browser storage. */ }

    function save() {
        try {
            localStorage.setItem(storageKey, JSON.stringify({ version: 1, current, completed: [...completed] }));
            byId('guideStorageStatus').textContent = t('Kemajuan tersimpan di perangkat ini');
        } catch {
            byId('guideStorageStatus').textContent = t('Kemajuan hanya tersedia selama halaman ini terbuka');
        }
    }

    function updateUrl() {
        const url = new URL(window.location.href);
        url.searchParams.delete('panduan');
        if (guided) url.searchParams.set('guide', '1');
        else url.searchParams.delete('guide');
        url.hash = guided ? `step-${current}` : 'batik-process';
        window.history.replaceState(null, '', url);
    }

    function render(focus = false) {
        byId('guideControls').hidden = !guided;
        byId('guideFooter').hidden = !guided;
        starts.forEach((link) => { link.hidden = guided && link.dataset.guideReturn !== 'true'; });
        const shortcutLabel = byId('guideShortcutLabel');
        if (shortcutLabel) shortcutLabel.textContent = guided ? shortcutLabel.dataset.guidedLabel : shortcutLabel.dataset.overviewLabel;
        guideOnly.forEach((detail) => { detail.hidden = !guided; });
        steps.forEach((step) => { step.hidden = guided && Number(step.dataset.processStep) !== current; });
        byId('batikProcessList').classList.toggle('is-guided', guided);
        byId('guideLayout')?.classList.toggle('is-guided-layout', guided);
        if (byId('guideJump')) byId('guideJump').value = String(current);
        stagePicker?.sync();

        const index = ids.indexOf(current);
        byId('guidePosition').textContent = t("Tahap :current dari :total", { current: index + 1, total: ids.length });
        byId('guidePrevious').disabled = index === 0;
        byId('guideNext').disabled = index === ids.length - 1;
        byId('guideNext').textContent = index === ids.length - 1 ? t('Tahap terakhir') : t('Berikutnya →');
        byId('guideComplete').checked = completed.has(current);
        byId('guideProgress').value = completed.size;
        byId('guideProgressLabel').textContent = t(":count dari :total tahap sudah dipelajari", { count: completed.size, total: ids.length });
        byId('guideFinish').hidden = completed.size !== ids.length;
        buttons.forEach((button) => {
            const id = Number(button.dataset.guideStep);
            if (id === current) button.setAttribute('aria-current', 'step');
            else button.removeAttribute('aria-current');
            button.classList.toggle('is-complete', completed.has(id));
            button.querySelector('.guided-done-label').hidden = !completed.has(id);
        });

        if (focus) {
            const target = guided ? steps[index].querySelector('h3') : byId('batik-process-title');
            target.focus({ preventScroll: true });
            target.scrollIntoView({ block: 'start', behavior: 'auto' });
        }
    }

    function goTo(id) {
        if (!ids.includes(id)) return;
        current = id;
        save(); updateUrl(); render(true);
    }

    starts.forEach((link) => link.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const selected = Number(link.dataset.startGuide);
        if (ids.includes(selected)) current = selected;
        event.preventDefault(); guided = true;
        save(); updateUrl(); render(true);
    }));
    buttons.forEach((button) => button.addEventListener('click', () => goTo(Number(button.dataset.guideStep))));
    byId('guideJump')?.addEventListener('change', (event) => goTo(Number(event.target.value)));
    byId('guidePrevious').addEventListener('click', () => goTo(ids[ids.indexOf(current) - 1]));
    byId('guideNext').addEventListener('click', () => goTo(ids[ids.indexOf(current) + 1]));
    byId('guideComplete').addEventListener('change', (event) => {
        if (event.target.checked) completed.add(current);
        else completed.delete(current);
        save(); render();
    });
    byId('guideOverview').addEventListener('click', () => {
        guided = false; updateUrl(); render(true);
    });

    function readLocation() {
        const url = new URL(window.location.href);
        guided = (url.searchParams.get('guide') ?? url.searchParams.get('panduan')) === '1';
        const id = Number(url.hash.match(/^#(?:step|tahap)-(\d+)$/)?.[1]);
        if (guided && ids.includes(id)) current = id;
        if (guided) save();
        render();

        const legacyAnchors = {
            '#proses-membatik': '#batik-process',
            '#motif-bintan': '#bintan-motifs',
            '#isi-batik': '#batik-content',
        };
        const originalHash = url.hash;
        url.hash = legacyAnchors[url.hash] ?? url.hash.replace(/^#tahap-/, '#step-');
        const hasLegacyQuery = url.searchParams.has('panduan');
        if (hasLegacyQuery) {
            if (!url.searchParams.has('guide')) url.searchParams.set('guide', url.searchParams.get('panduan'));
            url.searchParams.delete('panduan');
        }
        if (hasLegacyQuery || url.hash !== originalHash) window.history.replaceState(null, '', url);
        if (url.hash !== originalHash) byId(url.hash.slice(1))?.scrollIntoView({ block: 'start', behavior: 'auto' });
    }
    window.addEventListener('popstate', readLocation);
    window.addEventListener('hashchange', readLocation);
    readLocation();
})();
