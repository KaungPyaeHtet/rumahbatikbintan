import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/admin-site-translations.js', import.meta.url), 'utf8');

function setup({ open = true, editorPresent = true } = {}) {
    const selections = [];
    const navigation = [];
    const locale = new EventTarget();
    locale.value = 'en';
    const group = new EventTarget();
    group.value = 'Beranda';
    const selectors = {
        querySelectorAll: () => [locale, group],
        requestSubmit: () => selections.push({ locale: locale.value, group: group.value }),
    };
    const editor = { dataset: { open: String(open) }, querySelector: (selector) => selector === '[data-translation-selectors]' ? selectors : null };
    vm.runInNewContext(source, {
        document: { querySelector: () => editorPresent ? editor : null },
        window: { switchTab: (tab) => navigation.push(tab) },
    });
    return { locale, group, selections, navigation };
}

test('choosing Chinese loads it immediately and retains the selected content group', () => {
    const { locale, group, selections, navigation } = setup();
    group.value = 'Tahap workshop';
    locale.value = 'zh';
    locale.dispatchEvent(new Event('change'));
    assert.deepEqual(selections, [{ locale: 'zh', group: 'Tahap workshop' }]);
    assert.deepEqual(navigation, ['sec-translations']);
});

test('choosing another content group loads it in the current language', () => {
    const { locale, group, selections, navigation } = setup({ open: false });
    locale.value = 'zh';
    group.value = 'Tanya jawab';
    group.dispatchEvent(new Event('change'));
    assert.deepEqual(selections, [{ locale: 'zh', group: 'Tanya jawab' }]);
    assert.deepEqual(navigation, []);
});

test('pages without the translation editor are left alone', () => {
    const { selections, navigation } = setup({ editorPresent: false });
    assert.deepEqual(selections, []);
    assert.deepEqual(navigation, []);
});

const dashboard = readFileSync(new URL('../../resources/views/admin/dashboard.blade.php', import.meta.url), 'utf8');
const switchTabSource = dashboard.match(/        function switchTab\(tabId\) \{[\s\S]*?\n        \}/)?.[0];

function setupTabs(href) {
    assert.ok(switchTabSource, 'the dashboard tab switcher must be available');
    const replacements = [];
    const historyState = { retained: 'history state' };
    const panels = new Map(['sec-translations', 'sec-hero', 'sec-workshop'].map((id) => {
        const classes = new Set(id === 'sec-translations' ? ['active'] : []);
        return [id, { classList: { add: (name) => classes.add(name), remove: (name) => classes.delete(name), contains: (name) => classes.has(name) } }];
    }));
    const draft = { value: 'Unsaved translation draft' };
    const location = { href };
    const window = {
        location, scrollTo() {},
        history: {
            state: historyState,
            replaceState(state, _title, url) { replacements.push({ state, url }); location.href = url; },
        },
    };
    const context = {
        window, URL, titles: {},
        document: {
            querySelectorAll: (selector) => selector === '.dashboard-tab-content' ? [...panels.values()] : [],
            getElementById: (id) => id === 'translation-hero_title' ? draft : panels.get(id.replace(/^tab-/, '')),
        },
    };
    vm.runInNewContext(switchTabSource, context);
    return { navigate: context.switchTab, location, replacements, historyState, panels, draft };
}

test('leaving translations cleans only its parameters without reloading or losing a draft', () => {
    const ui = setupTabs('https://example.test/portal/admin?translations=1&translation_locale=zh&translation_group=Belajar%20Batik&filter=recent&tag=a&tag=b#details');
    ui.navigate('sec-hero');
    const url = new URL(ui.location.href);
    assert.equal(url.pathname, '/portal/admin');
    for (const key of ['translations', 'translation_locale', 'translation_group']) assert.equal(url.searchParams.has(key), false);
    assert.equal(url.searchParams.get('filter'), 'recent');
    assert.deepEqual(url.searchParams.getAll('tag'), ['a', 'b']);
    assert.equal(url.hash, '#details');
    assert.equal(ui.replacements.length, 1);
    assert.equal(ui.replacements[0].state, ui.historyState);
    assert.equal(ui.draft.value, 'Unsaved translation draft');
    assert.equal(ui.panels.get('sec-hero').classList.contains('active'), true);
    assert.equal(ui.panels.get('sec-translations').classList.contains('active'), false);
    ui.navigate('sec-translations');
    assert.equal(ui.draft.value, 'Unsaved translation draft');
    assert.equal(ui.replacements.length, 1);
});

test('opening the translation editor preserves its selected language and content group in the URL', () => {
    const href = 'https://example.test/admin?translations=1&translation_locale=zh&translation_group=Beranda';
    const ui = setupTabs(href);
    ui.navigate('sec-translations');
    assert.equal(ui.location.href, href);
    assert.equal(ui.replacements.length, 0);
});

test('tabs do not rewrite an already clean admin URL', () => {
    const href = 'https://example.test/admin?filter=recent';
    const ui = setupTabs(href);
    ui.navigate('sec-workshop');
    ui.navigate('sec-hero');
    assert.equal(ui.location.href, href);
    assert.equal(ui.replacements.length, 0);
});
