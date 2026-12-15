import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';
const source = readFileSync(new URL('../../public/js/workshop-booking.js', import.meta.url), 'utf8');

function setup({ request, bootstrap = true, homepage = false } = {}) {
    class Element {
        constructor(value = '') { this.value = value; this.dataset = {}; this.events = {}; this.hidden = true; this.textContent = ''; }
        addEventListener(type, callback, options) { (this.events[type] ||= []).push({ callback, options }); (this.eventOptions ||= {})[type] = options; }
        fire(type, fields = {}) {
            const event = { type, defaultPrevented: false, preventDefault() { this.defaultPrevented = true; }, ...fields };
            let result;
            for (const listener of [...(this.events[type] || [])]) {
                result = listener.callback(event);
                if (listener.options?.once) this.events[type] = this.events[type].filter((item) => item !== listener);
            }
            return result;
        }
    }
    const ids = ['workshopFormSubmit', 'ws_package', 'ws_participants', 'ws_fabric', 'ws_date', 'ws_error', 'ws_status', 'ws_whatsapp_link', 'ws_participant_help', 'ws_fabric_group', 'workshopBookingModal', 'ws_workshop_details', 'ws_name', 'ws_phone'];
    const elements = Object.fromEntries(ids.map((id) => [id, new Element()]));
    if (homepage) elements.workshop = new Element();
    elements.ws_workshop_details.href = 'https://batik.example/#workshop';
    const form = elements.workshopFormSubmit, select = elements.ws_package, people = elements.ws_participants, fabric = elements.ws_fabric;
    select.options = [
        { value: 'experience', textContent: 'Batik Experience', dataset: { maxParticipants: '' } },
        { value: 'group', textContent: 'Batik Group Workshop', dataset: { maxParticipants: '' } },
        { value: 'private', textContent: 'Private Batik Mastery', dataset: { maxParticipants: '2' } },
    ];
    select.value = 'experience'; people.value = '2';
    fabric.options = [{ value: 'individual', textContent: 'Kain individu 30 cm × 30 cm' }, { value: 'shared', textContent: 'Satu kain bersama' }];
    elements.ws_name.value = 'Siti Rahmawati'; elements.ws_phone.value = '081234567890'; elements.ws_date.value = '2027-01-01';
    form.dataset = { reservationUrl: '/api/reservation', whatsapp: '6285179915856' };
    const submit = new Element(); submit.textContent = 'Kirim permintaan'; form.querySelector = () => submit;
    form.reportValidity = () => Number(people.value) >= 1 && Number(people.value) <= Number(people.max) && (!fabric.required || !!fabric.value);
    let resets = 0;
    form.reset = () => { resets++; select.value = 'experience'; people.value = '2'; fabric.value = ''; };
    const cards = select.options.map((option) => { const card = new Element(); card.dataset.bookWorkshop = option.value; return card; });
    const posts = [], opens = [], navigations = [], scrolls = [];
    const classes = new Set(), properties = new Map();
    const root = {
        classList: { add: (name) => classes.add(name), remove: (name) => classes.delete(name), contains: (name) => classes.has(name) },
        style: { setProperty: (name, value) => properties.set(name, value), removeProperty: (name) => properties.delete(name), getPropertyValue: (name) => properties.get(name) || '' },
    };
    let shown = 0, hidden = 0;
    const window = {
        scrollX: 0, scrollY: 480,
        scrollTo(options) { scrolls.push(options); this.scrollX = options.left; this.scrollY = options.top; },
        open: (...args) => opens.push(args), location: { assign: (url) => navigations.push(url) },
    };
    if (bootstrap) window.bootstrap = { Modal: { getOrCreateInstance: () => ({
        show: () => { shown++; elements.workshopBookingModal.fire('show.bs.modal'); }, hide: () => hidden++,
    }) } };
    class FixedDate extends Date { constructor(...args) { super(...(args.length ? args : ['2026-12-14T18:30:00Z'])); } }
    vm.runInNewContext(source, {
        document: { documentElement: root, getElementById: (id) => elements[id], querySelectorAll: () => cards, querySelector: () => ({ content: 'csrf-value' }) },
        window, Intl, Date: FixedDate, queueMicrotask,
        fetch: async (url, options) => {
            posts.push({ url, options, payload: JSON.parse(options.body) });
            return request ? request(url, options) : { ok: true, json: async () => ({ status: 'success', reservation: { code: 'RES-TEST' } }) };
        },
    });
    return { elements, form, select, people, fabric, submit, cards, posts, opens, navigations, scrolls, root, window, shown: () => shown, hidden: () => hidden, resets: () => resets };
}

test('popup locks the root page and restores its exact scroll position after closing', async () => {
    const ui = setup();
    ui.window.bookWorkshop();
    await Promise.resolve();
    assert.equal(ui.root.classList.contains('workshop-booking-open'), true);
    assert.equal(ui.root.style.getPropertyValue('--workshop-scroll-y'), '-480px');
    ui.window.scrollY = 0; // A fixed body no longer contributes to the root's scroll offset.
    ui.window.bookWorkshop();
    await Promise.resolve();
    assert.equal(ui.root.style.getPropertyValue('--workshop-scroll-y'), '-480px', 'opening again preserves the original position');
    ui.elements.workshopBookingModal.fire('hidden.bs.modal');
    assert.equal(ui.root.classList.contains('workshop-booking-open'), false);
    assert.equal(ui.root.style.getPropertyValue('--workshop-scroll-y'), '');
    assert.equal(ui.scrolls.length, 1);
    assert.equal(ui.scrolls[0].top, 480);
    assert.equal(ui.scrolls[0].behavior, 'instant');
    ui.window.scrollY = 720;
    ui.window.bookWorkshop(); await Promise.resolve();
    ui.elements.workshopBookingModal.fire('hidden.bs.modal');
    assert.equal(ui.scrolls.at(-1).top, 720, 'a later opening gets a fresh scroll position');
});

test('preventing popup opening does not lock the page', async () => {
    const ui = setup();
    ui.elements.workshopBookingModal.addEventListener('show.bs.modal', (event) => event.preventDefault());
    ui.window.bookWorkshop(); await Promise.resolve();
    assert.equal(ui.root.classList.contains('workshop-booking-open'), false);
});

test('workshop details on the homepage wait for the popup to release scrolling before navigating', async () => {
    const ui = setup({ homepage: true });
    ui.window.bookWorkshop();
    await Promise.resolve();
    let prevented = false;
    ui.elements.ws_workshop_details.fire('click', { preventDefault: () => { prevented = true; } });
    assert.equal(prevented, true);
    assert.equal(ui.hidden(), 1);
    assert.equal(ui.navigations.length, 0);
    ui.elements.workshopBookingModal.fire('hidden.bs.modal');
    assert.equal(ui.root.classList.contains('workshop-booking-open'), false);
    assert.deepEqual(ui.navigations, ['https://batik.example/#workshop']);
    assert.equal(ui.elements.workshopBookingModal.eventOptions['hidden.bs.modal'].once, true);
});

test('workshop details retain normal cross-page links and modified clicks', () => {
    for (const options of [{}, { homepage: true }, { homepage: true, bootstrap: false }]) {
        const ui = setup(options);
        const event = { preventDefault() { assert.fail('normal navigation should be preserved'); } };
        if (options.homepage && options.bootstrap !== false) event.ctrlKey = true;
        ui.elements.ws_workshop_details.fire('click', event);
        assert.equal(ui.hidden(), 0);
        assert.equal(ui.navigations.length, 0);
    }
});

test('package cards preselect packages, private capacity is enforced, and switching clears group-only fabric choices', () => {
    const ui = setup();
    assert.equal(ui.elements.ws_date.min, '2026-12-15', 'booking dates follow Bintan time');
    ui.cards[2].fire('click');
    assert.equal(ui.select.value, 'private');
    assert.equal(ui.people.max, '2');
    assert.equal(ui.shown(), 1);
    ui.people.value = '3'; ui.form.fire('submit');
    assert.equal(ui.posts.length, 0);
    ui.window.bookWorkshop('group');
    assert.equal(ui.fabric.required, true);
    assert.equal(ui.fabric.disabled, false);
    assert.equal(ui.elements.ws_fabric_group.hidden, false);
    ui.form.fire('submit');
    assert.equal(ui.posts.length, 0, 'groups must select a fabric format');
    ui.fabric.value = 'shared';
    ui.window.bookWorkshop('experience');
    assert.equal(ui.fabric.value, '');
    assert.equal(ui.fabric.disabled, true);
    assert.equal(ui.fabric.required, false);
});

test('group requests send stable package IDs and fabric choices, with a WhatsApp link even if popups are blocked', async () => {
    const ui = setup();
    ui.window.bookWorkshop('group'); ui.fabric.value = 'shared'; ui.people.value = '8';
    await ui.form.fire('submit');
    assert.equal(ui.posts.length, 1);
    assert.equal(ui.posts[0].url, '/api/reservation');
    assert.equal(ui.posts[0].payload.package, 'group');
    assert.equal(ui.posts[0].payload.fabric_option, 'shared');
    assert.equal(ui.posts[0].payload.participants, 8);
    assert.equal('packageName' in ui.posts[0].payload, false);
    assert.equal(ui.posts[0].options.headers['X-CSRF-TOKEN'], 'csrf-value');
    const link = ui.elements.ws_whatsapp_link;
    assert.equal(link.hidden, false);
    const message = new URL(link.href).searchParams.get('text');
    assert.match(message, /RES-TEST/); assert.match(message, /Batik Group Workshop/); assert.match(message, /Satu kain bersama/);
    assert.equal(ui.resets(), 1);
    assert.equal(ui.fabric.disabled, true);
    assert.equal(ui.submit.disabled, false);
});

test('server validation errors preserve entries and do not open WhatsApp', async () => {
    const ui = setup({ request: async () => ({ ok: false, json: async () => ({ status: 'error', message: 'Paket privat menerima maksimal 2 peserta.' }) }) });
    await ui.form.fire('submit');
    assert.equal(ui.elements.ws_error.hidden, false);
    assert.match(ui.elements.ws_error.textContent, /maksimal 2/);
    assert.equal(ui.opens.length, 0);
    assert.equal(ui.elements.ws_whatsapp_link.hidden, true);
    assert.equal(ui.resets(), 0);
    assert.equal(ui.submit.disabled, false);
});

test('network failures offer an explicit WhatsApp fallback with entered details, without claiming the reservation was saved', async () => {
    const ui = setup({ request: async () => { throw Error('offline'); } });
    ui.window.bookWorkshop('group'); ui.fabric.value = 'individual';
    await ui.form.fire('submit');
    assert.equal(ui.opens.length, 0);
    assert.match(ui.elements.ws_error.textContent, /belum dapat dikonfirmasi/);
    assert.equal(ui.elements.ws_whatsapp_link.hidden, false);
    assert.match(new URL(ui.elements.ws_whatsapp_link.href).searchParams.get('text'), /30 cm × 30 cm/);
    assert.equal(ui.resets(), 0);
    assert.equal(ui.fabric.value, 'individual');
});

test('pending submissions cannot create duplicate requests and booking remains available if the modal library is unavailable', async () => {
    let resolve;
    const ui = setup({ request: () => new Promise((done) => { resolve = done; }) });
    const first = ui.form.fire('submit');
    await ui.form.fire('submit');
    assert.equal(ui.posts.length, 1);
    assert.equal(ui.submit.disabled, true);
    resolve({ ok: true, json: async () => ({ status: 'success', reservation: { code: 'RES-ONE' } }) });
    await first;
    assert.equal(ui.submit.disabled, false);
    const fallback = setup({ bootstrap: false });
    fallback.window.bookWorkshop('private');
    assert.match(new URL(fallback.opens[0][0]).searchParams.get('text'), /Private Batik Mastery/);
    assert.equal(fallback.posts.length, 0);
});
