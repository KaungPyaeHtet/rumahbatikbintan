// Open a motif from the information page without replacing an existing draft.
export function connectMotifEntry({ motifs, getScene, addMotif, document = globalThis.document, window = globalThis.window }) {
    if (!window.location?.href) return false;
    const url = new URL(window.location.href);
    const motif = url.searchParams.get('motif');
    if (!motif || !Object.hasOwn(motifs, motif)) return false;

    const banner = document.getElementById('motifEntry');
    if (!banner) return false;
    const clearRequest = () => {
        const current = new URL(window.location.href);
        current.searchParams.delete('motif');
        window.history.replaceState(null, '', current);
        banner.hidden = true;
    };

    const scene = getScene();
    if (!scene.stamps.length && !scene.strokes.length && !scene.paints.length && !scene.brushes?.length && addMotif(motif)) {
        clearRequest();
        return true;
    }

    banner.hidden = false;
    document.getElementById('motifEntryName').textContent = motifs[motif].title;
    document.getElementById('addLinkedMotif').addEventListener('click', () => {
        if (addMotif(motif)) clearRequest();
    });
    document.getElementById('dismissLinkedMotif').addEventListener('click', clearRequest);
    return false;
}
