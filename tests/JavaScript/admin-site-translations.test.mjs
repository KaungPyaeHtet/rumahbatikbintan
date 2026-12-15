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
    const editor = { dataset: { open: String(open) }, querySelector: () => selectors };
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
