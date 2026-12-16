import test from 'node:test';
import assert from 'node:assert/strict';
import { enhanceDesignerSelects } from '../../public/js/designer-selects.js';

function setup(settings = {}) {
    const events = {}, viewportEvents = {};
    let doc;
    class Element {
        constructor(tag = 'div') {
            this.tag = tag; this.children = []; this.events = {}; this.attributes = {}; this.style = {};
            this.hidden = false; this.disabled = false; this.value = ''; this.textContent = ''; this.id = '';
            this.scrollTop = 0; this.clientHeight = 240; this.offsetHeight = 40; this.offsetTop = 0;
            this.rect = { left: 24, top: 120, bottom: 164, width: 272 };
            const classes = new Set();
            this.classList = { toggle(name, active) { active ? classes.add(name) : classes.delete(name); }, contains: (name) => classes.has(name) };
        }
        setAttribute(name, value) { this.attributes[name] = value; }
        getAttribute(name) { return this.attributes[name] || null; }
        removeAttribute(name) { delete this.attributes[name]; }
        addEventListener(type, callback) { (this.events[type] ||= []).push(callback); }
        fire(type, fields = {}) {
            const event = { type, target: this, defaultPrevented: false, preventDefault() { this.defaultPrevented = true; }, ...fields };
            for (const listener of this.events[type] || []) listener(event);
            return event;
        }
        dispatchEvent(event) { this.fire(event.type, event); }
        append(...children) { for (const child of children) { child.parentElement = this; child.offsetTop = this.children.length * 40; this.children.push(child); } }
        replaceChildren(...children) { this.children = []; this.append(...children); }
        after(child) { child.parentElement = this.parentElement; const siblings = this.parentElement.children; siblings.splice(siblings.indexOf(this) + 1, 0, child); }
        contains(target) { return this === target || this.children.some((child) => child.contains(target)); }
        closest() { for (let node = this; node; node = node.parentElement) if (node.hidden) return node; return null; }
        focus() { doc.activeElement = this; for (const listener of events.focusin || []) listener({ target: this }); }
        getBoundingClientRect() { return this.rect; }
        scrollIntoView() { this.rect = { ...this.rect, top: 180, bottom: 224 }; }
        get options() { return this.children; }
    }
    doc = {
        body: new Element('body'), activeElement: null,
        createElement: (tag) => new Element(tag),
        addEventListener(type, callback) { (events[type] ||= []).push(callback); },
    };
    const win = {
        innerWidth: 320, innerHeight: 640,
        Event: class { constructor(type, fields) { this.type = type; Object.assign(this, fields); } },
        addEventListener(type, callback) { viewportEvents[type] = callback; },
    };
    function field(id, choices) {
        const wrapper = new Element(), label = new Element('label'), select = new Element('select');
        label.textContent = id; select.id = id; select.labels = [label];
        select.append(...choices.map(([value, text]) => { const option = new Element('option'); option.value = value; option.textContent = text; return option; }));
        select.value = choices[0][0]; wrapper.append(label, select); doc.body.append(wrapper);
        return { wrapper, label, select, get trigger() { return wrapper.children[2]; } };
    }
    const brush = field('brushSize', [['0.3', 'Kecil'], ['0.6', 'Sedang'], ['1.2', 'Besar']]);
    const stamp = field('stampSelect', [['', 'Pilih cap']]); stamp.select.disabled = true;
    const controller = enhanceDesignerSelects([brush.select, stamp.select], { doc, win, ...settings });
    const menu = doc.body.children.at(-1);
    return { doc, win, brush, stamp, menu, controller, Element, documentEvent(type, target) { for (const listener of events[type] || []) listener({ target }); }, resize() { viewportEvents.resize(); } };
}

test('option menus align below their own field at mobile widths and remain inside the viewport', () => {
    const ui = setup();
    ui.brush.trigger.fire('click');
    assert.equal(ui.menu.hidden, false);
    assert.equal(ui.menu.style.top, '168px');
    assert.equal(ui.menu.style.left, '24px');
    assert.equal(ui.menu.style.width, '272px');
    assert.equal(ui.brush.trigger.getAttribute('aria-expanded'), 'true');
    assert.equal(ui.doc.activeElement, ui.menu);
    ui.brush.trigger.rect = { left: 20, top: 460, bottom: 504, width: 272 };
    ui.win.innerHeight = 600;
    ui.resize();
    assert.equal(ui.menu.style.top, '508px');
    assert.equal(ui.menu.style.maxHeight, '84px');
    ui.documentEvent('pointerdown', ui.doc.body);
    assert.equal(ui.menu.hidden, true);
});

test('the guide picker uses its own styles and stays anchored while scrolling and synchronizing stages', () => {
    const ui = setup({ idPrefix: 'guideStage', classPrefix: 'guide-stage' });
    assert.equal(ui.menu.id, 'guideStageOptions');
    assert.equal(ui.menu.className, 'guide-stage-menu');
    assert.equal(ui.brush.trigger.className, 'guide-stage guide-stage-trigger');
    assert.equal(ui.brush.trigger.getAttribute('aria-controls'), ui.menu.id);
    ui.brush.trigger.fire('click');
    assert.equal(ui.menu.children[0].id, 'guideStageOption-0');
    assert.equal(ui.menu.children[0].className, 'guide-stage-option');
    ui.brush.trigger.rect = { left: 24, top: 160, bottom: 206, width: 272 };
    ui.documentEvent('scroll', ui.doc.body);
    assert.equal(ui.menu.style.top, '210px');
    assert.equal(ui.menu.style.left, '24px');
    assert.equal(ui.menu.style.width, '272px');
    ui.brush.select.value = '1.2';
    ui.controller.sync();
    assert.equal(ui.brush.trigger.children[0].textContent, 'Besar');
    assert.equal(ui.menu.children[2].getAttribute('aria-selected'), 'true');
    ui.controller.close();
    assert.equal(ui.menu.hidden, true, 'switching to the desktop stage list can close the mobile picker');
});

test('keyboard and pointer selection update native values and preserve the editor change event', () => {
    const ui = setup(); let changes = 0;
    ui.brush.select.addEventListener('change', () => changes++);
    ui.brush.trigger.fire('keydown', { key: 'ArrowDown' });
    ui.menu.fire('keydown', { key: 'ArrowDown' });
    ui.menu.fire('keydown', { key: 'Enter' });
    assert.equal(ui.brush.select.value, '0.6');
    assert.equal(ui.brush.trigger.children[0].textContent, 'Sedang');
    assert.equal(ui.doc.activeElement, ui.brush.trigger);
    assert.equal(changes, 1);
    ui.brush.trigger.fire('click');
    ui.menu.children[2].fire('click');
    assert.equal(ui.brush.select.value, '1.2');
    assert.equal(changes, 2);
    assert.equal(ui.brush.label.htmlFor, ui.brush.trigger.id);
    assert.equal(ui.brush.select.hidden, true);
});

test('Escape, Tab and focus leaving close menus, and disabled controls cannot open', () => {
    const ui = setup();
    ui.stamp.trigger.fire('click'); assert.equal(ui.menu.hidden, true);
    for (const key of ['Escape', 'Tab']) {
        ui.brush.trigger.fire('click');
        ui.menu.fire('keydown', { key });
        assert.equal(ui.menu.hidden, true);
        assert.equal(ui.doc.activeElement, ui.brush.trigger);
    }
    ui.brush.trigger.fire('click');
    ui.documentEvent('focusin', ui.doc.body);
    assert.equal(ui.menu.hidden, true);
});

test('pointer dismissal suppresses lingering rings while keyboard use restores focus indicators', () => {
    const ui = setup({ idPrefix: 'guideStage', classPrefix: 'guide-stage' });
    ui.documentEvent('pointerdown', ui.brush.trigger);
    ui.brush.trigger.fire('click');
    assert.equal(ui.menu.classList.contains('is-pointer-focus'), true);
    ui.menu.children[1].fire('click');
    assert.equal(ui.menu.hidden, true);
    assert.equal(ui.doc.activeElement, ui.brush.trigger);
    assert.equal(ui.brush.trigger.classList.contains('is-pointer-focus'), true);

    ui.documentEvent('keydown', ui.brush.trigger);
    assert.equal(ui.brush.trigger.classList.contains('is-pointer-focus'), false);
    ui.brush.trigger.fire('keydown', { key: 'ArrowDown' });
    assert.equal(ui.menu.classList.contains('is-pointer-focus'), false);
    ui.menu.fire('keydown', { key: 'Escape' });
    assert.equal(ui.doc.activeElement, ui.brush.trigger);
    assert.equal(ui.brush.trigger.classList.contains('is-pointer-focus'), false);

    ui.brush.trigger.fire('click');
    ui.documentEvent('pointerdown', ui.doc.body);
    assert.equal(ui.menu.hidden, true);
    assert.equal(ui.brush.trigger.classList.contains('is-pointer-focus'), true);
    ui.documentEvent('keydown', ui.doc.body);
    assert.equal(ui.brush.trigger.classList.contains('is-pointer-focus'), false, 'Tab can visibly focus the field again after an outside click');
});

test('stamp options and selected values stay synchronized after adding, selecting and deleting motifs', () => {
    const ui = setup();
    const option = new ui.Element('option'); option.value = 'cap-1'; option.textContent = '1. Mangrove';
    ui.stamp.select.append(option); ui.stamp.select.disabled = false; ui.stamp.select.value = 'cap-1';
    ui.controller.sync();
    assert.equal(ui.stamp.trigger.disabled, false);
    assert.equal(ui.stamp.trigger.children[0].textContent, '1. Mangrove');
    ui.stamp.trigger.fire('click');
    assert.equal(ui.menu.children.length, 2);
    assert.equal(ui.menu.children[1].getAttribute('aria-selected'), 'true');
    ui.stamp.select.disabled = true; ui.controller.sync();
    assert.equal(ui.menu.hidden, true);
    assert.equal(ui.stamp.trigger.disabled, true);
});

test('a menu closes when its tool is hidden, and typing and boundary keys navigate available options', () => {
    const ui = setup();
    ui.brush.select.options[1].disabled = true;
    ui.brush.trigger.fire('click');
    ui.menu.fire('keydown', { key: 'ArrowDown' });
    assert.equal(ui.menu.getAttribute('aria-activedescendant'), 'designerSelectOption-2');
    ui.menu.fire('keydown', { key: 'Home' });
    assert.equal(ui.menu.getAttribute('aria-activedescendant'), 'designerSelectOption-0');
    ui.menu.fire('keydown', { key: 'b' });
    assert.equal(ui.menu.getAttribute('aria-activedescendant'), 'designerSelectOption-2');
    ui.brush.wrapper.hidden = true; ui.controller.sync();
    assert.equal(ui.menu.hidden, true);
});
