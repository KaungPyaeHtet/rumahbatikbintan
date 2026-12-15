(() => {
    'use strict';

    document.querySelectorAll('[data-batik-photo]').forEach((field) => {
        const previews = field.querySelectorAll('[data-batik-photo-preview]');
        const file = field.querySelector('[data-batik-photo-file]');
        const original = field.querySelector('[data-batik-photo-path]').value;
        let previewUrl;

        const show = (source) => {
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = undefined;
            previews.forEach((preview) => {
                preview.hidden = !source;
                if (source) preview.src = source;
                else preview.removeAttribute('src');
            });
        };

        file.addEventListener('change', () => {
            const selected = file.files[0];
            if (!selected) {
                show(original);
                return;
            }

            show('');
            previewUrl = URL.createObjectURL(selected);
            previews.forEach((preview) => {
                preview.src = previewUrl;
                preview.hidden = false;
            });
        });

    });

    const workshop = document.querySelector('[data-workshop-editor]');
    if (workshop?.dataset.restoreWorkshop === 'true' && typeof window.switchTab === 'function') window.switchTab('sec-workshop');
    workshop?.closest('form')?.addEventListener('invalid', (event) => {
        for (let parent = event.target.parentElement; parent; parent = parent.parentElement) {
            if (parent.tagName === 'DETAILS') parent.open = true;
        }
    }, true);
    const editor = document.querySelector('[data-batik-editor]');
    if (!editor) return;

    const tabs = [...editor.querySelectorAll('[data-batik-tab]')];
    const panels = [...editor.querySelectorAll('[data-batik-panel]')];
    const stages = [...editor.querySelectorAll('[data-batik-stage]')];
    const picker = editor.querySelector('[data-batik-stage-select]');
    const stageValue = editor.querySelector('[data-batik-stage-value]');

    const selectTab = (name, focus = false) => {
        if (!panels.some((panel) => panel.dataset.batikPanel === name)) name = 'introduction';
        tabs.forEach((tab) => {
            const active = tab.dataset.batikTab === name;
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
            if (active && focus) tab.focus();
        });
        panels.forEach((panel) => { panel.hidden = panel.dataset.batikPanel !== name; });
    };

    const selectStage = (id) => {
        if (!stages.some((stage) => stage.dataset.batikStage === id)) id = stages[0].dataset.batikStage;
        stages.forEach((stage) => { stage.hidden = stage.dataset.batikStage !== id; });
        picker.value = id;
        stageValue.value = id;
    };

    const revealField = (field) => {
        const panel = field.closest('[data-batik-panel]');
        const stage = field.closest('[data-batik-stage]');
        if (panel) selectTab(panel.dataset.batikPanel);
        if (stage) selectStage(stage.dataset.batikStage);
        for (let parent = field.parentElement; parent && parent !== editor; parent = parent.parentElement) {
            if (parent.tagName === 'DETAILS') parent.open = true;
        }
        if (typeof window.switchTab === 'function' && !editor.classList.contains('active')) window.switchTab('sec-batik-information');
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => selectTab(tab.dataset.batikTab));
        tab.addEventListener('keydown', (event) => {
            let next;
            if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
            if (event.key === 'ArrowLeft') next = (index + tabs.length - 1) % tabs.length;
            if (event.key === 'Home') next = 0;
            if (event.key === 'End') next = tabs.length - 1;
            if (next === undefined) return;
            event.preventDefault();
            selectTab(tabs[next].dataset.batikTab, true);
        });
    });

    picker.addEventListener('change', () => selectStage(picker.value));
    editor.querySelector('[data-batik-shared-designs]').addEventListener('click', () => {
        if (typeof window.switchTab === 'function') window.switchTab('sec-batik-manes');
    });

    editor.querySelectorAll('[data-batik-form]').forEach((form) => {
        // Reveal the first invalid field before asking the browser to focus it.
        // Required fields can belong to another stage or a closed motif row.
        form.noValidate = true;
        form.addEventListener('submit', (event) => {
            const invalid = [...form.elements].find((field) => field.willValidate && !field.validity.valid);
            if (!invalid) return;
            event.preventDefault();
            revealField(invalid);
            invalid.reportValidity();
        });
    });

    selectTab(editor.dataset.initialTab);
    selectStage(editor.dataset.initialStage);
    editor.querySelector('[data-batik-tabs]').hidden = false;
    editor.querySelector('[data-batik-stage-picker]').hidden = false;
    if (editor.dataset.restoreEditor === 'true' && typeof window.switchTab === 'function') window.switchTab('sec-batik-information');

    const errorFields = JSON.parse(editor.dataset.errorFields || '[]');
    const firstError = [...editor.querySelectorAll('input, textarea')].find((field) => errorFields.includes(field.name));
    if (firstError) revealField(firstError);
})();
