(() => {
    const editor = document.querySelector('[data-translation-editor]');
    if (!editor) return;

    const selectors = editor.querySelector('[data-translation-selectors]');
    selectors?.querySelectorAll('select').forEach((select) => {
        select.addEventListener('change', () => selectors.requestSubmit());
    });

    if (editor.dataset.open === 'true' && typeof window.switchTab === 'function') window.switchTab('sec-translations');
})();
