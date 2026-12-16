import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/batik-guide.js', import.meta.url), 'utf8');
function setup({ saved, search = '', hash = '', storageBlocked = false } = {}) {
    class Element {
        constructor() {
            this.hidden = false; this.events = {}; this.attributes = {}; this.classes = new Set();
            this.classList = { toggle: (name, on) => on ? this.classes.add(name) : this.classes.delete(name) };
        }
        addEventListener(type, callback) { this.events[type] = callback; }
        fire(type, extra = {}) { this.events[type]?.({ target: this, preventDefault() {}, ...extra }); }
        setAttribute(name, value) { this.attributes[name] = value; }
        removeAttribute(name) { delete this.attributes[name]; }
        querySelector() { return this.child ||= new Element(); }
        focus() { this.focused = true; }
        scrollIntoView() {}
    }
    const ids = ['guideControls', 'guideFooter', 'batikProcessList', 'guideLayout', 'guideJump', 'guidePosition', 'guidePrevious', 'guideNext', 'guideComplete', 'guideProgress', 'guideProgressLabel', 'guideStorageStatus', 'guideFinish', 'guideOverview', 'guideShortcutLabel', 'batik-process-title'];
    const elements = new Map(ids.map((id) => [id, new Element()]));
    elements.get('guideShortcutLabel').dataset = { overviewLabel: 'Start batik guide', guidedLabel: 'Skip to guide' };
    const steps = Array.from({ length: 7 }, (_, index) => Object.assign(new Element(), { dataset: { processStep: String(index + 1) } }));
    const buttons = Array.from({ length: 7 }, (_, index) => Object.assign(new Element(), { dataset: { guideStep: String(index + 1) } }));
    const starts = [new Element(), new Element()].map((link) => Object.assign(link, { dataset: { startGuide: '' } }));
    starts[0].dataset.guideReturn = 'true';
    const stageStarts = steps.map((step) => Object.assign(new Element(), { dataset: { startGuide: step.dataset.processStep } }));
    const guideOnly = steps.map(() => new Element());
    const returnLink = Object.assign(new Element(), { dataset: { startGuide: '4', guideReturn: 'true' } });
    const location = { href: `https://example.test/learn-batik${search}${hash}` };
    const events = {};
    const values = new Map(saved === undefined ? [] : [['rbb-batik-guide-v1', saved]]);
    vm.runInNewContext(source, {
        document: {
            getElementById: (id) => elements.get(id),
            querySelectorAll: (selector) => ({ '[data-process-step]': steps, '[data-guide-step]': buttons, '[data-start-guide]': [...starts, ...stageStarts, returnLink], '[data-guide-only]': guideOnly })[selector] || [],
        },
        window: { location, history: { replaceState(_state, _title, url) { location.href = url.href; } }, addEventListener(type, callback) { events[type] = callback; } },
        localStorage: { getItem(key) { if (storageBlocked) throw Error(); return values.get(key) ?? null; }, setItem(key, value) { if (storageBlocked) throw Error(); values.set(key, value); } },
        URL,
    });
    return { elements, steps, buttons, starts, stageStarts, guideOnly, returnLink, values, location, events };
}

test('overview remains readable; guided mode navigates freely and marks completion independently', () => {
    const { elements: el, steps, starts, buttons, values, location } = setup();
    assert.ok(steps.every((step) => !step.hidden));
    assert.equal(el.get('guideControls').hidden, true);
    starts[0].fire('click');
    assert.equal(new URL(location.href).searchParams.get('guide'), '1');
    assert.equal(new URL(location.href).hash, '#step-1');
    assert.equal(el.get('guideControls').hidden, false);
    assert.equal(el.get('guideLayout').classes.has('is-guided-layout'), true);
    assert.equal(steps.filter((step) => !step.hidden).length, 1);
    assert.equal(el.get('guidePrevious').disabled, true);
    el.get('guideNext').fire('click');
    assert.equal(steps[1].hidden, false);
    assert.equal(el.get('guideJump').value, '2');
    assert.equal(el.get('guideProgress').value, 0, 'reading another step does not claim completion');
    assert.equal(steps[1].querySelector('h3').focused, true);
    el.get('guideComplete').checked = true; el.get('guideComplete').fire('change');
    assert.equal(el.get('guideProgress').value, 1);
    assert.equal(buttons[1].querySelector('.guided-done-label').hidden, false);
    assert.deepEqual(JSON.parse(values.get('rbb-batik-guide-v1')).completed, [2]);
    buttons[6].fire('click');
    assert.equal(steps[6].hidden, false);
    assert.equal(buttons[6].attributes['aria-current'], 'step');
    assert.equal(el.get('guideNext').disabled, true);
    assert.equal(el.get('guideComplete').checked, false);
    el.get('guideJump').value = '3'; el.get('guideJump').fire('change');
    assert.equal(steps[2].hidden, false, 'the mobile stage picker navigates to the selected step');
    assert.equal(buttons[2].attributes['aria-current'], 'step');
    el.get('guideOverview').fire('click');
    assert.ok(steps.every((step) => !step.hidden));
    starts[1].fire('click');
    assert.equal(steps[2].hidden, false, 'reopening resumes the current step');
});

test('saved progress is validated, resumed, and overridden by a specific linked stage', () => {
    const saved = JSON.stringify({ version: 1, current: 4, completed: [1, 1, 3, 999, '2', null] });
    const resumed = setup({ saved, search: '?guide=1' });
    assert.equal(resumed.steps[3].hidden, false);
    assert.equal(resumed.elements.get('guideProgress').value, 2);
    const linked = setup({ saved, search: '?guide=1', hash: '#step-6' });
    assert.equal(linked.steps[5].hidden, false);
    assert.equal(linked.elements.get('guideProgress').value, 2);
    const invalid = setup({ saved: '{bad JSON', search: '?guide=1', hash: '#step-900' });
    assert.equal(invalid.steps[0].hidden, false);
});

test('the native stage selector navigates every stage and stays synchronized with previous and next', () => {
    const { elements: el, steps, location, values } = setup({ search: '?guide=1' });
    const select = el.get('guideJump');
    for (let id = 1; id <= steps.length; id++) {
        select.value = String(id);
        select.fire('change');
        assert.equal(select.hidden, false);
        assert.equal(steps.filter((step) => !step.hidden).length, 1);
        assert.equal(steps[id - 1].hidden, false);
        assert.equal(new URL(location.href).hash, `#step-${id}`);
        assert.equal(JSON.parse(values.get('rbb-batik-guide-v1')).current, id);
    }
    el.get('guidePrevious').fire('click');
    assert.equal(select.value, '6');
    el.get('guideNext').fire('click');
    assert.equal(select.value, '7');
    assert.equal(el.get('guideProgress').value, 0, 'changing stages does not mark them complete');
});

test('the top shortcut remains available in guided mode and returns to the current stage without resetting progress', () => {
    const saved = JSON.stringify({ version: 1, current: 4, completed: [1, 2] });
    const { elements: el, starts, steps, location } = setup({ saved, search: '?guide=1' });
    assert.equal(starts[0].hidden, false);
    assert.equal(starts[1].hidden, true);
    assert.equal(el.get('guideShortcutLabel').textContent, 'Skip to guide');
    starts[0].fire('click');
    assert.equal(new URL(location.href).hash, '#step-4');
    assert.equal(steps[3].querySelector('h3').focused, true);
    assert.equal(el.get('guideProgress').value, 2);
    el.get('guideOverview').fire('click');
    assert.equal(starts[0].hidden, false);
    assert.equal(el.get('guideShortcutLabel').textContent, 'Start batik guide');
    starts[0].fire('click');
    assert.equal(el.get('guideShortcutLabel').textContent, 'Skip to guide');
    assert.equal(steps[3].hidden, false);
    assert.equal(el.get('guideProgress').value, 2);
});

test('the guide works with blocked storage and reports the persistence limitation', () => {
    const { elements: el, starts, steps } = setup({ storageBlocked: true });
    starts[0].fire('click'); el.get('guideNext').fire('click');
    assert.equal(steps[1].hidden, false);
    assert.match(el.get('guideStorageStatus').textContent, /selama halaman ini terbuka/);
});

test('old guide parameters and section bookmarks normalize to English without losing the selected stage', () => {
    const linked = setup({ search: '?panduan=1&source=bookmark', hash: '#tahap-6' });
    assert.equal(linked.steps[5].hidden, false);
    const url = new URL(linked.location.href);
    assert.equal(url.searchParams.get('guide'), '1');
    assert.equal(url.searchParams.has('panduan'), false);
    assert.equal(url.searchParams.get('source'), 'bookmark');
    assert.equal(url.hash, '#step-6');

    for (const [oldHash, newHash] of [['#proses-membatik', '#batik-process'], ['#motif-bintan', '#bintan-motifs'], ['#isi-batik', '#batik-content']]) {
        const overview = setup({ hash: oldHash });
        assert.equal(new URL(overview.location.href).hash, newHash);
        assert.ok(overview.steps.every((step) => !step.hidden));
    }
});

test('all stages can be marked and unmarked; browser navigation restores overview', () => {
    const { elements: el, buttons, steps, location, events } = setup({ search: '?guide=1' });
    for (const button of buttons) {
        button.fire('click'); el.get('guideComplete').checked = true; el.get('guideComplete').fire('change');
    }
    assert.equal(el.get('guideProgress').value, 7);
    assert.equal(el.get('guideFinish').hidden, false);
    el.get('guideComplete').checked = false; el.get('guideComplete').fire('change');
    assert.equal(el.get('guideProgress').value, 6);
    assert.equal(el.get('guideFinish').hidden, true);
    location.href = 'https://example.test/learn-batik'; events.popstate();
    assert.ok(steps.every((step) => !step.hidden));
});

test('overview shows shared summaries while guide-only content follows the mode through navigation', () => {
    const { elements, steps, stageStarts, guideOnly, location, events } = setup();
    assert.ok(steps.every((step) => !step.hidden));
    assert.ok(guideOnly.every((detail) => detail.hidden));
    stageStarts[2].fire('click');
    assert.equal(new URL(location.href).hash, '#step-3');
    assert.equal(steps[2].hidden, false);
    assert.ok(guideOnly.every((detail) => !detail.hidden));
    assert.ok(stageStarts.every((link) => link.hidden));
    elements.get('guideOverview').fire('click');
    assert.ok(steps.every((step) => !step.hidden));
    assert.ok(guideOnly.every((detail) => detail.hidden));
    assert.ok(stageStarts.every((link) => !link.hidden));
    location.href = 'https://example.test/learn-batik?guide=1#step-6';
    events.popstate();
    assert.equal(steps[5].hidden, false);
    assert.ok(guideOnly.every((detail) => !detail.hidden));
    location.href = 'https://example.test/learn-batik';
    events.popstate();
    assert.ok(guideOnly.every((detail) => detail.hidden));
});

test('stage links override saved progress and modified clicks retain normal browser navigation', () => {
    const saved = JSON.stringify({ version: 1, current: 7, completed: [1, 2] });
    const { stageStarts, steps, location, elements } = setup({ saved });
    stageStarts[3].fire('click', { ctrlKey: true });
    assert.equal(location.href, 'https://example.test/learn-batik');
    assert.equal(elements.get('guideControls').hidden, true);
    stageStarts[3].fire('click');
    assert.equal(new URL(location.href).hash, '#step-4');
    assert.equal(steps[3].hidden, false);
    assert.equal(elements.get('guideProgress').value, 2);
});

test('the natural dye lesson always offers a direct return to the colouring stage', () => {
    const { returnLink, steps, location } = setup({ search: '?guide=1', hash: '#step-2' });
    assert.equal(returnLink.hidden, false);
    returnLink.fire('click');
    assert.equal(steps[3].hidden, false);
    assert.equal(new URL(location.href).hash, '#step-4');
});
