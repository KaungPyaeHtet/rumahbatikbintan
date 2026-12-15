import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/admin-batik-information.js', import.meta.url), 'utf8');

class Element {
    constructor(tagName = 'div', dataset = {}) {
        this.tagName = tagName.toUpperCase();
        this.dataset = dataset;
        this.children = [];
        this.events = {};
        this.attributes = {};
        this.hidden = false;
        this.value = '';
        this.willValidate = false;
        this.validity = { valid: true };
        this.classList = { contains: () => false };
    }
    append(...children) { children.forEach((child) => { child.parentElement = this; this.children.push(child); }); return this; }
    matches(selector) {
        if (selector.startsWith('[data-')) {
            const key = selector.slice(6, -1).replace(/-([a-z])/g, (_, letter) => letter.toUpperCase());
            return key in this.dataset;
        }
        return this.tagName === selector.toUpperCase();
    }
    querySelectorAll(selector) {
        const selectors = selector.split(',').map((part) => part.trim());
        const descendants = this.children.flatMap((child) => [child, ...child.querySelectorAll('*')]);
        return selector === '*' ? descendants : descendants.filter((child) => selectors.some((part) => child.matches(part)));
    }
    querySelector(selector) { return this.querySelectorAll(selector)[0] || null; }
    closest(selector) { for (let node = this; node; node = node.parentElement) if (node.matches(selector)) return node; return null; }
    setAttribute(name, value) { this.attributes[name] = value; }
    removeAttribute(name) { delete this.attributes[name]; if (name === 'src') delete this.src; }
    focus() { this.focused = true; }
    reportValidity() { this.reported = true; this.focus(); }
    addEventListener(type, handler) { (this.events[type] ||= []).push(handler); }
    fire(type, extra = {}) {
        const event = { target: this, prevented: false, preventDefault() { this.prevented = true; }, ...extra };
        (this.events[type] || []).forEach((handler) => handler(event));
        return event;
    }
    get elements() { return this.querySelectorAll('input, textarea'); }
}

function setup({ initialTab = 'introduction', initialStage = '1', restoreEditor = 'false', errors = [], restoreWorkshop = false } = {}) {
    const document = new Element();
    const editor = new Element('div', { batikEditor: '', initialTab, initialStage, restoreEditor, errorFields: JSON.stringify(errors) });
    const tablist = new Element('div', { batikTabs: '' });
    const tabs = {}, panels = {}, forms = {};
    for (const name of ['introduction', 'motifs', 'dyes', 'workshop']) {
        tabs[name] = new Element('button', { batikTab: name });
        panels[name] = new Element('section', { batikPanel: name });
        forms[name] = new Element('form', { batikForm: '' });
        panels[name].append(forms[name]);
        tablist.append(tabs[name]);
    }
    const shared = new Element('button', { batikSharedDesigns: '' });
    editor.append(tablist, shared, ...Object.values(panels));
    document.append(editor);
    const workshopForm = new Element('form');
    const workshopEditor = new Element('div', { workshopEditor: '', restoreWorkshop: 'true' });
    const workshopDetails = new Element('details');
    const workshopInput = new Element('input');
    if (restoreWorkshop) {
        workshopDetails.append(workshopInput); workshopEditor.append(workshopDetails); workshopForm.append(workshopEditor); document.append(workshopForm);
    }
    const pickerWrap = new Element('div', { batikStagePicker: '' });
    const picker = new Element('select', { batikStageSelect: '' });
    const stageValue = new Element('input', { batikStageValue: '' });
    pickerWrap.append(picker);
    const stages = {}, titles = {}, support = {}, tips = {};
    forms.workshop.append(pickerWrap, stageValue);
    for (const id of ['1', '2']) {
        stages[id] = new Element('section', { batikStage: id });
        titles[id] = new Element('input');
        titles[id].name = `process_${id}_title`;
        titles[id].value = `Stage ${id}`;
        titles[id].willValidate = true;
        support[id] = new Element('details');
        tips[id] = new Element('textarea');
        tips[id].name = `process_${id}_tips`;
        support[id].append(tips[id]);
        stages[id].append(titles[id], support[id]);
        forms.workshop.append(stages[id]);
    }
    const motif = new Element('details', { batikPhoto: '' });
    const previews = [new Element('img', { batikPhotoPreview: '' }), new Element('img', { batikPhotoPreview: '' })];
    const file = new Element('input', { batikPhotoFile: '' });
    const path = new Element('input', { batikPhotoPath: '' });
    path.value = '/assets/original.jpg';
    previews.forEach((preview) => { preview.src = path.value; });
    file.files = [];
    const motifTitle = new Element('input');
    motifTitle.name = 'stamp_manes_title';
    motifTitle.willValidate = true;
    motif.append(...previews, file, path, motifTitle);
    forms.motifs.append(motif);
    const navigation = [], revoked = [];
    vm.runInNewContext(source, {
        document, window: { switchTab: (name) => navigation.push(name) },
        URL: { createObjectURL: () => 'blob:new-photo', revokeObjectURL: (url) => revoked.push(url) },
    });
    return { editor, tabs, panels, forms, stages, titles, picker, stageValue, support, tips, shared, navigation, file, previews, revoked, motif, motifTitle, workshopForm, workshopDetails, workshopInput };
}

test('tabs and stage selection preserve drafts and keyboard navigation wraps', () => {
    const ui = setup();
    assert.equal(ui.panels.introduction.hidden, false);
    assert.equal(ui.panels.workshop.hidden, true);
    ui.tabs.workshop.fire('click');
    ui.titles['1'].value = 'Unsaved title';
    ui.picker.value = '2';
    ui.picker.fire('change');
    assert.equal(ui.stages['1'].hidden, true);
    assert.equal(ui.stages['2'].hidden, false);
    assert.equal(ui.stageValue.value, '2');
    ui.tabs.motifs.fire('click');
    ui.tabs.workshop.fire('click');
    assert.equal(ui.titles['1'].value, 'Unsaved title');
    assert.equal(ui.picker.value, '2');
    assert.equal(ui.tabs.workshop.fire('keydown', { key: 'ArrowRight' }).prevented, true);
    assert.equal(ui.tabs.introduction.attributes['aria-selected'], 'true');
    assert.equal(ui.tabs.introduction.focused, true);
    assert.equal(ui.tabs.workshop.tabIndex, -1);
});

test('saving a workshop reveals and focuses the first invalid field in a hidden stage', () => {
    const ui = setup({ initialTab: 'workshop', initialStage: '2' });
    ui.titles['1'].validity.valid = false;
    ui.titles['2'].validity.valid = false;
    const event = ui.forms.workshop.fire('submit');
    assert.equal(event.prevented, true);
    assert.equal(ui.stages['1'].hidden, false);
    assert.equal(ui.stages['2'].hidden, true);
    assert.equal(ui.titles['1'].reported, true);
    assert.equal(ui.titles['2'].reported, undefined);
    assert.equal(ui.picker.value, '1');
});

test('validation opens a closed motif while a valid save proceeds normally', () => {
    const ui = setup({ initialTab: 'motifs' });
    ui.motifTitle.validity.valid = false;
    assert.equal(ui.forms.motifs.fire('submit').prevented, true);
    assert.equal(ui.motif.open, true);
    assert.equal(ui.motifTitle.focused, true);
    ui.motifTitle.validity.valid = true;
    assert.equal(ui.forms.motifs.fire('submit').prevented, false);
});

test('server errors restore the workshop stage and open its optional support fields', () => {
    const ui = setup({ restoreEditor: 'true', errors: ['process_2_tips'] });
    assert.equal(ui.panels.workshop.hidden, false);
    assert.equal(ui.stages['2'].hidden, false);
    assert.equal(ui.support['2'].open, true);
    assert.ok(ui.navigation.includes('sec-batik-information'));
});

test('successful saves restore the selected tab and stage, with a shortcut to the shared designs', () => {
    const ui = setup({ initialTab: 'workshop', initialStage: '2', restoreEditor: 'true' });
    assert.equal(ui.panels.workshop.hidden, false);
    assert.equal(ui.stages['2'].hidden, false);
    assert.equal(ui.navigation[0], 'sec-batik-information');
    ui.shared.fire('click');
    assert.equal(ui.navigation.at(-1), 'sec-batik-manes');
});

test('photo uploads update the row thumbnail and full preview together and can be cleared', () => {
    const ui = setup();
    ui.file.files = [{}];
    ui.file.fire('change');
    assert.ok(ui.previews.every((preview) => preview.src === 'blob:new-photo' && !preview.hidden));
    ui.file.files = [];
    ui.file.fire('change');
    assert.ok(ui.previews.every((preview) => preview.src === '/assets/original.jpg' && !preview.hidden));
    assert.deepEqual(ui.revoked, ['blob:new-photo']);
});

test('workshop editor restores its outer tab and opens a package containing an invalid field', () => {
    const ui = setup({ restoreWorkshop: true });
    assert.equal(ui.navigation[0], 'sec-workshop');
    ui.workshopForm.fire('invalid', { target: ui.workshopInput });
    assert.equal(ui.workshopDetails.open, true);
});
