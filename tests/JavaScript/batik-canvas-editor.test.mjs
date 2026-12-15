import test from 'node:test';
import assert from 'node:assert/strict';

// Exercise browser event wiring without a browser dependency. Geometry is tested
// separately against masks; this small canvas double supplies a closed motif.
test('editor adds, colours, moves, undoes, draws, downloads and preserves its draft', async () => {
    const savedGlobals = new Map();
    const install = (name, value) => { savedGlobals.set(name, Object.getOwnPropertyDescriptor(globalThis, name)); Object.defineProperty(globalThis, name, { configurable: true, writable: true, value }); };
    const sleep = (ms = 25) => new Promise((resolve) => setTimeout(resolve, ms));
    const values = new Map(), elements = new Map(), palette = [], links = [];
    const exports = [];
    let vectorDraws = 0;

    class Element {
        constructor(id = '') { this.id = id; this.dataset = {}; this.style = {}; this.events = {}; this.children = []; this.checked = false; this.value = ''; this.disabled = false; this.clientWidth = 600; this.scrollLeft = 0; this.scrollTop = 0; }
        addEventListener(type, callback) { this.events[type] = callback; }
        async fire(type, event = {}) { return this.events[type]?.({ type, target: this, preventDefault() {}, ...event }); }
        setAttribute(name, value) { this[name] = value; }
        removeAttribute(name) { delete this[name]; }
        append(child) { this.children.push(child); if (child.dataset.color !== undefined) palette.push(child); }
        replaceChildren(...children) { this.children = children; }
        remove() {}
        click() { if (this.download) links.push({ name: this.download, href: this.href }); return this.fire('click'); }
        matches() { return false; }
        scrollIntoView() {}
    }
    class FakeImage {
        set src(value) { this.url = value; this.complete = true; this.naturalWidth = 512; queueMicrotask(() => this.onload?.()); }
    }
    class Pixels {
        constructor(data, width, height) {
            if (typeof data === 'number') { this.width = data; this.height = width; this.data = new Uint8ClampedArray(data * width * 4); }
            else { this.data = data; this.width = width; this.height = height; }
        }
    }
    class Context {
        constructor(canvas) { this.canvas = canvas; this.hasMotif = false; this.paths = []; this.drawnCanvases = []; }
        clearRect() { this.hasMotif = false; this.paths = []; this.drawnCanvases = []; }
        fillRect() {} save() {} restore() {} translate() {} rotate() {} strokeRect() {} setLineDash() {}
        beginPath() { this.path = []; }
        moveTo(x, y) { this.path.push([x, y]); }
        lineTo(x, y) { this.path.push([x, y]); }
        stroke() { this.paths.push(this.path.map((point) => [...point])); }
        drawImage(image) {
            if (image instanceof FakeImage) { this.hasMotif = true; vectorDraws++; }
            else if (image instanceof Canvas) this.drawnCanvases.push(image);
        }
        putImageData(data) { this.output = data; }
        getImageData() {
            const n = this.canvas.width, pixels = new Pixels(n, n);
            if (!this.hasMotif) return pixels;
            const first = Math.round(n / 6), last = Math.round(n * 5 / 6);
            for (let x = first; x <= last; x++) pixels.data[(first * n + x) * 4 + 3] = pixels.data[(last * n + x) * 4 + 3] = 255;
            for (let y = first; y <= last; y++) pixels.data[(y * n + first) * 4 + 3] = pixels.data[(y * n + last) * 4 + 3] = 255;
            return pixels;
        }
    }
    class Canvas extends Element {
        constructor(id) { super(id); this.width = 600; this.height = 600; this.ctx = new Context(this); this.captured = new Set(); }
        getContext() { return this.ctx; }
        getBoundingClientRect() { return { left: 0, top: 0, width: 600, height: 600 }; }
        setPointerCapture(id) { this.captured.add(id); }
        hasPointerCapture(id) { return this.captured.has(id); }
        releasePointerCapture(id) {
            if (this.captured.delete(id)) this.events.lostpointercapture?.({ type: 'lostpointercapture', pointerId: id, clientX: 0, clientY: 0 });
        }
        toBlob(callback) { exports.push({ width: this.width, height: this.height, data: this.ctx.output.data }); callback(new Blob(['png'], { type: 'image/png' })); }
    }

    const ids = ['designerMotifs', 'designer', 'undo', 'redo', 'downloadDesign', 'emptyCanvas', 'stampCount', 'stampSelect', 'selectionName', 'positionLabel', 'rotateStamp', 'frontStamp', 'deleteStamp', 'duplicateStamp', 'colorName', 'drawControls', 'brushControls', 'brushSize', 'toolHint', 'canvasStatus', 'draftStatus', 'finalPreview', 'penWidth', 'palette', 'quickPalette', 'resetDesign', 'zoomIn', 'zoomOut', 'zoomReset', 'panView', 'clothViewport', 'clothWrap'];
    for (const id of ids) elements.set(id, new Element(id));
    elements.set('toolSettings', new Element('toolSettings'));
    const board = new Canvas('designCanvas'); elements.set('designCanvas', board);
    elements.get('penWidth').value = '0.12';
    elements.get('brushSize').value = '1.2';
    elements.get('designerMotifs').textContent = JSON.stringify(Object.fromEntries(['manes', 'mangrove', 'dugong', 'gonggong'].map((id) => [id, { title: id, image: `/assets/motif-${id}.svg` }])));
    const motifButtons = ['manes', 'mangrove', 'dugong', 'gonggong'].map((id) => { const e = new Element(); e.dataset.motif = id; return e; });
    const tools = ['move', 'paint', 'draw', 'brush'].map((tool) => { const e = new Element(); e.dataset.tool = tool; return e; });
    const nudges = ['-0.5,0', '0,-0.5', '0,0.5', '0.5,0'].map((value) => { const e = new Element(); e.dataset.nudge = value; return e; });
    const document = {
        getElementById: (id) => elements.get(id),
        querySelectorAll: (selector) => ({ '[data-motif]': motifButtons, '[data-tool]': tools, '[data-nudge]': nudges, '[data-color]': palette })[selector] || [],
        createElement: (tag) => tag === 'canvas' ? new Canvas() : new Element(),
        addEventListener() {}, body: new Element(),
    };
    const originalSetTimeout = globalThis.setTimeout;
    install('document', document);
    install('window', { matchMedia: () => ({ matches: false }), addEventListener() {} });
    install('Image', FakeImage); install('ImageData', Pixels);
    install('localStorage', { getItem: (key) => values.get(key) || null, setItem: (key, value) => values.set(key, value) });
    install('requestAnimationFrame', (callback) => { queueMicrotask(() => callback(0)); });
    install('setTimeout', (callback, delay) => originalSetTimeout(callback, Math.min(delay, 5)));
    const draft = () => JSON.parse(values.get('rbb-batik-canvas-v1'));
    const settle = () => new Promise((resolve) => originalSetTimeout(resolve, 30));
    const tap = async (x, y) => {
        await board.fire('pointerdown', { pointerId: 1, pointerType: 'touch', clientX: x, clientY: y });
        await board.fire('pointerup', { pointerId: 1, pointerType: 'touch', clientX: x, clientY: y });
        await settle();
    };
    try {
        await import('../../public/js/batik-canvas.js');
        await settle();
        assert.equal(palette.length, 12, 'both mobile and desktop palettes are wired');
        assert.equal(elements.get('designer')['aria-busy'], 'false');
        assert.equal(elements.get('toolSettings').hidden, true);
        await tools[2].click();
        assert.equal(elements.get('toolSettings').hidden, false);
        assert.equal(elements.get('drawControls').hidden, false);
        assert.equal(elements.get('brushControls').hidden, true);
        elements.get('penWidth').value = '0.18';
        await tools[3].click();
        assert.equal(elements.get('toolSettings').hidden, false);
        assert.equal(elements.get('drawControls').hidden, true);
        assert.equal(elements.get('brushControls').hidden, false);
        await tools[0].click();
        assert.equal(elements.get('toolSettings').hidden, true);
        await tools[2].click();
        assert.equal(elements.get('penWidth').value, '0.18', 'switching tools preserves their independent settings');
        elements.get('penWidth').value = '0.12';
        await palette.find((button) => Number(button.dataset.color) === 2).click();
        assert.equal(elements.get('toolSettings').hidden, true, 'bucket fills do not need a size setting');
        await tap(300, 300);
        assert.equal(draft().brushes.length, 1, 'the bucket fills a blank cloth without adding a motif');
        assert.equal(draft().brushes[0].runs.length, 1200);
        await elements.get('undo').click(); await settle();
        assert.equal(draft().brushes.length, 0);
        await elements.get('redo').click(); await settle();
        assert.equal(draft().brushes[0].color, 2);
        await elements.get('resetDesign').click(); await settle();
        await tools[3].click();
        await palette.find((button) => Number(button.dataset.color) === 4).click();
        assert.equal(board.dataset.tool, 'brush', 'changing colors keeps the brush selected');
        assert.equal(elements.get('brushControls').hidden, false);
        let menuPrevented = false;
        await board.fire('contextmenu', { preventDefault() { menuPrevented = true; } });
        assert.equal(menuPrevented, true, 'holding the brush must not open a native menu that interrupts drawing');
        await tap(30, 30);
        assert.equal(draft().brushes.length, 1, 'a blank cloth can be brushed without adding a motif');
        assert.equal(elements.get('downloadDesign').disabled, false);
        assert.equal(elements.get('emptyCanvas').hidden, true);
        await board.fire('pointerdown', { pointerId: 10, pointerType: 'mouse', button: 0, clientX: 150, clientY: 50 });
        await board.fire('pointermove', { pointerId: 10, clientX: 300, clientY: 50 });
        // A browser may relinquish capture before the release reaches the canvas.
        board.captured.delete(10);
        await board.fire('lostpointercapture', { pointerId: 10, clientX: 0, clientY: 0 });
        await board.fire('pointerup', { pointerId: 10, clientX: 300, clientY: 50 });
        await settle();
        assert.equal(draft().brushes.length, 2, 'completed brush samples survive capture loss and are committed once');
        assert.ok(draft().brushes[1].runs.every(([row]) => row > 50), 'capture loss does not paint a diagonal towards synthetic zero coordinates');
        await elements.get('undo').click(); await settle();
        assert.equal(draft().brushes.length, 1, 'the recovered stroke is one undoable edit');
        const initialBrush = draft();
        await board.fire('pointerdown', { pointerId: 8, clientX: 70, clientY: 70 });
        assert.equal(elements.get('undo').disabled, true, 'history cannot change midway through a stroke');
        await board.fire('pointermove', { pointerId: 8, clientX: 170, clientY: 70 });
        await board.fire('pointercancel', { pointerId: 8 }); await settle();
        assert.equal(draft().brushes.length, 2, 'an interrupted stroke keeps the colour already shown on the canvas');
        await elements.get('undo').click(); await settle();
        assert.deepEqual(draft(), initialBrush, 'an interrupted stroke can be undone as a single edit');
        await elements.get('resetDesign').click(); await settle(); assert.equal(draft().brushes.length, 0);
        await elements.get('undo').click(); await settle(); assert.equal(draft().brushes.length, 1);
        await elements.get('redo').click(); await settle(); assert.equal(draft().brushes.length, 0);
        await elements.get('zoomIn').click(); assert.equal(elements.get('zoomReset').textContent, '150%');
        await elements.get('panView').click();
        const startScroll = elements.get('clothViewport').scrollLeft;
        await board.fire('pointerdown', { pointerId: 9, clientX: 100, clientY: 100 });
        await board.fire('pointermove', { pointerId: 9, clientX: 75, clientY: 90 });
        await board.fire('pointerup', { pointerId: 9 });
        assert.equal(elements.get('clothViewport').scrollLeft, startScroll + 25);
        await elements.get('zoomReset').click(); assert.equal(elements.get('zoomReset').textContent, '100%');
        await motifButtons[0].click(); await settle();
        assert.equal(draft().stamps.length, 1);
        assert.equal(elements.get('downloadDesign').disabled, false);
        assert.equal(board.width, 1200, 'the editor retains fine motif details at higher resolution');
        const idleDraws = vectorDraws;
        await elements.get('finalPreview').fire('change'); await settle();
        assert.ok(vectorDraws > idleDraws, 'stationary outlines use smooth vectors, just like dragging');

        await palette.find((button) => Number(button.dataset.color) === 3).click();
        await tap(99, 300);
        assert.equal(draft().paints.length, 0, 'an open area cannot snap across the wax into a closed region');
        assert.equal(draft().brushes.length, 1, 'the bucket fills the connected open fabric beside a motif');
        await elements.get('undo').click(); await settle();
        await tap(100, 300);
        assert.equal(draft().paints.length, 0, 'the wax line itself cannot be coloured');
        assert.equal(draft().brushes.length, 0, 'wax clicks do not fill the open fabric either');
        await tap(300, 300);
        assert.equal(draft().paints.length, 1); assert.equal(draft().paints[0].color, 3);
        await palette.find((button) => Number(button.dataset.color) === 4).click();
        await tap(20, 300);
        await elements.get('downloadDesign').click(); await settle();
        const bucketExport = exports.at(-1);
        const bucketPixel = (x, y) => [...bucketExport.data.slice((y * 1800 + x) * 4, (y * 1800 + x) * 4 + 4)];
        assert.deepEqual(bucketPixel(60, 900), [32, 63, 112, 255], 'PNG includes open-area bucket colour');
        assert.deepEqual(bucketPixel(900, 900), [140, 38, 51, 255], 'the closed motif retains its independent colour');
        assert.deepEqual(bucketPixel(300, 900), [255, 255, 255, 255], 'wax stays white in the PNG');
        await elements.get('undo').click(); await settle();
        assert.equal(draft().brushes.length, 0);
        await tools[0].click(); await tap(300, 300);
        await palette.find((button) => Number(button.dataset.color) === 3).click();
        await nudges[3].click(); await settle();
        assert.equal(draft().stamps[0].x, 5.5);
        await elements.get('undo').click(); await settle(); assert.equal(draft().stamps[0].x, 5);
        await elements.get('redo').click(); await settle(); assert.equal(draft().stamps[0].x, 5.5);

        await tools[0].click();
        await board.fire('pointerdown', { pointerId: 3, pointerType: 'touch', clientX: 300, clientY: 300 });
        await board.fire('pointermove', { pointerId: 3, clientX: 450, clientY: 340 });
        await board.fire('pointerup', { pointerId: 3 }); await settle();
        assert.equal(draft().stamps[0].x, 10, 'touch dragging stops at the cloth edge');
        assert.equal(draft().stamps[0].y, 7);
        await elements.get('undo').click(); await settle();

        await tools[3].click();
        await palette.find((button) => Number(button.dataset.color) === 4).click();
        await board.fire('pointerdown', { pointerId: 7, clientX: 20, clientY: 300 });
        await board.fire('pointermove', { pointerId: 7, clientX: 580, clientY: 300 });
        await board.fire('pointerup', { pointerId: 7, clientX: 580, clientY: 300 }); await settle();
        assert.equal(draft().brushes.length, 1);
        assert.ok(draft().brushes[0].runs.every(([, start, end]) => end <= 200 || start >= 1001), 'crossing the closed motif records paint only on open fabric');
        await tap(300, 300); assert.equal(draft().brushes.length, 1, 'a brush tap inside the motif does nothing');
        await elements.get('downloadDesign').click(); await settle();
        const brushExport = exports.at(-1);
        const exportedPixel = (x, y) => [...brushExport.data.slice((y * 1800 + x) * 4, (y * 1800 + x) * 4 + 4)];
        assert.deepEqual(exportedPixel(60, 900), [32, 63, 112, 255]);
        assert.deepEqual(exportedPixel(900, 900), [140, 38, 51, 255]);
        assert.deepEqual(exportedPixel(300, 900), [255, 255, 255, 255]);
        await palette.find((button) => Number(button.dataset.color) === 0).click(); await tap(20, 300);
        assert.equal(draft().brushes.at(-1).color, 0, 'white remains available as an open-area eraser');
        await elements.get('undo').click(); await settle(); assert.equal(draft().brushes.length, 1);
        await elements.get('undo').click(); await settle(); assert.equal(draft().brushes.length, 0);
        await elements.get('redo').click(); await settle(); assert.equal(draft().brushes.length, 1);
        await elements.get('undo').click(); await settle(); assert.equal(draft().brushes.length, 0);
        exports.length = 0; links.length = 0;

        await elements.get('downloadDesign').click(); await settle();
        assert.equal(links.at(-1).name, 'desain-batik-bintan.png');
        assert.equal(exports[0].width, 1800); assert.equal(exports[0].height, 1800);
        for (let i = 0; i < exports[0].data.length; i += 4) {
            const rgba = [...exports[0].data.slice(i, i + 4)];
            const x = (i / 4) % 1800, y = Math.floor(i / 4 / 1800);
            if (x < 3 || y < 3 || x >= 1797 || y >= 1797) assert.deepEqual(rgba, [170, 170, 170, 255]);
            else assert.ok((rgba[0] === 255 && rgba[1] === 255 && rgba[2] === 255) || (rgba[0] === 140 && rgba[1] === 38 && rgba[2] === 51));
            assert.equal(rgba[3], 255);
        }

        await tools[2].click();
        await board.fire('pointerdown', { pointerId: 2, pointerType: 'touch', clientX: 20, clientY: 20 });
        for (const [x, y] of [[60, 20], [100, 20], [100, 60], [100, 100], [60, 100], [20, 100], [20, 60], [21, 21]]) await board.fire('pointermove', { pointerId: 2, clientX: x, clientY: y });
        await board.fire('pointerup', { pointerId: 2 }); await settle();
        assert.equal(draft().strokes.length, 1);
        assert.deepEqual(draft().strokes[0].points.at(-1), draft().strokes[0].points[0]);

        const originalDrawing = draft();
        for (const terminal of ['pointerup', 'lostpointercapture', 'pointercancel']) {
            await board.fire('pointerdown', { pointerId: 21, pointerType: 'mouse', button: 0, clientX: 200, clientY: 50 });
            await board.fire('pointermove', { pointerId: 21, clientX: 240, clientY: 50 });
            if (terminal === 'lostpointercapture') board.captured.delete(21);
            await board.fire(terminal, { pointerId: 21, clientX: terminal === 'pointerup' ? 280 : 0, clientY: terminal === 'pointerup' ? 50 : 0 });
            await board.fire('lostpointercapture', { pointerId: 21, clientX: 0, clientY: 0 });
            await board.fire('pointerup', { pointerId: 21, clientX: 280, clientY: 50 });
            await settle();
            const stroke = draft().strokes.at(-1);
            assert.equal(draft().strokes.length, 2, `${terminal}: the visible line is saved exactly once`);
            assert.deepEqual(stroke.points[0], [10, 2.5]);
            assert.deepEqual(stroke.points.at(-1), terminal === 'pointerup' ? [14, 2.5] : [12, 2.5], `${terminal}: use the real endpoint, without drawing towards synthetic cancellation coordinates`);
            const renderedPaths = board.ctx.drawnCanvases.flatMap((layer) => layer.ctx.paths);
            assert.ok(renderedPaths.some((path) => JSON.stringify(path) === JSON.stringify(stroke.points.map(([x, y]) => [x * 40, y * 40]))), `${terminal}: the saved line remains in the rendered wax layer after rebuilding`);
            await elements.get('undo').click(); await settle();
            assert.deepEqual(draft(), originalDrawing, `${terminal}: the stroke is one undoable edit`);
            await elements.get('redo').click(); await settle();
            assert.equal(draft().strokes.length, 2);
            await elements.get('undo').click(); await settle();
        }
        await board.fire('pointerdown', { pointerId: 22, pointerType: 'touch', clientX: 200, clientY: 100 });
        await board.fire('pointerup', { pointerId: 22, clientX: 300, clientY: 100 });
        await settle();
        assert.deepEqual(draft().strokes.at(-1).points, [[10, 5], [15, 5]], 'a fast stroke retains its release point even without a pointermove sample');
        await elements.get('undo').click(); await settle();

        await tools[0].click(); await tap(300, 300);
        await elements.get('deleteStamp').click(); await settle();
        assert.equal(draft().stamps.length, 0); assert.equal(draft().paints.length, 0);
        await elements.get('resetDesign').click(); await settle(); assert.equal(draft().strokes.length, 0);
        await elements.get('undo').click(); await settle(); assert.equal(draft().strokes.length, 1);
        await sleep();
    } finally {
        for (const [name, descriptor] of savedGlobals) {
            if (descriptor) Object.defineProperty(globalThis, name, descriptor);
            else delete globalThis[name];
        }
    }
});
