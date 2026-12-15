import test from 'node:test';
import assert from 'node:assert/strict';
import { CLOTH_CM, STAMP_CM, WORK_SIZE, MAX_BRUSH_RUNS, PALETTE, constrainStamp, stampToWorld, worldToStamp, segmentWax, applyOpenBrush, brushFromCoverage, rasteriseOpenBrushes, fillOpenArea, labelAt, anchorPoint, interiorPaint, resolvePaints, composePixels, addClothBorder, normaliseScene } from '../../public/js/batik-canvas-core.js';

function rectangle(size = 30, x1 = 3, y1 = 3, x2 = 25, y2 = 25) {
    const alpha = new Uint8Array(size * size);
    for (let x = x1; x <= x2; x++) alpha[y1 * size + x] = alpha[y2 * size + x] = 255;
    for (let y = y1; y <= y2; y++) alpha[y * size + x1] = alpha[y * size + x2] = 255;
    return alpha;
}
const at = (x, y, size = 30) => ({ x: (x + 0.5) / size * CLOTH_CM, y: (y + 0.5) / size * CLOTH_CM });

test('a 20 cm stamp is constrained inside the 30 cm cloth', () => {
    assert.equal(STAMP_CM / CLOTH_CM, 2 / 3);
    const stamp = constrainStamp({ id: 'one', x: 99, y: -4, rotation: 91 });
    assert.equal(stamp.x, 10); assert.equal(stamp.y, 0); assert.equal(stamp.rotation, 90);
    for (const rotation of [0, 90, 180, 270]) {
        for (const [x, y] of [[0, 0], [1, 0], [0, 1], [1, 1]]) {
            const point = stampToWorld({ ...stamp, rotation }, x, y);
            assert.ok(point.x >= -1e-8 && point.x <= 30 + 1e-8 && point.y >= -1e-8 && point.y <= 30 + 1e-8);
        }
    }
});

test('rotation and movement preserve local paint anchor coordinates', () => {
    for (const rotation of [0, 90, 180, 270]) {
        const stamp = { x: 4, y: 7, rotation };
        const world = stampToWorld(stamp, 0.2, 0.8);
        const local = worldToStamp(stamp, world.x, world.y);
        assert.ok(Math.abs(local.x - 0.2) < 1e-10);
        assert.ok(Math.abs(local.y - 0.8) < 1e-10);
    }
});

test('free dragging aligns stamps to the mask pixel grid without a visible position jump', () => {
    for (const x of [0, 0.012, 2.341, 5.738, 9.999, 10]) {
        const stamp = constrainStamp({ x, y: x, rotation: 0 });
        const pixels = stamp.x / CLOTH_CM * WORK_SIZE;
        assert.ok(Math.abs(pixels - Math.round(pixels)) < 1e-9);
        assert.ok(Math.abs(stamp.x - x) <= CLOTH_CM / WORK_SIZE / 2 + 1e-9);
    }
});

test('an enclosed outline is paintable while wax and the outer cloth are not', () => {
    const result = segmentWax(rectangle(), 30, 30);
    assert.equal(result.regions.length, 1);
    assert.equal(labelAt(result, at(10, 10)), 1);
    assert.equal(labelAt(result, at(3, 10)), 0);
    assert.equal(labelAt(result, at(1, 1)), 0);
    assert.equal(labelAt(result, { x: 30, y: 10 }), 0);
});

test('intersecting wax lines split the design into independently coloured regions', () => {
    const alpha = rectangle();
    for (let y = 3; y <= 25; y++) alpha[y * 30 + 15] = 255;
    const result = segmentWax(alpha, 30, 30);
    assert.equal(result.regions.length, 2);
    assert.notEqual(labelAt(result, at(10, 10)), labelAt(result, at(20, 10)));
    const paints = [{ ...at(10, 10), color: 1 }, { ...at(20, 10), color: 3 }];
    const pixels = composePixels(result, resolvePaints(result, [], paints));
    assert.deepEqual([...pixels.slice((10 * 30 + 10) * 4, (10 * 30 + 10) * 4 + 3)], PALETTE[1].rgb);
    assert.deepEqual([...pixels.slice((10 * 30 + 20) * 4, (10 * 30 + 20) * 4 + 3)], PALETTE[3].rgb);
});

test('a tracing gap stays unpaintable until a visible wax stroke closes it', () => {
    const alpha = rectangle(); alpha[3 * 30 + 14] = 0;
    const open = segmentWax(alpha, 30, 30);
    assert.equal(open.regions.length, 0);
    assert.equal(open.wax[3 * 30 + 14], 0, 'fill detection cannot invent an invisible wax bridge');
    assert.equal(resolvePaints(open, [], [{ ...at(10, 10), color: 3 }]).size, 0);
    alpha[3 * 30 + 14] = 255;
    const closed = segmentWax(alpha, 30, 30);
    assert.equal(closed.regions.length, 1);
    assert.equal(closed.wax[3 * 30 + 14], 1);
});

test('a diagonal opening is not treated as a wax-bounded region', () => {
    const alpha = rectangle();
    alpha[3 * 30 + 3] = 0;
    const open = segmentWax(alpha, 30, 30);
    assert.equal(open.regions.length, 0);
    assert.equal(labelAt(open, at(10, 10)), 0);
});

test('open outlines and tiny specks cannot flood the cloth exterior', () => {
    const alpha = rectangle();
    for (let y = 3; y <= 25; y++) alpha[y * 30 + 25] = 0;
    assert.equal(segmentWax(alpha, 30, 30).regions.length, 0);
    assert.equal(segmentWax(rectangle(10, 3, 3, 5, 5), 10, 10).regions.length, 0);
});

test('fine enclosed leaf regions retain their exact original area', () => {
    const alpha = rectangle(30, 3, 3, 7, 20);
    const result = segmentWax(alpha, 30, 30);
    assert.equal(result.regions.length, 1);
    assert.equal(result.regions[0].area, 3 * 16);
});

test('recolouring assigns exactly one palette colour to every pixel in a region', () => {
    const result = segmentWax(rectangle(), 30, 30);
    const fills = resolvePaints(result, [], [{ ...at(10, 10), color: 2 }, { ...at(12, 12), color: 4 }]);
    const pixels = composePixels(result, fills);
    for (let i = 0; i < result.labels.length; i++) {
        const expected = result.labels[i] ? [...PALETTE[4].rgb, 255] : [255, 255, 255, 255];
        assert.deepEqual([...pixels.slice(i * 4, i * 4 + 4)], expected);
    }
});

test('finished exports use white wax and opaque white base cloth', () => {
    const result = segmentWax(rectangle(), 30, 30);
    const fills = resolvePaints(result, [], [{ ...at(10, 10), color: 5 }]);
    const finished = addClothBorder(composePixels(result, fills, true), result.width, result.height);
    const editor = composePixels(result, fills, false);
    const waxIndex = result.wax.findIndex(Boolean);
    assert.deepEqual([...finished.slice(waxIndex * 4, waxIndex * 4 + 4)], [255, 255, 255, 255]);
    assert.deepEqual([...editor.slice(waxIndex * 4, waxIndex * 4 + 3)], [123, 75, 42]);
    assert.deepEqual([...finished.slice(0, 4)], [170, 170, 170, 255]);
    assert.deepEqual([...finished.slice(-4)], [170, 170, 170, 255]);
    assert.deepEqual([...finished.slice((1 * 30 + 1) * 4, (1 * 30 + 1) * 4 + 4)], [255, 255, 255, 255]);
    for (let i = 3; i < finished.length; i += 4) assert.equal(finished[i], 255);
});

test('restoring the white cloth clears the entire selected region', () => {
    const result = segmentWax(rectangle(), 30, 30);
    const fills = resolvePaints(result, [], [{ ...at(10, 10), color: 1 }, { ...at(10, 10), color: 0 }]);
    assert.ok(composePixels(result, fills).every((value) => value === 255));
});

test('a paint anchor follows its stamp after movement, and deleted stamp paint disappears', () => {
    const stamp = { id: 'a', motif: 'manes', x: 0, y: 0, rotation: 0 };
    const paint = { stampId: 'a', x: 0.5, y: 0.5, color: 3 };
    const before = segmentWax(rectangle(30, 3, 3, 17, 17), 30, 30);
    const after = segmentWax(rectangle(30, 13, 3, 27, 17), 30, 30);
    assert.equal(resolvePaints(before, [stamp], [paint]).get(1).color, 3);
    assert.equal(resolvePaints(after, [{ ...stamp, x: 10 }], [paint]).get(1).color, 3);
    assert.equal(resolvePaints(after, [], [paint]).size, 0);
});

test('edge clicks and restored colours get interior anchors that survive movement and rotation', () => {
    const size = 60, alpha = rectangle(size, 10, 10, 50, 50);
    for (let y = 10; y <= 50; y++) alpha[y * size + 30] = 255;
    const original = segmentWax(alpha, size, size);
    const stamp = { id: 'a', x: 5, y: 5, rotation: 0 };
    const paints = [[11, 25, 1], [49, 25, 4]].map(([x, y, color]) => {
        const point = at(x, y, size);
        return interiorPaint(original, [stamp], { stampId: stamp.id, ...worldToStamp(stamp, point.x, point.y), color });
    });
    for (const paint of paints) {
        const point = anchorPoint(paint, [stamp]);
        const region = original.regions[labelAt(original, point) - 1];
        assert.deepEqual(point, region.anchor);
        assert.ok(region.depth >= 9, 'the colour is anchored away from fragile wax edges');
    }
    for (const rotation of [0, 90, 180, 270]) {
        const moved = { ...stamp, x: 8.5, y: 6.5, rotation };
        const translated = new Uint8Array(alpha.length);
        for (let i = 0; i < alpha.length; i++) {
            if (!alpha[i]) continue;
            const p = at(i % size, Math.floor(i / size), size);
            const local = worldToStamp(stamp, p.x, p.y);
            const next = stampToWorld(moved, local.x, local.y);
            translated[Math.floor(next.y / CLOTH_CM * size) * size + Math.floor(next.x / CLOTH_CM * size)] = 255;
        }
        const result = segmentWax(translated, size, size);
        const fills = resolvePaints(result, [moved], paints);
        assert.equal(fills.size, 2);
        for (const paint of paints) assert.equal(fills.get(labelAt(result, anchorPoint(paint, [moved]))).color, paint.color);
    }
});

test('draft restoration rejects unknown motifs, invalid paints, and duplicate identifiers', () => {
    const result = normaliseScene({ stamps: [null, { id: 'a', motif: 'manes', x: 20, y: -5, rotation: Infinity }, { id: 'a', motif: 'manes' }, { id: 'b', motif: 'unknown' }], strokes: [null, { points: [[1, 2], [NaN, 4]] }], paints: [null, { stampId: 'missing', x: 1, y: 1, color: 2 }, { x: 4, y: 4, color: 99 }] }, ['manes']);
    assert.equal(result.stamps.length, 1); assert.equal(result.stamps[0].x, 10); assert.equal(result.stamps[0].y, 0); assert.equal(result.stamps[0].rotation, 0);
    assert.equal(result.strokes.length, 0); assert.equal(result.paints.length, 0);
    assert.deepEqual(normaliseScene(null, ['manes']), { stamps: [], strokes: [], paints: [], brushes: [] });
});

test('the brush colors only edge-connected fabric, protecting wax, enclosed regions and tiny closed holes', () => {
    const size = 60, alpha = rectangle(size, 10, 10, 50, 50);
    const tiny = rectangle(size, 2, 2, 4, 4);
    alpha.forEach((_, i) => { alpha[i] ||= tiny[i]; });
    const result = segmentWax(alpha, size, size);
    const coverage = new Uint8Array(size * size);
    for (let y = 0; y <= CLOTH_CM; y++) applyOpenBrush(result, coverage, { x: 0, y }, { x: CLOTH_CM, y }, 2);
    assert.ok(coverage.some(Boolean));
    assert.deepEqual(coverage, result.open);
    assert.equal(result.labels[3 * size + 3], 0, 'tiny closed holes are excluded from bucket fills');
    assert.equal(coverage[3 * size + 3], 0, 'but they are still protected from the brush');
    assert.equal(coverage[30 * size + 30], 0);
    assert.equal(coverage[10 * size + 20], 0);
});

test('the open-area bucket fills blank fabric and protects wax and enclosed colours', () => {
    const blank = segmentWax(new Uint8Array(900), 30, 30);
    const filled = fillOpenArea(blank, [], at(15, 15), 4);
    assert.ok(rasteriseOpenBrushes(blank, filled).every((value) => value === 5));
    assert.deepEqual(fillOpenArea(blank, filled, at(15, 15), 0), []);
    const result = segmentWax(rectangle(), 30, 30);
    const outside = fillOpenArea(result, [], at(1, 1), 4);
    const restored = normaliseScene(JSON.parse(JSON.stringify({ brushes: outside })), []);
    const fills = resolvePaints(result, [], [{ ...at(15, 15), color: 3 }]);
    const pixels = composePixels(result, fills, true, restored.brushes);
    const rgb = (x, y) => [...pixels.slice((y * 30 + x) * 4, (y * 30 + x) * 4 + 3)];
    assert.deepEqual(rgb(1, 1), PALETTE[4].rgb);
    assert.deepEqual(rgb(15, 15), PALETTE[3].rgb);
    assert.deepEqual(rgb(3, 15), [255, 255, 255]);
    assert.equal(fillOpenArea(result, outside, at(3, 15), 2), null);
    assert.equal(fillOpenArea(result, outside, at(15, 15), 2), null);
    const recoloured = fillOpenArea(result, outside, at(1, 1), 2);
    assert.equal(recoloured.length, 1, 'recolouring replaces old pixels instead of stacking full-cloth strokes');
    assert.equal(recoloured[0].color, 2);
});

test('open-area bucket fills stay within the clicked connected area and erase independently', () => {
    const alpha = new Uint8Array(900);
    for (let y = 0; y < 30; y++) alpha[y * 30 + 15] = 255;
    const result = segmentWax(alpha, 30, 30);
    let brushes = fillOpenArea(result, [], at(5, 5), 1);
    let colors = rasteriseOpenBrushes(result, brushes);
    assert.equal(colors[5 * 30 + 5], 2);
    assert.equal(colors[5 * 30 + 20], 0);
    brushes = fillOpenArea(result, brushes, at(20, 5), 4);
    colors = rasteriseOpenBrushes(result, brushes);
    assert.equal(colors[5 * 30 + 5], 2);
    assert.equal(colors[5 * 30 + 20], 5);
    brushes = fillOpenArea(result, brushes, at(5, 5), 0);
    colors = rasteriseOpenBrushes(result, brushes);
    assert.equal(colors[5 * 30 + 5], 0);
    assert.equal(colors[5 * 30 + 20], 5);
    const gap = rectangle(); gap[3 * 30 + 14] = 0;
    const opened = segmentWax(gap, 30, 30);
    colors = rasteriseOpenBrushes(opened, fillOpenArea(opened, [], at(10, 10), 2));
    assert.equal(colors[1 * 30 + 1], 3, 'a visible gap connects the pattern to the outer fabric');
});

test('a fast brush stroke is continuous along its path without filling the whole open region', () => {
    const size = 100, result = segmentWax(new Uint8Array(size * size), size, size);
    const coverage = new Uint8Array(size * size);
    applyOpenBrush(result, coverage, at(2, 10, size), at(98, 10, size), 0.6);
    for (let x = 2; x <= 98; x++) assert.equal(coverage[10 * size + x], 1);
    assert.equal(coverage[50 * size + 50], 0);
    assert.equal(coverage[90 * size + 50], 0);
});

test('the brush can enter a motif with an open corner, while a closed corner remains protected', () => {
    const size = 60, alpha = rectangle(size, 10, 10, 50, 50);
    const closed = segmentWax(alpha, size, size);
    const coverage = new Uint8Array(size * size);
    assert.equal(applyOpenBrush(closed, coverage, at(30, 30, size), at(30, 30, size), 2).changed, 0);
    alpha[10 * size + 10] = 0;
    const opened = segmentWax(alpha, size, size);
    assert.ok(applyOpenBrush(opened, coverage, at(30, 30, size), at(30, 30, size), 2).changed > 0);
});

test('saved brush strokes contain no hidden paint under protected motifs', () => {
    const open = new Uint8Array(WORK_SIZE * WORK_SIZE).fill(1);
    for (let y = 400; y <= 800; y++) open.fill(0, y * WORK_SIZE + 400, y * WORK_SIZE + 801);
    const coverage = new Uint8Array(open.length);
    applyOpenBrush({ width: WORK_SIZE, height: WORK_SIZE, open }, coverage, { x: 0, y: 15 }, { x: 30, y: 15 }, 1.2);
    const brush = brushFromCoverage(coverage, WORK_SIZE, WORK_SIZE, 4);
    assert.ok(brush.runs.length > 0);
    const restored = normaliseScene(JSON.parse(JSON.stringify({ brushes: [brush] })), []);
    assert.deepEqual(restored.brushes, [brush]);
    const uncovered = rasteriseOpenBrushes({ width: WORK_SIZE, height: WORK_SIZE, open: new Uint8Array(open.length).fill(1) }, restored.brushes);
    assert.equal(uncovered[600 * WORK_SIZE + 600], 0, 'moving a motif away cannot reveal paint that was never applied');
    assert.equal(uncovered[600 * WORK_SIZE + 100], 5);
});

test('brush export scales to PNG resolution, clips against current wax and preserves bucket fills and white erasing', () => {
    const runs = Array.from({ length: WORK_SIZE }, (_, y) => [y, 0, WORK_SIZE]);
    for (const size of [60, 90, 1800]) {
        const result = segmentWax(rectangle(size, size / 6, size / 6, size * 5 / 6, size * 5 / 6), size, size);
        const fills = resolvePaints(result, [], [{ x: 15, y: 15, color: 3 }]);
        const blue = { color: 4, runs }, erase = { color: 0, runs };
        const pixel = (data, x, y) => [...data.slice((y * size + x) * 4, (y * size + x) * 4 + 4)];
        const colored = composePixels(result, fills, true, [blue]);
        assert.deepEqual(pixel(colored, size / 15, size / 2), [...PALETTE[4].rgb, 255]);
        assert.deepEqual(pixel(colored, size / 2, size / 2), [...PALETTE[3].rgb, 255]);
        assert.deepEqual(pixel(colored, size / 6, size / 2), [255, 255, 255, 255]);
        const erased = composePixels(result, fills, true, [blue, erase]);
        assert.deepEqual(pixel(erased, size / 15, size / 2), [255, 255, 255, 255]);
        assert.deepEqual(pixel(erased, size / 2, size / 2), [...PALETTE[3].rgb, 255]);
    }
});

test('brush draft restoration rejects invalid strokes and bounds the saved pixel runs', () => {
    const scene = normaliseScene({ brushes: [null, { color: 99, runs: [[0, 0, 10]] }, { color: 2, runs: [null, [0, 10, 2], [-1, 0, 1], [0, 0, WORK_SIZE + 1], [1, 2, 8]] }] }, []);
    assert.deepEqual(scene.brushes, [{ color: 2, runs: [[1, 2, 8]] }]);
    assert.equal(normaliseScene({ brushes: [{ color: 1, runs: Array(MAX_BRUSH_RUNS + 10).fill([0, 0, 1]) }] }, []).brushes[0].runs.length, MAX_BRUSH_RUNS);
});

test('malformed masks are rejected', () => {
    assert.throws(() => segmentWax(new Uint8Array(3), 10, 10), /dimensions/);
});
