import test from 'node:test';
import assert from 'node:assert/strict';
import { connectMotifEntry } from '../../public/js/batik-canvas-entry.js';

function setup({ search = '?motif=dugong', scene = { stamps: [], strokes: [], paints: [] }, canAdd = true } = {}) {
    const elements = new Map(['motifEntry', 'motifEntryName', 'addLinkedMotif', 'dismissLinkedMotif'].map((id) => [id, {
        hidden: true, events: {}, addEventListener(type, callback) { this.events[type] = callback; },
    }]));
    const added = [], original = structuredClone(scene);
    const window = { location: { href: `https://example.test/design-batik${search}` }, history: {
        replaceState(_state, _title, url) { window.location.href = url.href; },
    } };
    const seeded = connectMotifEntry({
        motifs: { dugong: { title: 'Dugong' }, manes: { title: 'Batik Manes' } },
        getScene: () => scene,
        addMotif: (motif) => { if (!canAdd) return false; added.push(motif); scene.stamps.push({ motif }); return true; },
        document: { getElementById: (id) => elements.get(id) }, window,
    });
    return { elements, added, original, scene, window, seeded };
}

test('a motif link seeds an empty canvas and consumes the request to prevent repeated additions', () => {
    const result = setup({ search: '?motif=dugong&source=guide#canvas' });
    assert.equal(result.seeded, true);
    assert.deepEqual(result.added, ['dugong']);
    assert.equal(result.elements.get('motifEntry').hidden, true);
    assert.equal(result.window.location.href, 'https://example.test/design-batik?source=guide#canvas');
});

test('a motif link preserves an existing draft until the visitor chooses to add it', () => {
    const result = setup({ scene: { stamps: [{ motif: 'manes' }], strokes: [], paints: [{ color: 3 }] } });
    assert.equal(result.seeded, false);
    assert.deepEqual(result.scene, result.original);
    assert.equal(result.elements.get('motifEntry').hidden, false);
    assert.equal(result.elements.get('motifEntryName').textContent, 'Dugong');
    result.elements.get('addLinkedMotif').events.click();
    assert.deepEqual(result.added, ['dugong']);
    assert.equal(result.scene.stamps[0].motif, 'manes');
    assert.deepEqual(result.scene.paints, [{ color: 3 }]);
    assert.equal(result.elements.get('motifEntry').hidden, true);
});

test('a drawing-only draft can dismiss a linked motif without changing the design', () => {
    const result = setup({ scene: { stamps: [], strokes: [{ points: [[1, 1], [2, 2]] }], paints: [] } });
    assert.equal(result.elements.get('motifEntry').hidden, false);
    result.elements.get('dismissLinkedMotif').events.click();
    assert.deepEqual(result.scene, result.original);
    assert.deepEqual(result.added, []);
    assert.equal(new URL(result.window.location.href).searchParams.has('motif'), false);
});

test('unknown and inherited motif names cannot be added', () => {
    for (const motif of ['invalid', '__proto__', 'toString', '%3Cscript%3E']) {
        const result = setup({ search: `?motif=${motif}` });
        assert.deepEqual(result.added, []);
        assert.equal(result.elements.get('motifEntry').hidden, true);
    }
});

test('a full canvas keeps the motif request available when adding is refused', () => {
    const result = setup({ scene: { stamps: Array(12).fill({ motif: 'manes' }), strokes: [], paints: [] }, canAdd: false });
    result.elements.get('addLinkedMotif').events.click();
    assert.deepEqual(result.scene, result.original);
    assert.equal(result.elements.get('motifEntry').hidden, false);
    assert.equal(new URL(result.window.location.href).searchParams.get('motif'), 'dugong');
});

test('a brush-only draft is preserved when a motif link is opened', () => {
    const result = setup({ scene: { stamps: [], strokes: [], paints: [], brushes: [{ color: 2, runs: [[10, 20, 30]] }] } });
    assert.equal(result.seeded, false);
    assert.deepEqual(result.added, []);
    assert.deepEqual(result.scene, result.original);
    assert.equal(result.elements.get('motifEntry').hidden, false);
});
