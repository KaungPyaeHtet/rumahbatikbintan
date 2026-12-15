export const CLOTH_CM = 30;
export const STAMP_CM = 20;
export const WORK_SIZE = 1200;
export const MAX_BRUSH_RUNS = 60000;
const MASK_REFERENCE_SIZE = 600;
export const CLOTH_BORDER = { hex: '#aaaaaa', rgb: [170, 170, 170] };
export const PALETTE = [
    { name: 'Kain putih', hex: '#ffffff', rgb: [255, 255, 255] },
    { name: 'Hijau tua', hex: '#24563c', rgb: [36, 86, 60] },
    { name: 'Kuning tua', hex: '#b58a16', rgb: [181, 138, 22] },
    { name: 'Merah tua', hex: '#8c2633', rgb: [140, 38, 51] },
    { name: 'Biru tua', hex: '#203f70', rgb: [32, 63, 112] },
    { name: 'Hitam', hex: '#171717', rgb: [23, 23, 23] },
];

const clamp = (value, min, max) => Math.max(min, Math.min(max, value));

export function constrainStamp(stamp) {
    // Whole mask pixels keep SVG rasterisation identical after translation.
    const position = (value) => Math.round(clamp(Number(value) || 0, 0, CLOTH_CM - STAMP_CM) / CLOTH_CM * WORK_SIZE) / WORK_SIZE * CLOTH_CM;
    return {
        ...stamp,
        x: position(stamp.x),
        y: position(stamp.y),
        rotation: ((Math.round((Number.isFinite(Number(stamp.rotation)) ? Number(stamp.rotation) : 0) / 90) * 90) % 360 + 360) % 360,
    };
}

export function stampToWorld(stamp, x, y) {
    const angle = stamp.rotation * Math.PI / 180;
    const dx = (x - 0.5) * STAMP_CM;
    const dy = (y - 0.5) * STAMP_CM;
    return {
        x: stamp.x + STAMP_CM / 2 + Math.cos(angle) * dx - Math.sin(angle) * dy,
        y: stamp.y + STAMP_CM / 2 + Math.sin(angle) * dx + Math.cos(angle) * dy,
    };
}

export function worldToStamp(stamp, x, y) {
    const angle = -stamp.rotation * Math.PI / 180;
    const dx = x - stamp.x - STAMP_CM / 2;
    const dy = y - stamp.y - STAMP_CM / 2;
    return {
        x: 0.5 + (Math.cos(angle) * dx - Math.sin(angle) * dy) / STAMP_CM,
        y: 0.5 + (Math.sin(angle) * dx + Math.cos(angle) * dy) / STAMP_CM,
    };
}

export function segmentWax(alpha, width, height, options = {}) {
    if (alpha.length !== width * height) throw new Error('Invalid wax mask dimensions.');
    const minArea = options.minArea ?? Math.max(8, Math.round(width * height / MASK_REFERENCE_SIZE ** 2 * 4));
    // Only visible wax forms a boundary. Never close a gap in a hidden mask.
    const wax = Uint8Array.from(alpha, (value) => Number(value >= 40));
    const open = new Uint8Array(width * height);
    const queue = new Uint32Array(width * height);

    const unseen = 0xffffffff;
    const labels = new Uint32Array(width * height);
    for (let i = 0; i < labels.length; i++) labels[i] = wax[i] ? 0 : unseen;
    const regions = [];
    for (let start = 0; start < labels.length; start++) {
        if (labels[start] !== unseen) continue;
        const id = regions.length + 1;
        let head = 0;
        let tail = 1;
        let edge = false;
        let minX = width, minY = height, maxX = 0, maxY = 0;
        queue[0] = start;
        labels[start] = id;
        while (head < tail) {
            const index = queue[head++];
            const x = index % width;
            const y = Math.floor(index / width);
            minX = Math.min(minX, x); maxX = Math.max(maxX, x);
            minY = Math.min(minY, y); maxY = Math.max(maxY, y);
            if (!x || !y || x === width - 1 || y === height - 1) edge = true;
            if (x && labels[index - 1] === unseen) { labels[index - 1] = id; queue[tail++] = index - 1; }
            if (x < width - 1 && labels[index + 1] === unseen) { labels[index + 1] = id; queue[tail++] = index + 1; }
            if (y && labels[index - width] === unseen) { labels[index - width] = id; queue[tail++] = index - width; }
            if (y < height - 1 && labels[index + width] === unseen) { labels[index + width] = id; queue[tail++] = index + width; }
            // Even a diagonal opening connects a region to the outside cloth.
            if (x && y && labels[index - width - 1] === unseen) { labels[index - width - 1] = id; queue[tail++] = index - width - 1; }
            if (x < width - 1 && y && labels[index - width + 1] === unseen) { labels[index - width + 1] = id; queue[tail++] = index - width + 1; }
            if (x && y < height - 1 && labels[index + width - 1] === unseen) { labels[index + width - 1] = id; queue[tail++] = index + width - 1; }
            if (x < width - 1 && y < height - 1 && labels[index + width + 1] === unseen) { labels[index + width + 1] = id; queue[tail++] = index + width + 1; }
        }
        if (edge || tail < minArea) {
            for (let i = 0; i < tail; i++) {
                labels[queue[i]] = 0;
                if (edge) open[queue[i]] = 1;
            }
        } else {
            regions.push({ id, area: tail, minX, minY, maxX, maxY });
        }
    }
    // Find a point well inside each region. Edge clicks are fragile anchors:
    // rasterisation or a rotation can otherwise move them onto a wax pixel.
    const depth = new Uint16Array(labels.length);
    for (let y = 0; y < height; y++) for (let x = 0; x < width; x++) {
        const i = y * width + x;
        if (labels[i]) depth[i] = 1 + Math.min(x ? depth[i - 1] : 0, y ? depth[i - width] : 0);
    }
    for (let y = height - 1; y >= 0; y--) for (let x = width - 1; x >= 0; x--) {
        const i = y * width + x;
        if (!labels[i]) continue;
        depth[i] = Math.min(depth[i], 1 + Math.min(x < width - 1 ? depth[i + 1] : 0, y < height - 1 ? depth[i + width] : 0));
        const region = regions[labels[i] - 1];
        if (depth[i] > (region.depth || 0)) {
            region.depth = depth[i];
            region.anchor = { x: (x + 0.5) / width * CLOTH_CM, y: (y + 0.5) / height * CLOTH_CM };
        }
    }
    return { width, height, labels, wax, open, regions };
}

// Paint a round, continuous stroke only on fabric connected to the cloth edge.
export function applyOpenBrush(analysis, coverage, from, to, diameter) {
    const radius = clamp(Number(diameter) || 0.6, 0.15, 2) / 2;
    const minX = Math.max(0, Math.floor((Math.min(from.x, to.x) - radius) / CLOTH_CM * analysis.width));
    const maxX = Math.min(analysis.width - 1, Math.ceil((Math.max(from.x, to.x) + radius) / CLOTH_CM * analysis.width));
    const minY = Math.max(0, Math.floor((Math.min(from.y, to.y) - radius) / CLOTH_CM * analysis.height));
    const maxY = Math.min(analysis.height - 1, Math.ceil((Math.max(from.y, to.y) + radius) / CLOTH_CM * analysis.height));
    const dx = to.x - from.x, dy = to.y - from.y;
    const lengthSquared = dx * dx + dy * dy;
    let changed = 0;
    for (let y = minY; y <= maxY; y++) for (let x = minX; x <= maxX; x++) {
        const index = y * analysis.width + x;
        if (!analysis.open[index] || coverage[index]) continue;
        const px = (x + 0.5) / analysis.width * CLOTH_CM;
        const py = (y + 0.5) / analysis.height * CLOTH_CM;
        const t = lengthSquared ? clamp(((px - from.x) * dx + (py - from.y) * dy) / lengthSquared, 0, 1) : 0;
        if ((px - from.x - t * dx) ** 2 + (py - from.y - t * dy) ** 2 <= radius ** 2) {
            coverage[index] = 1; changed++;
        }
    }
    return { changed, minX, minY, maxX, maxY };
}

export function brushFromCoverage(coverage, width, height, color) {
    const runs = [];
    for (let y = 0; y < height; y++) {
        let x = 0;
        while (x < width) {
            if (!coverage[y * width + x]) { x++; continue; }
            const start = x;
            while (x < width && coverage[y * width + x]) x++;
            runs.push([y, start, x]);
        }
    }
    return { color, runs };
}

// Saved runs contain only the pixels actually painted, without hidden strokes
// underneath protected motifs. Clip them again if the wax geometry changes.
export function rasteriseOpenBrushes(analysis, brushes) {
    const colors = new Uint8Array(analysis.width * analysis.height);
    for (const brush of brushes) for (const [row, start, end] of brush.runs) {
        const minY = Math.floor(row / WORK_SIZE * analysis.height);
        const maxY = Math.min(analysis.height, Math.ceil((row + 1) / WORK_SIZE * analysis.height));
        const minX = Math.floor(start / WORK_SIZE * analysis.width);
        const maxX = Math.min(analysis.width, Math.ceil(end / WORK_SIZE * analysis.width));
        for (let y = minY; y < maxY; y++) for (let x = minX; x < maxX; x++) {
            const index = y * analysis.width + x;
            if (analysis.open[index]) colors[index] = brush.color + 1;
        }
    }
    return colors;
}

// Fill only the clicked, edge-connected piece of fabric. Repack the open-area
// colours so repeated bucket fills replace pixels instead of accumulating strokes.
export function fillOpenArea(analysis, brushes, point, color) {
    if (!PALETTE[color] || point.x < 0 || point.y < 0 || point.x >= CLOTH_CM || point.y >= CLOTH_CM) return null;
    const { width, height, open } = analysis;
    const start = Math.floor(point.y / CLOTH_CM * height) * width + Math.floor(point.x / CLOTH_CM * width);
    if (!open[start]) return null;
    const visited = new Uint8Array(open.length);
    const queue = new Uint32Array(open.length);
    const colors = rasteriseOpenBrushes(analysis, brushes);
    let head = 0, tail = 1;
    queue[0] = start; visited[start] = 1;
    while (head < tail) {
        const index = queue[head++];
        colors[index] = color ? color + 1 : 0;
        const x = index % width, y = Math.floor(index / width);
        for (let dy = -1; dy <= 1; dy++) for (let dx = -1; dx <= 1; dx++) {
            if (x + dx < 0 || x + dx >= width || y + dy < 0 || y + dy >= height) continue;
            const next = index + dy * width + dx;
            if (!open[next] || visited[next]) continue;
            visited[next] = 1; queue[tail++] = next;
        }
    }
    const groups = new Map();
    let runs = 0;
    // Drafts use a fixed coordinate grid, independently of analysis/export size.
    for (let y = 0; y < WORK_SIZE; y++) {
        const row = Math.floor(y / WORK_SIZE * height) * width;
        let x = 0;
        while (x < WORK_SIZE) {
            const value = colors[row + Math.floor(x / WORK_SIZE * width)];
            const startX = x++;
            while (x < WORK_SIZE && colors[row + Math.floor(x / WORK_SIZE * width)] === value) x++;
            if (!value) continue;
            if (++runs > MAX_BRUSH_RUNS) throw new Error('Batas pewarnaan area terbuka tercapai. Urungkan atau mulai desain baru.');
            if (!groups.has(value)) groups.set(value, { color: value - 1, runs: [] });
            groups.get(value).runs.push([y, startX, x]);
        }
    }
    return [...groups.values()];
}

export function labelAt(analysis, point) {
    if (point.x < 0 || point.y < 0 || point.x >= CLOTH_CM || point.y >= CLOTH_CM) return 0;
    const x = Math.floor(point.x / CLOTH_CM * analysis.width);
    const y = Math.floor(point.y / CLOTH_CM * analysis.height);
    return analysis.labels[y * analysis.width + x];
}

export function anchorPoint(paint, stamps) {
    if (!paint.stampId) return { x: paint.x, y: paint.y };
    const stamp = stamps.find((item) => item.id === paint.stampId);
    return stamp ? stampToWorld(stamp, paint.x, paint.y) : null;
}

export function interiorPaint(analysis, stamps, paint) {
    const point = anchorPoint(paint, stamps);
    const region = point ? labelAt(analysis, point) : 0;
    const interior = analysis.regions[region - 1]?.anchor;
    if (!interior) return paint;
    const owner = paint.stampId ? stamps.find((stamp) => stamp.id === paint.stampId) : null;
    const local = owner ? worldToStamp(owner, interior.x, interior.y) : interior;
    // An intersecting region can extend outside the stamp that owns this dye.
    if (owner && (local.x < 0 || local.x > 1 || local.y < 0 || local.y > 1)) return paint;
    return { ...paint, x: local.x, y: local.y };
}

export function resolvePaints(analysis, stamps, paints) {
    const fills = new Map();
    for (const paint of paints) {
        const point = anchorPoint(paint, stamps);
        const region = point ? labelAt(analysis, point) : 0;
        if (region && PALETTE[paint.color]) fills.set(region, { color: paint.color, owner: paint.stampId || null });
    }
    return fills;
}

export function composePixels(analysis, fills, final = true, brushes = []) {
    const pixels = new Uint8ClampedArray(analysis.width * analysis.height * 4);
    const brushColors = brushes.length ? rasteriseOpenBrushes(analysis, brushes) : null;
    const waxColor = final ? [255, 255, 255] : [123, 75, 42];
    for (let i = 0; i < analysis.labels.length; i++) {
        const fill = fills.get(analysis.labels[i]);
        const color = brushColors?.[i] ? brushColors[i] - 1 : fill?.color || 0;
        const rgb = analysis.wax[i] ? waxColor : PALETTE[color].rgb;
        pixels[i * 4] = rgb[0]; pixels[i * 4 + 1] = rgb[1]; pixels[i * 4 + 2] = rgb[2]; pixels[i * 4 + 3] = 255;
    }
    return pixels;
}

export function addClothBorder(pixels, width, height) {
    const thickness = Math.max(1, Math.round(Math.min(width, height) / MASK_REFERENCE_SIZE));
    const paint = (x, y) => {
        const offset = (y * width + x) * 4;
        pixels[offset] = CLOTH_BORDER.rgb[0]; pixels[offset + 1] = CLOTH_BORDER.rgb[1]; pixels[offset + 2] = CLOTH_BORDER.rgb[2]; pixels[offset + 3] = 255;
    };
    for (let edge = 0; edge < thickness; edge++) {
        for (let x = 0; x < width; x++) { paint(x, edge); paint(x, height - 1 - edge); }
        for (let y = thickness; y < height - thickness; y++) { paint(edge, y); paint(width - 1 - edge, y); }
    }
    return pixels;
}

export function normaliseScene(value, motifIds) {
    const allowed = new Set(motifIds);
    const ids = new Set();
    const stamps = [];
    for (const item of (Array.isArray(value?.stamps) ? value.stamps : []).slice(0, 12)) {
        if (!item || !allowed.has(item.motif) || typeof item.id !== 'string' || item.id.length > 80 || ids.has(item.id)) continue;
        ids.add(item.id);
        stamps.push(constrainStamp({ id: item.id, motif: item.motif, x: item.x, y: item.y, rotation: item.rotation }));
    }
    const strokes = [];
    let budget = 20000;
    for (const stroke of (Array.isArray(value?.strokes) ? value.strokes : []).slice(0, 100)) {
        if (!stroke || !Array.isArray(stroke.points) || budget <= 0) continue;
        const points = stroke.points.slice(0, Math.min(1200, budget)).filter((p) => Array.isArray(p) && p.length === 2 && p.every(Number.isFinite))
            .map(([x, y]) => [clamp(x, 0, CLOTH_CM), clamp(y, 0, CLOTH_CM)]);
        if (points.length < 2) continue;
        budget -= points.length;
        strokes.push({ points, width: clamp(Number(stroke.width) || 0.12, 0.06, 0.3) });
    }
    const paints = (Array.isArray(value?.paints) ? value.paints : []).slice(-3000).filter((paint) =>
        paint && Number.isFinite(paint.x) && Number.isFinite(paint.y) && Number.isInteger(paint.color) && PALETTE[paint.color]
        && (!paint.stampId || ids.has(paint.stampId)))
        .map((paint) => ({ stampId: paint.stampId || null, x: paint.x, y: paint.y, color: paint.color }));
    const brushes = [];
    let runBudget = MAX_BRUSH_RUNS;
    for (const brush of (Array.isArray(value?.brushes) ? value.brushes : []).slice(0, 200)) {
        if (!brush || !Number.isInteger(brush.color) || !PALETTE[brush.color] || !Array.isArray(brush.runs) || !runBudget) continue;
        const runs = brush.runs.slice(0, runBudget).filter((run) => Array.isArray(run) && run.length === 3 && run.every(Number.isInteger)
            && run[0] >= 0 && run[0] < WORK_SIZE && run[1] >= 0 && run[1] < run[2] && run[2] <= WORK_SIZE);
        if (!runs.length) continue;
        runBudget -= runs.length;
        brushes.push({ color: brush.color, runs });
    }
    return { stamps, strokes, paints, brushes };
}
