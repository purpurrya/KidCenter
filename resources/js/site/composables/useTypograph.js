import { onBeforeUnmount, onMounted } from 'vue';

const NBSP = '\u00a0';
const MAX_GROUP_LENGTH = 24;
const SHORT_WORDS =
    'в|во|к|ко|с|со|на|о|об|обо|у|от|ото|по|за|из|изо|до|без|безо|для|при|про|над|надо|под|подо|перед|передо|меж|между|через|и|а|но';
const WORD_SPACE = new RegExp(`(?<![\\p{L}\\p{N}_])(${SHORT_WORDS})([ \\t]+)(?=[«„“\"'(]*[\\p{L}\\p{N}])`, 'giu');
const PROTECTED_TEXT = /((?:[a-z][a-z\d+.-]*:\/\/|www\.)[^\s<>]+|[\p{L}\p{N}._%+-]+@[\p{L}\p{N}.-]+\.[\p{L}]{2,})/giu;

function bindShortWords(text) {
    const edits = [];
    let chainStart = -1;
    let previousNextWord = -1;
    let chainLinks = 0;
    for (const match of text.matchAll(WORD_SPACE)) {
        const start = match.index;
        const nextStart = start + match[0].length;
        const next = text.slice(nextStart).match(/^[«„“"'(]*[\p{L}\p{N}][\p{L}\p{M}\p{N}–—-]*/u);
        if (!next) continue;
        if (previousNextWord !== start) {
            const prefix = text.slice(0, start).match(/[^\s\u00a0]+(?:\u00a0[^\s\u00a0]+)*\u00a0$/u);
            chainStart = prefix ? start - prefix[0].length : start;
            chainLinks = prefix ? (prefix[0].match(/\u00a0/g) || []).length : 0;
        }
        if (chainLinks >= 2 || nextStart + next[0].length - chainStart > MAX_GROUP_LENGTH) {
            previousNextWord = -1;
            continue;
        }
        edits.push({ start: start + match[1].length, end: nextStart });
        previousNextWord = nextStart;
        chainLinks += 1;
    }
    let result = text;
    for (let index = edits.length - 1; index >= 0; index -= 1) {
        const edit = edits[index];
        result = result.slice(0, edit.start) + NBSP + result.slice(edit.end);
    }
    return result;
}

export function typographRussian(text) {
    if (typeof text !== 'string' || !text) return text;
    return text
        .split(PROTECTED_TEXT)
        .map((part, index) => (index % 2 ? part : bindShortWords(part)))
        .join('');
}

const CONTENT = 'main h1, main h2, main h3, main p, main li, main dd, main dt';
const EXCLUDED =
    "script, style, noscript, code, pre, kbd, samp, svg, math, input, textarea, select, option, button, label, a, [contenteditable]:not([contenteditable='false']), [hidden], [aria-hidden='true'], .sr-only, .skip-link";

export function useTypograph() {
    let observer;
    let frame = null;
    let active = false;
    const pending = new Set();
    const written = new WeakMap();

    function eligible(node) {
        const parent = node.parentElement;
        return (
            node.isConnected &&
            parent &&
            parent.closest(CONTENT) &&
            !parent.closest(EXCLUDED) &&
            parent.getClientRects().length > 0
        );
    }
    function processText(node) {
        if (!eligible(node)) return;
        const next = typographRussian(node.data);
        if (next !== node.data) {
            written.set(node, next);
            node.data = next;
        }
    }
    function processRoot(root) {
        if (!root.isConnected) return;
        if (root.nodeType === Node.TEXT_NODE) {
            processText(root);
            return;
        }
        const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
        while (walker.nextNode()) processText(walker.currentNode);
    }
    function flush() {
        frame = null;
        if (!active) return;
        const roots = [...pending];
        pending.clear();
        roots.forEach(processRoot);
    }
    function schedule(root) {
        pending.add(root);
        if (frame === null) frame = requestAnimationFrame(flush);
    }
    function stop() {
        active = false;
        observer?.disconnect();
        observer = undefined;
        if (frame !== null) cancelAnimationFrame(frame);
        frame = null;
        pending.clear();
    }
    onMounted(() => {
        active = true;
        observer = new MutationObserver((records) => {
            for (const record of records) {
                if (record.type === 'characterData') {
                    if (written.get(record.target) !== record.target.data) schedule(record.target);
                } else if (record.type === 'attributes') {
                    schedule(record.target);
                } else {
                    record.addedNodes.forEach(schedule);
                }
            }
        });
        observer.observe(document.body, {
            childList: true,
            characterData: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['open', 'hidden', 'aria-hidden'],
        });
        schedule(document.body);
    });
    onBeforeUnmount(stop);
    return { stop };
}
