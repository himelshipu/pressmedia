/*
 * Bijoy (SutonnyMJ and other "MJ" fonts) to Unicode.
 *
 * Bijoy stores glyphs in visual order using Latin code points. Converting is a
 * glyph-for-glyph substitution followed by moving the signs that Unicode keeps
 * in a different place: ি ে ৈ come after their consonant cluster, and reph
 * comes before it.
 */

const REPH = '\uE001';

// Looked up before single glyphs.
const SEQUENCES = {
    Av: 'আ',
    'i¨': 'র\u200D্য',
    'šÍ': 'ন্ত',
    '¯Í': 'স্ত',
};

const GLYPHS = {
    A: 'অ', B: 'ই', C: 'ঈ', D: 'উ', E: 'ঊ', F: 'ঋ', G: 'এ', H: 'ঐ', I: 'ও', J: 'ঔ',
    K: 'ক', L: 'খ', M: 'গ', N: 'ঘ', O: 'ঙ', P: 'চ', Q: 'ছ', R: 'জ', S: 'ঝ', T: 'ঞ',
    U: 'ট', V: 'ঠ', W: 'ড', X: 'ঢ', Y: 'ণ', Z: 'ত', _: 'থ', '`': 'দ', a: 'ধ', b: 'ন',
    c: 'প', d: 'ফ', e: 'ব', f: 'ভ', g: 'ম', h: 'য', i: 'র', j: 'ল', k: 'শ', l: 'ষ',
    m: 'স', n: 'হ', o: 'ড়', p: 'ঢ়', q: 'য়', r: 'ৎ', s: 'ং', t: 'ঃ', u: 'ঁ',
    0: '০', 1: '১', 2: '২', 3: '৩', 4: '৪', 5: '৫', 6: '৬', 7: '৭', 8: '৮', 9: '৯',

    // Vowel signs.
    v: 'া', w: 'ি', x: 'ী', y: 'ু', z: 'ু', '–': 'ু', '“': 'ু', 'æ': 'ু',
    '~': 'ূ', 'ƒ': 'ূ', '‚': 'ূ', '„': 'ৃ', '…': 'ৃ',
    '†': 'ে', '‡': 'ে', 'ˆ': 'ৈ', '‰': 'ৈ', 'Š': 'ৗ',

    // Punctuation.
    '|': '।', $: '৳', 'Ò': '“', 'Ó': '”', 'Ô': '‘', 'Õ': '’', 'Ð': '–', 'Ñ': '—',

    // Parts of conjuncts.
    '&': '্\u200C', '©': REPH, 'ª': '্র', '«': '্র', 'Ö': '্র', '¨': '্য',
    '^': '্ব', '¡': '্ব', '¦': '্ব', 'Ÿ': '্ব', '¢': '্ভ', '£': '্ভ্র', '¥': '্ম', '§': '্ম',
    '¬': '্ল', '\u00AD': '্ল', 'ø': '্ল', 'œ': '্ন', 'è': '্ণ', 'ú': '্প', '¿': '্ত্র',
    '‘': '্তু', '’': '্থ', '—': '্ত',
    '¤': 'ম্', '¯': 'স্', '®': 'ষ্', 'š': 'ন্', '›': 'ন্', '˜': 'দ্', '™': 'দ্', '•': 'ঙ্',

    // Ready-made conjuncts.
    '°': 'ক্ক', '±': 'ক্ট', '²': 'ক্ষ্ণ', '³': 'ক্ত', '´': 'ক্ম', 'µ': 'ক্র', '¶': 'ক্ষ', '·': 'ক্স',
    '¸': 'গু', '¹': 'জ্ঞ', 'º': 'গ্দ', '»': 'গ্ধ', '¼': 'ঙ্ক', '½': 'ঙ্গ', '¾': 'জ্জ', 'À': 'জ্ঝ',
    'Á': 'জ্ঞ', 'Â': 'ঞ্চ', 'Ã': 'ঞ্ছ', 'Ä': 'ঞ্জ', 'Å': 'ঞ্ঝ', 'Æ': 'ট্ট', 'Ç': 'ড্ড', 'È': 'ণ্ট',
    'É': 'ণ্ঠ', 'Ê': 'ণ্ড', 'Ë': 'ত্ত', 'Ì': 'ত্থ', 'Í': 'ত্ম', 'Î': 'ত্র', 'Ï': 'দ্দ', '×': 'দ্ধ',
    'Ø': 'দ্ব', 'Ù': 'দ্ম', 'Ú': 'ন্ঠ', 'Û': 'ন্ড', 'Ü': 'ন্ধ', 'Ý': 'ন্স', 'Þ': 'প্ট', 'ß': 'প্ত',
    'à': 'প্প', 'á': 'প্স', 'â': 'ব্জ', 'ã': 'ব্দ', 'ä': 'ব্ধ', 'å': 'ভ্র', 'ç': 'ম্ফ', 'é': 'ল্ক',
    'ê': 'ল্গ', 'ë': 'ল্ট', 'ì': 'ল্ড', 'í': 'ল্প', 'î': 'ল্ফ', 'ï': 'শু', 'ð': 'শ্চ', 'ñ': 'শ্ছ',
    'ò': 'ষ্ণ', 'ó': 'ষ্ট', 'ô': 'ষ্ঠ', 'õ': 'ষ্ফ', 'ö': 'স্খ', '÷': 'স্ট', 'ù': 'স্ফ', 'û': 'হু',
    'ü': 'হৃ', 'ý': 'হ্ন', 'þ': 'হ্ম', 'ÿ': 'ক্ষ',
};

const CONSONANT = '[\u0995-\u09B9\u09DC\u09DD\u09DF\u09CE]';
const CLUSTER = `${CONSONANT}(?:\u200D?\u09CD${CONSONANT})*`;

const sequencePattern = new RegExp(Object.keys(SEQUENCES).join('|'), 'g');
const rephPattern = new RegExp(`(${CLUSTER})([\u09BE-\u09CC\u09D7\u0981]*)${REPH}`, 'g');
const preSignPattern = new RegExp(`([িেৈ])(${CLUSTER})`, 'g');

export function bijoyToUnicode(text) {
    return text
        .replace(sequencePattern, (match) => SEQUENCES[match])
        .replace(/[\s\S]/g, (glyph) => (Object.hasOwn(GLYPHS, glyph) ? GLYPHS[glyph] : glyph))
        .replace(/\u09CD{2,}/g, '\u09CD')
        .replace(rephPattern, 'র্$1$2')
        .replaceAll(REPH, 'র্')
        .replace(preSignPattern, '$2$1')
        .replaceAll('ো', 'ো')
        .replaceAll('ৌ', 'ৌ')
        .replace(/ঁ([া-ৌ])/g, '$1ঁ')
        .replaceAll('অা', 'আ');
}

/**
 * Is this plain text typed in Bijoy? Errs towards "no": converting English by
 * mistake is worse than leaving Bijoy text for the manual button.
 */
export function looksLikeBijoy(text) {
    if (!text || /[\u0980-\u09FF]/.test(text)) {
        return false;
    }

    // Shapes that hardly occur outside Bijoy.
    if (/[†‡][\p{L}`_]|[\p{L}`_][©¨ª]|\p{L}[¶¯¤š¿]|[¶¯¤š¿]\p{L}/u.test(text)) {
        return true;
    }

    if (/\b(the|and|of|to|is|in|for|with|on)\b/i.test(text)) {
        return false;
    }

    // "া" is typed "v", so Bijoy has far more consonant+v pairs than English.
    const pairs = text.match(/[AB-DF-HJ-NP-TV-Zb-df-hj-np-tx`_]v/g)?.length ?? 0;
    const letters = text.match(/[A-Za-z]/g)?.length ?? 0;

    return pairs >= 2 && pairs / letters >= 0.18;
}

/** Does pasted HTML name a Bijoy font? */
export const namesBijoyFont = (html) => /(?:font-family\s*:|face\s*=)[^;>]*?\b[A-Za-z]+MJ\b/i.test(html ?? '');
