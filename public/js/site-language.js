(() => {
    'use strict';
    const config = JSON.parse(document.getElementById('siteLanguageData')?.textContent || '{}');
    window.siteTranslate = (source, parameters = {}) => {
        let result = config.messages?.[source] ?? source;
        return result.replace(/:([A-Za-z0-9_]+)/g, (match, key) => Object.hasOwn(parameters, key) ? String(parameters[key]) : match);
    };
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-language-link]').forEach((link) => {
            if (location.hash) link.hash = location.hash;
        });
        if (!config.terms?.length) return;
        const pattern = new RegExp(`(?<![a-zA-Z])(${[...config.terms].sort((a, b) => b.length - a.length).map((term) => term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')).join('|')})(?![a-zA-Z])`, 'gi');
        const protect = (root) => {
            if (!root) return;
            const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
            const nodes = [];
            while (walker.nextNode()) nodes.push(walker.currentNode);
            for (const node of nodes) {
                if (node.parentElement?.closest('script, style, textarea, select, [translate="no"], .notranslate, [contenteditable]')) continue;
                pattern.lastIndex = 0;
                if (!pattern.test(node.data)) continue;
                pattern.lastIndex = 0;
                const fragment = document.createDocumentFragment();
                let position = 0;
                for (const match of node.data.matchAll(pattern)) {
                    fragment.append(document.createTextNode(node.data.slice(position, match.index)));
                    const span = document.createElement('span');
                    span.translate = false;
                    span.className = 'notranslate';
                    span.textContent = match[0];
                    fragment.append(span);
                    position = match.index + match[0].length;
                }
                fragment.append(document.createTextNode(node.data.slice(position)));
                // In a flex or grid parent every child becomes its own item and the
                // spaces next to the new span collapse ("PelajariBatik Manes").
                // Keep the text together in one inline wrapper there.
                const display = node.parentElement && typeof getComputedStyle === 'function' ? getComputedStyle(node.parentElement).display : '';
                if (/flex|grid/.test(display)) {
                    const wrapper = document.createElement('span');
                    wrapper.append(fragment);
                    node.replaceWith(wrapper);
                } else {
                    node.replaceWith(fragment);
                }
            }
        };
        protect(document.body);
        const observer = new MutationObserver((mutations) => {
            observer.disconnect();
            for (const mutation of mutations) {
                if (mutation.type === 'characterData') protect(mutation.target.parentNode);
                else mutation.addedNodes.forEach((node) => { if (node.nodeType === 1 || node.nodeType === 3) protect(node.nodeType === 3 ? node.parentNode : node); });
            }
            observer.observe(document.body, { childList: true, subtree: true, characterData: true });
        });
        observer.observe(document.body, { childList: true, subtree: true, characterData: true });
    });
})();
