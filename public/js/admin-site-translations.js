(() => {
    const editor = document.querySelector('[data-translation-editor]');
    if (!editor) return;

    const selectors = editor.querySelector('[data-translation-selectors]');
    const form = editor.querySelector('[data-translation-form]');
    const fields = form && typeof form.querySelectorAll === 'function' ? [...form.querySelectorAll('.translation-field')] : [];
    let dirty = false;
    let submitting = false;

    // Changing language or section reloads the page, so typed text would be lost.
    const leaveMessage = 'Ada terjemahan yang belum disimpan. Pindah tanpa menyimpan?';
    selectors?.querySelectorAll('select').forEach((select) => {
        let previous = select.value;
        select.addEventListener('change', () => {
            if (dirty && typeof confirm === 'function' && !confirm(leaveMessage)) {
                select.value = previous;
                return;
            }
            previous = select.value;
            submitting = true;
            selectors.requestSubmit();
        });
    });

    if (fields.length) {
        const dirtyNote = form.querySelector('[data-translation-dirty]');
        form.addEventListener('input', () => {
            dirty = true;
            if (dirtyNote) dirtyNote.hidden = false;
        });
        form.addEventListener('submit', () => { submitting = true; });
        window.addEventListener?.('beforeunload', (event) => {
            if (!dirty || submitting) return;
            event.preventDefault();
            event.returnValue = '';
        });

        // "Only show texts that need work": hide finished texts, keep them in the form.
        const filter = editor.querySelector('[data-translation-filter]');
        const empty = form.querySelector('[data-translation-empty]');
        const applyFilter = () => {
            const onlyWork = Boolean(filter?.checked);
            let shown = 0;
            fields.forEach((field) => {
                const hide = onlyWork && field.dataset.status === 'current';
                field.hidden = hide;
                if (!hide) shown++;
            });
            if (empty) empty.hidden = shown > 0;
        };
        filter?.addEventListener('change', applyFilter);
        applyFilter();
    }

    if (editor.dataset.open === 'true' && typeof window.switchTab === 'function') window.switchTab('sec-translations');
})();
