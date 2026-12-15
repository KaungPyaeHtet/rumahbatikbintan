import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/site-language.js', import.meta.url), 'utf8');

function page(messages = {}, terms = []) {
    class Node {
        constructor(data = '', tag = null) { this.data = data; this.tagName = tag; this.nodeType = tag ? 1 : 3; this.childNodes = []; this.parentNode = null; }
        get parentElement() { return this.parentNode; }
        get textContent() { return this.nodeType === 3 ? this.data : this.childNodes.map((node) => node.textContent).join(''); }
        set textContent(value) { this.childNodes = []; this.append(new Node(value)); }
        append(...nodes) { for (const node of nodes) { node.parentNode = this; this.childNodes.push(node); } }
        closest() {
            for (let node = this; node; node = node.parentNode) {
                if (['SCRIPT', 'STYLE', 'TEXTAREA', 'SELECT'].includes(node.tagName) || node.translate === false || node.className === 'notranslate') return node;
            }
            return null;
        }
        replaceWith(fragment) {
            const parent = this.parentNode;
            const index = parent.childNodes.indexOf(this);
            for (const node of fragment.childNodes) node.parentNode = parent;
            parent.childNodes.splice(index, 1, ...fragment.childNodes);
        }
    }
    const body = new Node('', 'BODY');
    let ready;
    const document = {
        body,
        getElementById: () => ({ textContent: JSON.stringify({ messages, terms }) }),
        addEventListener: (event, callback) => { if (event === 'DOMContentLoaded') ready = callback; },
        querySelectorAll: () => [],
        createElement: (tag) => new Node('', tag.toUpperCase()),
        createTextNode: (text) => new Node(text),
        createDocumentFragment: () => new Node('', 'FRAGMENT'),
        createTreeWalker(root) {
            const nodes = [];
            const visit = (node) => { if (node.nodeType === 3) nodes.push(node); else node.childNodes.forEach(visit); };
            root.childNodes.forEach(visit);
            let index = -1;
            return { nextNode() { return ++index < nodes.length; }, get currentNode() { return nodes[index]; } };
        },
    };
    const window = {};
    vm.runInNewContext(source, {
        window, document, location: { hash: '' }, NodeFilter: { SHOW_TEXT: 4 },
        MutationObserver: class { observe() {} disconnect() {} },
    });
    return { t: window.siteTranslate, document, body, ready: () => ready() };
}

test('translated messages substitute values once and preserve user-supplied dollar signs and placeholder-like text', () => {
    const { t } = page({ 'Halo :name, :count peserta': 'Hello :name, :count participants' });
    assert.equal(t('Halo :name, :count peserta', { name: '$& :count', count: 2 }), 'Hello $& :count, 2 participants');
    assert.equal(t('Unknown message'), 'Unknown message');
});

test('Chinese messages preserve original motif names passed as parameters', () => {
    const { t } = page({ 'Gunakan motif :name': '使用图案 :name' });
    assert.equal(t('Gunakan motif :name', { name: 'Dugong' }), '使用图案 Dugong');
});

test('browser translation protection marks motif names inside mixed Chinese text without freezing the surrounding sentence', () => {
    const { document, body, ready } = page({}, ['Batik Manes', 'Dugong']);
    const paragraph = document.createElement('p');
    paragraph.append(document.createTextNode('认识Batik Manes与Dugong图案。Dugonglike 保持普通文本。'));
    body.append(paragraph);
    ready();
    const protectedNames = paragraph.childNodes.filter((node) => node.translate === false);
    assert.deepEqual(protectedNames.map((node) => node.textContent), ['Batik Manes', 'Dugong']);
    assert.equal(paragraph.textContent, '认识Batik Manes与Dugong图案。Dugonglike 保持普通文本。');
    assert.equal(paragraph.translate, undefined);
});
