import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/site-navigation.js', import.meta.url), 'utf8');

function setup(scrollY = 0, { topbarHeight = 33, compactHeight = 56, targetTop = 600 } = {}) {
    class Element {
        constructor() {
            this.classes = new Set(); this.events = {}; this.writes = 0;
            this.properties = {};
            this.attributes = {};
            this.style = { setProperty: (name, value) => { this.properties[name] = value; } };
            this.classList = {
                toggle: (name, active) => { this.writes++; active ? this.classes.add(name) : this.classes.delete(name); },
                add: (name) => this.classes.add(name),
                remove: (name) => this.classes.delete(name),
                contains: (name) => this.classes.has(name),
            };
        }
        addEventListener(type, callback, options) { this.events[type] = callback; (this.eventOptions ||= {})[type] = options; }
        querySelectorAll() { return []; }
        querySelector() { return null; }
        setAttribute(name, value) { this.attributes[name] = value; }
        removeAttribute(name) { delete this.attributes[name]; }
        focus() { this.focused = true; }
    }
    const elements = Object.fromEntries(['mainNavbar', 'headerWrap', 'mobileSidebar', 'sidebarOverlay', 'sidebarToggle', 'sidebarClose'].map((id) => [id, new Element()]));
    const topbar = new Element();
    topbar.offsetHeight = topbarHeight;
    elements.headerWrap.offsetHeight = topbarHeight + 72;
    elements.mainNavbar.offsetHeight = 72;
    elements.headerWrap.querySelector = () => topbar;
    const dropdown = new Element(), summary = new Element(), dropdownLink = new Element();
    dropdown.querySelector = () => summary;
    dropdown.querySelectorAll = () => [dropdownLink];
    dropdown.contains = (element) => [dropdown, summary, dropdownLink].includes(element);
    elements.headerWrap.querySelectorAll = () => [dropdown];
    const booking = new Element(), sidebarLink = new Element();
    elements.mobileSidebar.querySelectorAll = () => [sidebarLink];
    elements.mobileSidebar.querySelector = () => booking;
    const anchor = new Element();
    anchor.getAttribute = () => '#destination';
    const target = { getBoundingClientRect: () => ({ top: targetTop - window.scrollY }) };
    const events = {};
    const documentEvents = {};
    const body = { style: {} };
    const root = new Element();
    const jumps = [];
    let resize;
    let breakpointChanged;
    const window = {
        scrollY, matchMedia: (query) => ({ matches: false, addEventListener(type, callback) { if (query === '(min-width: 1200px)') breakpointChanged = callback; } }),
        addEventListener(type, callback) { events[type] = callback; },
        getComputedStyle: () => ({ getPropertyValue: () => `${compactHeight}px` }),
        scrollTo: (options) => jumps.push(options),
        ResizeObserver: class { constructor(callback) { resize = callback; } observe(element) { assert.equal(element, topbar); } },
    };
    vm.runInNewContext(source, {
        window,
        document: { body, documentElement: root, getElementById: (id) => id === 'destination' ? target : elements[id], querySelectorAll: () => [anchor], addEventListener(type, callback) { documentEvents[type] = callback; } },
    });
    return {
        elements, topbar, jumps, dropdown, summary, dropdownLink, booking, sidebarLink, body, root,
        scrollTo(y) { window.scrollY = y; events.scroll(); },
        resizeTopbar(height) { topbar.offsetHeight = height; resize(); },
        clickAnchor() { anchor.events.click({ preventDefault() {} }); },
        documentEvent(type, event) { documentEvents[type](event); },
        breakpoint(matches) { breakpointChanged({ matches }); },
    };
}

test('header stays stable around its scroll threshold and changes classes only when needed', () => {
    const { elements, scrollTo } = setup();
    const navbar = elements.mainNavbar, header = elements.headerWrap;
    assert.equal(navbar.classList.contains('scrolled'), false);
    for (const y of [5, 80, 95, 96]) scrollTo(y);
    assert.equal(navbar.writes, 1, 'ordinary scrolling does not rewrite the header classes');
    scrollTo(97);
    assert.equal(navbar.classList.contains('scrolled'), true);
    for (const y of [96, 95, 81, 79, 60, 45, 33]) scrollTo(y);
    assert.equal(navbar.classList.contains('scrolled'), true, 'small movements and layout adjustments do not toggle the state back');
    assert.equal(navbar.writes, 2);
    assert.equal(header.writes, 2);
    scrollTo(32);
    assert.equal(navbar.classList.contains('scrolled'), false);
    for (const y of [33, 50, 80, 95]) scrollTo(y);
    assert.equal(navbar.classList.contains('scrolled'), false);
    assert.equal(navbar.writes, 3);
});

test('restoring a scrolled page initializes the header and returning to the top resets it', () => {
    const { elements, scrollTo } = setup(300);
    assert.equal(elements.mainNavbar.classList.contains('scrolled'), true);
    assert.equal(elements.headerWrap.classList.contains('scrolled'), true);
    scrollTo(-10);
    assert.equal(elements.mainNavbar.classList.contains('scrolled'), false);
    assert.equal(elements.headerWrap.classList.contains('scrolled'), false);
});

test('locking the background for a popup preserves the compact header', () => {
    const ui = setup(480);
    ui.root.classList.add('workshop-booking-open');
    ui.scrollTo(0);
    assert.equal(ui.elements.headerWrap.classList.contains('scrolled'), true);
    ui.root.classList.remove('workshop-booking-open');
    ui.scrollTo(480);
    assert.equal(ui.elements.headerWrap.classList.contains('scrolled'), true);
    ui.scrollTo(0);
    assert.equal(ui.elements.headerWrap.classList.contains('scrolled'), false);
});

test('compact header tracks topbar height across responsive layouts and hides its links from keyboard navigation', () => {
    const { elements, topbar, resizeTopbar, scrollTo } = setup();
    assert.equal(elements.headerWrap.properties['--header-topbar-height'], '33px');
    assert.equal(topbar.inert, false);
    scrollTo(120);
    assert.equal(topbar.inert, true);
    resizeTopbar(0);
    assert.equal(elements.headerWrap.properties['--header-topbar-height'], '0px');
    resizeTopbar(48);
    assert.equal(elements.headerWrap.properties['--header-topbar-height'], '48px');
    scrollTo(0);
    assert.equal(topbar.inert, false);
});

test('anchor navigation clears the compact header instead of its reserved expanded space', () => {
    for (const compactHeight of [56, 52]) {
        const { clickAnchor, jumps } = setup(0, { compactHeight });
        clickAnchor();
        assert.equal(jumps[0].top, 600 - compactHeight);
        assert.equal(jumps[0].behavior, 'smooth');
    }
    const { clickAnchor, jumps } = setup(0, { targetTop: 105 });
    clickAnchor();
    assert.equal(jumps[0].top, 0, 'links near the top keep the expanded header clear');
});

test('about disclosure closes on selection, outside click, and Escape with focus returned to its trigger', () => {
    const ui = setup();
    ui.dropdown.open = true;
    ui.documentEvent('click', { target: ui.summary });
    assert.equal(ui.dropdown.open, true, 'clicks within the disclosure use its native behavior');
    ui.dropdownLink.events.click();
    assert.equal(ui.dropdown.open, false);
    ui.dropdown.open = true;
    ui.documentEvent('click', { target: ui.elements.mainNavbar });
    assert.equal(ui.dropdown.open, false);
    ui.dropdown.open = true;
    ui.documentEvent('keydown', { key: 'Escape' });
    assert.equal(ui.dropdown.open, false);
    assert.equal(ui.summary.focused, true);
});

test('Tab navigation keeps the disclosure open within its links and closes it when focus leaves', () => {
    const ui = setup();
    ui.dropdown.open = true;
    ui.dropdown.events.focusout({ relatedTarget: ui.dropdownLink });
    assert.equal(ui.dropdown.open, true);
    ui.dropdown.events.focusout({ relatedTarget: ui.elements.mainNavbar });
    assert.equal(ui.dropdown.open, false);
});

test('mobile drawer remains inaccessible while closed and resets when switching to desktop', () => {
    const ui = setup();
    const sidebar = ui.elements.mobileSidebar;
    assert.equal(sidebar.inert, true);
    ui.dropdown.open = true;
    ui.elements.sidebarToggle.events.click();
    assert.equal(ui.dropdown.open, false);
    assert.equal(sidebar.inert, false);
    assert.equal(sidebar.attributes['aria-hidden'], 'false');
    assert.equal(ui.body.style.overflow, 'hidden');
    assert.equal(ui.elements.sidebarToggle.attributes['aria-expanded'], 'true');
    ui.breakpoint(true);
    assert.equal(sidebar.classes.has('open'), false);
    assert.equal(sidebar.inert, true);
    assert.equal(sidebar.attributes['aria-hidden'], 'true');
    assert.equal(ui.elements.sidebarToggle.attributes['aria-expanded'], 'false');
    assert.equal(ui.body.style.overflow, '');
    ui.elements.sidebarToggle.events.click();
    ui.documentEvent('keydown', { key: 'Escape' });
    assert.equal(sidebar.inert, true);
    assert.equal(ui.elements.sidebarToggle.focused, true);
});

test('section links close the mobile drawer and resizing preserves an independent scroll lock', () => {
    const ui = setup();
    ui.elements.sidebarToggle.events.click();
    ui.sidebarLink.events.click();
    assert.equal(ui.elements.mobileSidebar.inert, true);
    assert.equal(ui.elements.mobileSidebar.classes.has('open'), false);
    assert.equal(ui.body.style.overflow, '');
    ui.body.style.overflow = 'hidden';
    ui.breakpoint(true);
    assert.equal(ui.body.style.overflow, 'hidden', 'resizing a closed drawer does not clear another component’s scroll lock');
});

test('mobile booking closes the drawer before a popup can acquire its scroll lock', () => {
    const ui = setup();
    ui.elements.sidebarToggle.events.click();
    assert.equal(ui.booking.eventOptions.click.capture, true);
    ui.booking.events.click();
    assert.equal(ui.elements.mobileSidebar.inert, true);
    assert.equal(ui.body.style.overflow, '');
    ui.body.style.overflow = 'hidden';
    ui.breakpoint(true);
    assert.equal(ui.body.style.overflow, 'hidden');
});
