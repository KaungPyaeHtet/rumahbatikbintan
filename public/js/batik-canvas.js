import { CLOTH_CM, STAMP_CM, WORK_SIZE, MAX_BRUSH_RUNS, CLOTH_BORDER, PALETTE, constrainStamp, stampToWorld, worldToStamp, segmentWax, applyOpenBrush, brushFromCoverage, rasteriseOpenBrushes, fillOpenArea, labelAt, anchorPoint, interiorPaint, resolvePaints, composePixels, addClothBorder, normaliseScene } from './batik-canvas-core.js';
import { connectMotifEntry } from './batik-canvas-entry.js';
import { enhanceDesignerSelects } from './designer-selects.js';

const t = (source, parameters = {}) => globalThis.siteTranslate ? globalThis.siteTranslate(source, parameters) : source.replace(/:([A-Za-z0-9_]+)/g, (match, key) => parameters[key] ?? match);

const $ = (id) => document.getElementById(id);
const designerSelects = enhanceDesignerSelects([...document.querySelectorAll('.designer-select')]);
const motifs = JSON.parse($('designerMotifs').textContent);
const canvas = $('designCanvas');
canvas.width = WORK_SIZE; canvas.height = WORK_SIZE;
const context = canvas.getContext('2d');
const workingWax = createCanvas(WORK_SIZE);
const brushLayer = createCanvas(WORK_SIZE);
let brushPixels = new ImageData(WORK_SIZE, WORK_SIZE);
const storageKey = 'rbb-batik-canvas-v1';
const clone = (value) => JSON.parse(JSON.stringify(value));
const empty = () => ({ stamps: [], strokes: [], paints: [], brushes: [] });
const imageCache = new Map();
const history = [], future = [];
let scene = empty(), selectedId = null, tool = 'move', color = 1;
let analysis = null, poses = [], layers = [];
let busy = false, exporting = false, gesture = null, scheduled = false, generation = 0, saveTimer;
let zoom = 1;
let stabiliseDraft = true;
let worker = null, requestId = 0;
const requests = new Map();

try {
    worker = new Worker(new URL('./batik-canvas-worker.js', import.meta.url), { type: 'module' });
    worker.onmessage = ({ data }) => {
        const request = requests.get(data.id);
        if (!request) return;
        requests.delete(data.id);
        if (data.error) request.reject(new Error(data.error));
        else request.resolve(data.result);
    };
    worker.onerror = () => {
        worker?.terminate(); worker = null;
        for (const request of requests.values()) request.reject(new Error('Worker unavailable.'));
        requests.clear();
    };
} catch { /* Older browsers use the same bounded algorithm on the main thread. */ }

function notify(message) { $('canvasStatus').textContent = t(message); }
function selected() { return scene.stamps.find((stamp) => stamp.id === selectedId); }
function createCanvas(width, height = width) {
    const result = document.createElement('canvas'); result.width = width; result.height = height; return result;
}

function loadImage(id) {
    if (!imageCache.has(id)) {
        const image = new Image();
        const ready = new Promise((resolve, reject) => {
            image.onload = () => resolve(image);
            image.onerror = () => { imageCache.delete(id); reject(new Error(t('Foto motif belum dapat dimuat. Ketuk motif lagi untuk mencoba.'))); };
        });
        image.src = motifs[id].image;
        imageCache.set(id, { image, ready });
    }
    return imageCache.get(id).ready;
}

function drawVectorWax(ctx, size, state, liveStroke = null) {
    const unit = size / CLOTH_CM;
    for (const stamp of state.stamps) {
        const image = imageCache.get(stamp.motif)?.image;
        if (!image?.complete || !image.naturalWidth) continue;
        ctx.save();
        ctx.translate((stamp.x + STAMP_CM / 2) * unit, (stamp.y + STAMP_CM / 2) * unit);
        ctx.rotate(stamp.rotation * Math.PI / 180);
        ctx.drawImage(image, -STAMP_CM / 2 * unit, -STAMP_CM / 2 * unit, STAMP_CM * unit, STAMP_CM * unit);
        ctx.restore();
    }
    ctx.strokeStyle = '#7b4b2a'; ctx.lineCap = 'round'; ctx.lineJoin = 'round';
    for (const stroke of liveStroke ? [...state.strokes, liveStroke] : state.strokes) {
        if (stroke.points.length < 2) continue;
        ctx.lineWidth = stroke.width * unit; ctx.beginPath();
        stroke.points.forEach(([x, y], index) => index ? ctx.lineTo(x * unit, y * unit) : ctx.moveTo(x * unit, y * unit));
        ctx.stroke();
    }
}

async function analyse(state, size) {
    await Promise.all([...new Set(state.stamps.map((stamp) => stamp.motif))].map(loadImage));
    const raster = createCanvas(size);
    const ctx = raster.getContext('2d', { willReadFrequently: true });
    drawVectorWax(ctx, size, state);
    const rgba = ctx.getImageData(0, 0, size, size).data;
    const alpha = new Uint8Array(size * size);
    for (let i = 0; i < alpha.length; i++) alpha[i] = rgba[i * 4 + 3];
    if (worker) {
        try {
            // Keep a fallback copy only if the worker fails before accepting its message.
            return await new Promise((resolve, reject) => {
                const id = ++requestId;
                requests.set(id, { resolve, reject });
                worker.postMessage({ id, alpha, width: size, height: size });
            });
        } catch { /* Fall back without changing the saved design. */ }
    }
    await new Promise(requestAnimationFrame);
    return segmentWax(alpha, size, size);
}

function refreshLayers() {
    if (!analysis) return;
    const fills = resolvePaints(analysis, scene.stamps, scene.paints);
    const groups = new Map();
    for (const region of analysis.regions) {
        const fill = fills.get(region.id);
        if (!fill?.color) continue;
        let group = groups.get(fill.owner);
        if (!group) {
            group = { owner: fill.owner, minX: analysis.width, minY: analysis.height, maxX: 0, maxY: 0 };
            groups.set(fill.owner, group);
        }
        group.minX = Math.min(group.minX, region.minX); group.minY = Math.min(group.minY, region.minY);
        group.maxX = Math.max(group.maxX, region.maxX); group.maxY = Math.max(group.maxY, region.maxY);
    }
    for (const group of groups.values()) {
        group.canvas = createCanvas(group.maxX - group.minX + 1, group.maxY - group.minY + 1);
        group.pixels = new ImageData(group.canvas.width, group.canvas.height);
        group.pose = poses.find((stamp) => stamp.id === group.owner);
    }
    for (let index = 0; index < analysis.labels.length; index++) {
        const fill = fills.get(analysis.labels[index]);
        if (!fill?.color) continue;
        const group = groups.get(fill.owner);
        const x = index % analysis.width, y = Math.floor(index / analysis.width);
        const offset = ((y - group.minY) * group.canvas.width + x - group.minX) * 4;
        const rgb = PALETTE[fill.color].rgb;
        group.pixels.data[offset] = rgb[0]; group.pixels.data[offset + 1] = rgb[1]; group.pixels.data[offset + 2] = rgb[2]; group.pixels.data[offset + 3] = 255;
    }
    layers = [...groups.values()];
    for (const group of layers) {
        group.canvas.getContext('2d').putImageData(group.pixels, 0, 0);
        delete group.pixels;
    }
}

function refreshBrushLayer() {
    brushPixels = new ImageData(WORK_SIZE, WORK_SIZE);
    if (analysis && scene.brushes.length) {
        const colors = rasteriseOpenBrushes(analysis, scene.brushes);
        for (let i = 0; i < colors.length; i++) {
            if (!colors[i]) continue;
            const rgb = PALETTE[colors[i] - 1].rgb;
            brushPixels.data[i * 4] = rgb[0]; brushPixels.data[i * 4 + 1] = rgb[1]; brushPixels.data[i * 4 + 2] = rgb[2]; brushPixels.data[i * 4 + 3] = 255;
        }
    }
    brushLayer.getContext('2d').putImageData(brushPixels, 0, 0);
}

function brushTo(point, action = gesture) {
    const bounds = applyOpenBrush(analysis, action.coverage, action.last, point, action.width);
    action.last = point;
    if (!bounds.changed) return;
    action.changed += bounds.changed;
    const rgb = PALETTE[action.color].rgb;
    for (let y = bounds.minY; y <= bounds.maxY; y++) for (let x = bounds.minX; x <= bounds.maxX; x++) {
        const i = y * WORK_SIZE + x;
        if (!action.coverage[i]) continue;
        brushPixels.data[i * 4] = rgb[0]; brushPixels.data[i * 4 + 1] = rgb[1]; brushPixels.data[i * 4 + 2] = rgb[2]; brushPixels.data[i * 4 + 3] = 255;
    }
    brushLayer.getContext('2d').putImageData(brushPixels, 0, 0, bounds.minX, bounds.minY, bounds.maxX - bounds.minX + 1, bounds.maxY - bounds.minY + 1);
}

function render() {
    scheduled = false;
    context.clearRect(0, 0, WORK_SIZE, WORK_SIZE);
    context.fillStyle = '#fff'; context.fillRect(0, 0, WORK_SIZE, WORK_SIZE);
    context.drawImage(brushLayer, 0, 0);
    const unit = WORK_SIZE / CLOTH_CM;
    const uiScale = WORK_SIZE / 600;
    for (const group of layers) {
        const current = scene.stamps.find((stamp) => stamp.id === group.owner);
        if (group.owner && !current) continue;
        context.save();
        if (current && group.pose) {
            context.translate((current.x + STAMP_CM / 2) * unit, (current.y + STAMP_CM / 2) * unit);
            context.rotate((current.rotation - group.pose.rotation) * Math.PI / 180);
            context.translate(-(group.pose.x + STAMP_CM / 2) * unit, -(group.pose.y + STAMP_CM / 2) * unit);
        }
        context.drawImage(group.canvas, group.minX, group.minY);
        context.restore();
    }
    const wax = workingWax;
    const ctx = wax.getContext('2d');
    ctx.globalCompositeOperation = 'source-over'; ctx.clearRect(0, 0, WORK_SIZE, WORK_SIZE);
    // Keep the same antialiased SVG outline during dragging and at rest.
    // The binary mask is only for detecting regions, never for drawing wax.
    drawVectorWax(ctx, WORK_SIZE, scene, gesture?.kind === 'draw' ? gesture.stroke : null);
    ctx.globalCompositeOperation = 'source-in';
    ctx.fillStyle = $('finalPreview').checked ? '#fff' : '#7b4b2a';
    ctx.fillRect(0, 0, WORK_SIZE, WORK_SIZE);
    context.drawImage(wax, 0, 0);

    if ($('finalPreview').checked) {
        context.save(); context.strokeStyle = CLOTH_BORDER.hex; context.lineWidth = uiScale;
        context.strokeRect(uiScale / 2, uiScale / 2, WORK_SIZE - uiScale, WORK_SIZE - uiScale); context.restore();
    }

    const stamp = selected();
    if (stamp && !$('finalPreview').checked && tool === 'move') {
        context.save(); context.strokeStyle = '#a85710'; context.lineWidth = 1.7 * uiScale; context.setLineDash([7 * uiScale, 5 * uiScale]);
        context.strokeRect(stamp.x * unit, stamp.y * unit, STAMP_CM * unit, STAMP_CM * unit);
        context.setLineDash([]); context.fillStyle = '#a85710';
        for (const [dx, dy] of [[0, 0], [STAMP_CM, 0], [0, STAMP_CM], [STAMP_CM, STAMP_CM]]) context.fillRect((stamp.x + dx) * unit - 3 * uiScale, (stamp.y + dy) * unit - 3 * uiScale, 6 * uiScale, 6 * uiScale);
        context.restore();
    }
}

function requestRender() { if (!scheduled) { scheduled = true; requestAnimationFrame(render); } }

function syncUI() {
    const stamp = selected();
    const populated = scene.stamps.length > 0 || scene.strokes.length > 0 || scene.brushes.length > 0;
    $('emptyCanvas').hidden = populated || gesture?.kind === 'brush';
    $('undo').disabled = !history.length || !!gesture; $('redo').disabled = !future.length || !!gesture;
    $('downloadDesign').disabled = !populated || busy || exporting || !!gesture;
    $('downloadDesign').textContent = exporting ? t('Menyiapkan PNG…') : t('↓ Unduh Desain PNG');
    $('stampCount').textContent = t(":count cap", { count: scene.stamps.length });
    const placeholder = document.createElement('option'); placeholder.value = ''; placeholder.textContent = t('Pilih cap');
    const options = scene.stamps.map((item, index) => {
        const option = document.createElement('option'); option.value = item.id; option.translate = false; option.textContent = `${index + 1}. ${motifs[item.motif].title}`; return option;
    });
    $('stampSelect').replaceChildren(placeholder, ...options);
    $('stampSelect').value = stamp?.id || ''; $('stampSelect').disabled = !scene.stamps.length || !!gesture;
    $('selectionName').textContent = stamp ? `${motifs[stamp.motif].title} · 20 × 20 cm` : t('Belum ada cap terpilih.');
    $('positionLabel').textContent = stamp ? t("Posisi: :x cm, :y cm", { x: stamp.x.toFixed(1), y: stamp.y.toFixed(1) }) : t('Geser dengan jari atau tombol arah.');
    for (const id of ['rotateStamp', 'frontStamp', 'deleteStamp']) $(id).disabled = !stamp || !!gesture;
    $('duplicateStamp').disabled = !stamp || scene.stamps.length >= 12 || !!gesture;
    document.querySelectorAll('[data-nudge]').forEach((button) => { button.disabled = !stamp || !!gesture; });
    document.querySelectorAll('[data-color]').forEach((button) => button.setAttribute('aria-pressed', String(Number(button.dataset.color) === color)));
    document.querySelectorAll('[data-tool]').forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.tool === tool)));
    $('colorName').textContent = t(PALETTE[color].name);
    $('toolSettings').hidden = tool !== 'brush' && tool !== 'draw';
    $('drawControls').hidden = tool !== 'draw';
    $('brushControls').hidden = tool !== 'brush';
    $('brushSize').disabled = !!gesture;
    $('penWidth').disabled = !!gesture;
    designerSelects.sync();
    $('zoomReset').textContent = `${Math.round(zoom * 100)}%`;
    $('zoomOut').disabled = zoom === 1; $('zoomIn').disabled = zoom === 3;
    $('panView').disabled = zoom === 1; $('panView').setAttribute('aria-pressed', String(tool === 'pan'));
    canvas.dataset.tool = tool;
    $('designer').setAttribute('aria-busy', String(busy));
    $('toolHint').textContent = tool === 'pan' ? t('Seret tampilan untuk melihat bagian kain yang diperbesar.')
        : tool === 'paint' ? t(":colour: ketuk bidang tertutup atau area terbuka. Semua kain yang terhubung akan terisi; garis pembatas tetap dilindungi.", { colour: t(PALETTE[color].name) })
        : tool === 'brush' ? t(":colour: sapukan kuas pada area terbuka. Garis pembatas dan bidang tertutup tetap dilindungi.", { colour: t(PALETTE[color].name) })
        : tool === 'draw' ? t('Gunakan Wax line untuk menggambar dengan jari. Sambungkan kembali ujungnya untuk membentuk bidang.')
            : t('Seret cap untuk mengatur posisi. Ukuran cap tetap 20 × 20 cm.');
}

function save() {
    clearTimeout(saveTimer);
    saveTimer = setTimeout(() => {
        try { localStorage.setItem(storageKey, JSON.stringify(scene)); $('draftStatus').textContent = t('Tersimpan di perangkat ini'); }
        catch { $('draftStatus').textContent = t('Unduh untuk menyimpan desain'); }
    }, 350);
}

function remember(before = scene) {
    history.push(JSON.stringify(before));
    while (history.length > 1 && (history.length > 30 || history.reduce((size, entry) => size + entry.length, 0) > 2000000)) history.shift();
    future.length = 0;
}

async function rebuild() {
    const version = ++generation;
    const snapshot = clone(scene);
    busy = true; syncUI(); requestRender(); notify(t('Mengenali bidang…'));
    try {
        const result = await analyse(snapshot, WORK_SIZE);
        if (version !== generation) return;
        analysis = result; poses = snapshot.stamps;
        if (stabiliseDraft) {
            scene.paints = scene.paints.map((paint) => interiorPaint(result, scene.stamps, paint));
            stabiliseDraft = false;
        }
        refreshLayers(); refreshBrushLayer(); busy = false; syncUI(); requestRender();
        notify(result.regions.length ? t(":count bidang tertutup dan area terbuka siap diwarnai.", { count: result.regions.length }) : t('Pilih warna, lalu ketuk kain untuk mengisi area terbuka.'));
    } catch (error) {
        if (version !== generation) return;
        busy = false; analysis = null; layers = []; refreshBrushLayer(); syncUI(); requestRender(); notify(error.message);
    }
}

function commit(change, topology = true) {
    if (gesture) return;
    remember(); change(); syncUI(); save();
    if (topology) rebuild();
    else { refreshLayers(); refreshBrushLayer(); syncUI(); requestRender(); }
}

function chooseTool(value) { if (gesture) return; tool = value; syncUI(); requestRender(); }
function stampAt(point) {
    return [...scene.stamps].reverse().find((stamp) => {
        const local = worldToStamp(stamp, point.x, point.y);
        return local.x >= 0 && local.y >= 0 && local.x <= 1 && local.y <= 1;
    });
}

function paintAt(point) {
    if (busy || !analysis) { notify(t('Tunggu sebentar, bidang sedang disiapkan.')); return; }
    const region = labelAt(analysis, point);
    if (!region) {
        try {
            const brushes = fillOpenArea(analysis, scene.brushes, point, color);
            if (!brushes) { notify(t('Ketuk kain, bukan garis pembatas.')); return; }
            commit(() => { scene.brushes = brushes; selectedId = null; }, false);
            notify(color === 0 ? t('Warna pada area terbuka dihapus.') : t("Area terbuka yang terhubung diwarnai :colour.", { colour: t(PALETTE[color].name).toLowerCase() }));
        } catch (error) { notify(error.message); }
        return;
    }
    const owner = stampAt(point);
    const anchor = interiorPaint(analysis, scene.stamps, { ...(owner ? { stampId: owner.id, ...worldToStamp(owner, point.x, point.y) } : { stampId: null, ...point }), color });
    commit(() => {
        scene.paints = scene.paints.filter((paint) => {
            const oldPoint = anchorPoint(paint, scene.stamps);
            return !oldPoint || labelAt(analysis, oldPoint) !== region;
        });
        scene.paints.push(anchor);
        if (scene.paints.length > 3000) scene.paints.shift();
        selectedId = owner?.id || null;
    }, false);
    notify(t("Bidang diwarnai :colour.", { colour: t(PALETTE[color].name).toLowerCase() }));
}

function eventPoint(event) {
    const rect = canvas.getBoundingClientRect();
    return { x: Math.max(0, Math.min(CLOTH_CM, (event.clientX - rect.left) / rect.width * CLOTH_CM)), y: Math.max(0, Math.min(CLOTH_CM, (event.clientY - rect.top) / rect.height * CLOTH_CM)) };
}

function appendDrawPoint(action, point) {
    const points = action.stroke.points, last = points[points.length - 1];
    if (points.length < action.maxPoints && Math.hypot(point.x - last[0], point.y - last[1]) > 0.035) points.push([point.x, point.y]);
}

// A long press belongs to the drawing gesture, rather than the browser's menu.
canvas.addEventListener('contextmenu', (event) => event.preventDefault());
canvas.addEventListener('dragstart', (event) => event.preventDefault());

canvas.addEventListener('pointerdown', (event) => {
    if (gesture || (event.pointerType === 'mouse' && event.button !== 0)) return;
    if (tool === 'brush' && (busy || !analysis)) { notify(t('Tunggu sebentar, area terbuka sedang disiapkan.')); return; }
    event.preventDefault();
    const point = eventPoint(event);
    canvas.setPointerCapture(event.pointerId);
    if (tool === 'pan') {
        gesture = { kind: 'pan', pointer: event.pointerId, x: event.clientX, y: event.clientY, left: $('clothViewport').scrollLeft, top: $('clothViewport').scrollTop };
    } else if (tool === 'move') {
        const stamp = stampAt(point); selectedId = stamp?.id || null;
        gesture = { kind: 'move', pointer: event.pointerId, point, before: clone(scene), stampId: selectedId, origin: stamp ? { x: stamp.x, y: stamp.y } : null };
    } else if (tool === 'brush') {
        if (scene.brushes.length >= 200 || scene.brushes.reduce((count, brush) => count + brush.runs.length, 0) >= MAX_BRUSH_RUNS) {
            notify(t('Batas sapuan kuas tercapai. Urungkan atau mulai desain baru.')); canvas.releasePointerCapture(event.pointerId); return;
        }
        gesture = { kind: 'brush', pointer: event.pointerId, last: point, color, width: Number($('brushSize').value) || 0.6, coverage: new Uint8Array(WORK_SIZE * WORK_SIZE), changed: 0 };
        brushTo(point);
    } else if (tool === 'draw') {
        const used = scene.strokes.reduce((count, stroke) => count + stroke.points.length, 0);
        if (scene.strokes.length >= 100 || used >= 19998) { notify(t('Batas garis tercapai. Urungkan atau mulai desain baru.')); canvas.releasePointerCapture(event.pointerId); return; }
        gesture = { kind: 'draw', pointer: event.pointerId, maxPoints: Math.min(1199, 19999 - used), stroke: { width: Number($('penWidth').value), points: [[point.x, point.y]] } };
    } else gesture = { kind: 'paint', pointer: event.pointerId, point, end: point };
    syncUI(); requestRender();
});

canvas.addEventListener('pointermove', (event) => {
    if (!gesture || gesture.pointer !== event.pointerId) return;
    if (gesture.kind === 'pan') {
        $('clothViewport').scrollLeft = gesture.left + gesture.x - event.clientX;
        $('clothViewport').scrollTop = gesture.top + gesture.y - event.clientY;
        return;
    }
    const point = eventPoint(event);
    if (gesture.kind === 'move' && gesture.stampId) {
        const index = scene.stamps.findIndex((stamp) => stamp.id === gesture.stampId);
        scene.stamps[index] = constrainStamp({ ...scene.stamps[index], x: gesture.origin.x + point.x - gesture.point.x, y: gesture.origin.y + point.y - gesture.point.y });
    } else if (gesture.kind === 'brush') {
        brushTo(point);
    } else if (gesture.kind === 'draw') {
        appendDrawPoint(gesture, point);
    } else gesture.end = point;
    requestRender();
});

function endGesture(event, cancelled = false) {
    if (!gesture || gesture.pointer !== event.pointerId) return;
    if (!cancelled && event.type === 'pointerup' && gesture.kind === 'brush' && Number.isFinite(event.clientX) && Number.isFinite(event.clientY)) brushTo(eventPoint(event));
    if (!cancelled && event.type === 'pointerup' && gesture.kind === 'draw' && Number.isFinite(event.clientX) && Number.isFinite(event.clientY)) appendDrawPoint(gesture, eventPoint(event));
    if (!cancelled && event.type === 'pointerup' && gesture.kind === 'paint' && Number.isFinite(event.clientX) && Number.isFinite(event.clientY)) gesture.end = eventPoint(event);
    const action = gesture; gesture = null;
    if (canvas.hasPointerCapture(event.pointerId)) canvas.releasePointerCapture(event.pointerId);
    // Keep visible brush and wax strokes even if the browser interrupts capture.
    if (cancelled && action.kind !== 'brush' && action.kind !== 'draw') {
        if (action.kind === 'move') scene = action.before;
        syncUI(); requestRender(); return;
    }
    if (action.kind === 'move') {
        if (JSON.stringify(action.before.stamps) !== JSON.stringify(scene.stamps)) { remember(action.before); save(); rebuild(); }
    } else if (action.kind === 'brush') {
        if (action.changed) {
            const brush = brushFromCoverage(action.coverage, WORK_SIZE, WORK_SIZE, action.color);
            const used = scene.brushes.reduce((count, item) => count + item.runs.length, 0);
            if (used + brush.runs.length > MAX_BRUSH_RUNS) {
                refreshBrushLayer(); notify(t('Batas sapuan kuas tercapai. Urungkan atau mulai desain baru.'));
            } else {
                commit(() => scene.brushes.push(brush), false);
                notify(action.color === 0 ? t('Warna kuas pada area terbuka dihapus.') : t("Area terbuka diwarnai :colour.", { colour: t(PALETTE[action.color].name).toLowerCase() }));
            }
        } else notify(t('Kuas hanya dapat mewarnai area terbuka, di luar garis pembatas dan bidang tertutup.'));
    } else if (action.kind === 'draw' && action.stroke.points.length > 1) {
        const points = action.stroke.points, first = points[0], last = points[points.length - 1];
        if (!cancelled && points.length > 5 && Math.hypot(first[0] - last[0], first[1] - last[1]) < 0.6) points.push([...first]);
        commit(() => scene.strokes.push(action.stroke));
    } else if (action.kind === 'paint' && Math.hypot(action.end.x - action.point.x, action.end.y - action.point.y) < 0.5) paintAt(action.point);
    syncUI(); requestRender();
}
canvas.addEventListener('pointerup', (event) => endGesture(event));
canvas.addEventListener('pointercancel', (event) => endGesture(event, true));
// Capture-loss events keep sampled strokes but have no reliable endpoint.
canvas.addEventListener('lostpointercapture', (event) => endGesture(event, true));

function undo(redo = false) {
    const source = redo ? future : history, destination = redo ? history : future;
    if (!source.length || gesture) return;
    destination.push(JSON.stringify(scene)); scene = JSON.parse(source.pop()); selectedId = null;
    save(); rebuild();
}

function nudge(dx, dy) {
    const stamp = selected(); if (!stamp) return;
    const next = constrainStamp({ ...stamp, x: stamp.x + dx, y: stamp.y + dy });
    if (next.x === stamp.x && next.y === stamp.y) return;
    commit(() => Object.assign(stamp, next));
}

function addMotif(motif, scroll = false) {
    if (gesture) return false;
    if (!Object.hasOwn(motifs, motif)) return false;
    if (scene.stamps.length >= 12) { notify(t('Maksimal 12 cap dalam satu desain.')); return false; }
    const offset = scene.stamps.length % 4 * 0.5;
    const stamp = { id: `cap-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`, motif, x: 5 + offset, y: 5 + offset, rotation: 0 };
    commit(() => { scene.stamps.push(stamp); selectedId = stamp.id; tool = 'move'; });
    if (scroll && window.matchMedia('(max-width:700px)').matches) $('designer').scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion:reduce)').matches ? 'instant' : 'smooth', block: 'start' });
    return true;
}

document.querySelectorAll('[data-motif]').forEach((button) => {
    button.disabled = false;
    button.addEventListener('click', () => addMotif(button.dataset.motif, true));
});
document.querySelectorAll('[data-tool]').forEach((button) => button.addEventListener('click', () => chooseTool(button.dataset.tool)));
document.querySelectorAll('[data-nudge]').forEach((button) => button.addEventListener('click', () => nudge(...button.dataset.nudge.split(',').map(Number))));
for (const target of [$('palette'), $('quickPalette')]) for (const [index, entry] of PALETTE.entries()) {
    const button = document.createElement('button');
    button.type = 'button'; button.dataset.color = index; button.style.background = entry.hex;
    button.setAttribute('aria-label', t(entry.name)); button.title = t(entry.name);
    button.addEventListener('click', () => { if (gesture) return; color = index; chooseTool(tool === 'brush' ? 'brush' : 'paint'); });
    target.append(button);
}
$('undo').addEventListener('click', () => undo()); $('redo').addEventListener('click', () => undo(true));
$('finalPreview').addEventListener('change', requestRender);
function setZoom(next) {
    const viewport = $('clothViewport');
    const width = viewport.clientWidth;
    const cx = (viewport.scrollLeft + width / 2) / (width * zoom);
    const cy = (viewport.scrollTop + width / 2) / (width * zoom);
    zoom = Math.max(1, Math.min(3, next));
    $('clothWrap').style.width = `${zoom * 100}%`;
    viewport.scrollLeft = cx * width * zoom - width / 2;
    viewport.scrollTop = cy * width * zoom - width / 2;
    if (zoom === 1 && tool === 'pan') tool = 'move';
    syncUI(); requestRender();
}
$('zoomIn').addEventListener('click', () => setZoom(zoom + 0.5));
$('zoomOut').addEventListener('click', () => setZoom(zoom - 0.5));
$('zoomReset').addEventListener('click', () => setZoom(1));
$('panView').addEventListener('click', () => chooseTool(tool === 'pan' ? 'move' : 'pan'));
$('stampSelect').addEventListener('change', () => { selectedId = $('stampSelect').value || null; chooseTool('move'); });
$('rotateStamp').addEventListener('click', () => { const stamp = selected(); if (stamp) commit(() => { stamp.rotation = (stamp.rotation + 90) % 360; }); });
$('frontStamp').addEventListener('click', () => { const stamp = selected(); if (stamp && scene.stamps.at(-1) !== stamp) commit(() => { scene.stamps = scene.stamps.filter((item) => item.id !== stamp.id); scene.stamps.push(stamp); }); });
$('deleteStamp').addEventListener('click', () => {
    const stamp = selected(); if (!stamp) return;
    commit(() => { scene.stamps = scene.stamps.filter((item) => item.id !== stamp.id); scene.paints = scene.paints.filter((paint) => paint.stampId !== stamp.id); selectedId = null; });
});
$('duplicateStamp').addEventListener('click', () => {
    const stamp = selected(); if (!stamp || scene.stamps.length >= 12) return;
    const duplicate = constrainStamp({ ...stamp, id: `cap-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`, x: stamp.x + (stamp.x < 9 ? 0.6 : -0.6), y: stamp.y + (stamp.y < 9 ? 0.6 : -0.6) });
    commit(() => { scene.stamps.push(duplicate); scene.paints.push(...scene.paints.filter((paint) => paint.stampId === stamp.id).map((paint) => ({ ...paint, stampId: duplicate.id }))); selectedId = duplicate.id; });
});
$('resetDesign').addEventListener('click', () => {
    if (gesture || (!scene.stamps.length && !scene.strokes.length && !scene.brushes.length)) return;
    commit(() => { scene = empty(); selectedId = null; });
});

document.addEventListener('keydown', (event) => {
    if (event.target.matches('input,select,textarea') || gesture) return;
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'z') { event.preventDefault(); undo(event.shiftKey); }
    if (event.target !== canvas) return;
    const moves = { ArrowLeft: [-0.5, 0], ArrowRight: [0.5, 0], ArrowUp: [0, -0.5], ArrowDown: [0, 0.5] };
    if (moves[event.key]) { event.preventDefault(); nudge(...moves[event.key]); }
    if (event.key === 'Delete' || event.key === 'Backspace') { event.preventDefault(); $('deleteStamp').click(); }
});

$('downloadDesign').addEventListener('click', async () => {
    if (exporting || busy || gesture) return;
    exporting = true; syncUI(); notify(t('Menyiapkan gambar hasil akhir…'));
    const snapshot = clone(scene);
    try {
        const result = await analyse(snapshot, 1800);
        const output = createCanvas(result.width, result.height);
        const pixels = addClothBorder(composePixels(result, resolvePaints(result, snapshot.stamps, snapshot.paints), true, snapshot.brushes), result.width, result.height);
        output.getContext('2d').putImageData(new ImageData(pixels, result.width, result.height), 0, 0);
        const blob = await new Promise((resolve) => output.toBlob(resolve, 'image/png'));
        if (!blob) throw new Error(t('Gambar belum dapat diunduh. Silakan coba lagi.'));
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a'); link.href = url; link.download = 'desain-batik-bintan.png';
        document.body.append(link); link.click(); link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 60000);
        notify(t('PNG hasil akhir siap. Garis pembatas menjadi kain putih.'));
    } catch (error) { notify(error.message); }
    finally { exporting = false; syncUI(); }
});

try { scene = normaliseScene(JSON.parse(localStorage.getItem(storageKey)), Object.keys(motifs)); }
catch { $('draftStatus').textContent = t('Unduh untuk menyimpan desain'); }
const seededFromLink = connectMotifEntry({ motifs, getScene: () => scene, addMotif });
if (!seededFromLink) { syncUI(); rebuild(); }
window.addEventListener('pagehide', () => {
    try { localStorage.setItem(storageKey, JSON.stringify(scene)); } catch { /* Downloads remain available. */ }
});
