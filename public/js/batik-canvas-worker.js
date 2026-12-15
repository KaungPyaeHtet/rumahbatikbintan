import { segmentWax } from './batik-canvas-core.js';

self.onmessage = ({ data }) => {
    try {
        const result = segmentWax(data.alpha, data.width, data.height);
        self.postMessage({ id: data.id, result }, [result.labels.buffer, result.wax.buffer, result.open.buffer]);
    } catch (error) {
        self.postMessage({ id: data.id, error: error.message });
    }
};
