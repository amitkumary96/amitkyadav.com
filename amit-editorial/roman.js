import { devanagariToRoman } from './transliterate.js';

const button = document.querySelector('[data-amit-roman]');
const article = document.querySelector('[data-amit-reading]');
if (button && article) {
    const walker = document.createTreeWalker(article, NodeFilter.SHOW_TEXT);
    const nodes = [];
    while (walker.nextNode()) {
        const node = walker.currentNode;
        if (!node.parentElement.closest('code, pre:not(.wp-block-verse), script, style, textarea') && /[ऀ-ॿ]/.test(node.data)) {
            nodes.push([node, node.data, devanagariToRoman(node.data)]);
        }
    }
    const template = document.querySelector('[data-amit-roman-override]');
    const override = template ? document.createElement('p') : null;
    if (override) {
        override.textContent = template.content.textContent;
        override.lang = 'hi-Latn';
        override.style.whiteSpace = 'pre-wrap';
        override.hidden = true;
        article.after(override);
    }
    if (nodes.length || override) {
        button.hidden = false;
        const apply = roman => {
            if (override) {
                article.hidden = roman;
                override.hidden = !roman;
            } else {
                for (const [node, original, converted] of nodes) node.data = roman ? converted : original;
                article.lang = roman ? 'hi-Latn' : 'hi';
            }
            button.setAttribute('aria-pressed', String(roman));
            button.textContent = roman ? 'देवनागरी' : 'Roman Hindi';
            try { localStorage.setItem('amit-reading-script', roman ? 'roman' : 'deva'); } catch {}
        };
        button.addEventListener('click', () => apply(button.getAttribute('aria-pressed') !== 'true'));
        try { if (localStorage.getItem('amit-reading-script') === 'roman') apply(true); } catch {}
    }
}
