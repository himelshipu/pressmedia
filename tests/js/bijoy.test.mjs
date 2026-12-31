import assert from 'node:assert/strict';
import { test } from 'node:test';
import { bijoyToUnicode, looksLikeBijoy, namesBijoyFont } from '../../resources/js/bijoy/convert.js';

const samples = [
    // Signs before and around the consonant.
    ['Avwg evsjvq Mvb MvB|', 'আমি বাংলায় গান গাই।'],
    ['evsjv‡`k', 'বাংলাদেশ'],
    ['‡hvMv‡hvM', 'যোগাযোগ'],
    ['‡gŠwjK', 'মৌলিক'],
    ['ˆeVK', 'বৈঠক'],
    ['Pvu`', 'চাঁদ'],
    ['`ytL', 'দুঃখ'],
    ['ïiæ', 'শুরু'],
    ['iƒc', 'রূপ'],
    ['ü`q', 'হৃদয়'],
    // Reph.
    ['Kg©', 'কর্ম'],
    ['A_©bxwZ', 'অর্থনীতি'],
    ['KZ…©c¶', 'কর্তৃপক্ষ'],
    ['m~h©', 'সূর্য'],
    ['wbe©vPb', 'নির্বাচন'],
    // Conjuncts.
    ['weÁvb', 'বিজ্ঞান'],
    ['wk¶v', 'শিক্ষা'],
    ['ivóªcwZ', 'রাষ্ট্রপতি'],
    ['cÖavbgš¿x', 'প্রধানমন্ত্রী'],
    ['¯^vaxbZv', 'স্বাধীনতা'],
    ['m¤ú~Y©', 'সম্পূর্ণ'],
    ['m¤¢e', 'সম্ভব'],
    ['wek¦we`¨vjq', 'বিশ্ববিদ্যালয়'],
    ['K…òP~ov', 'কৃষ্ণচূড়া'],
    ['D¾¡j', 'উজ্জ্বল'],
    ['AšÍi', 'অন্তর'],
    ['¯¿x', 'স্ত্রী'],
    ['e¯‘', 'বস্তু'],
    ['¯’vb', 'স্থান'],
    ['Djøvm', 'উল্লাস'],
    ['wb¤œ', 'নিম্ন'],
    ['cÂg', 'পঞ্চম'],
    ['i¨ve', 'র\u200D্যাব'],
    ['2026 mv‡j $500', '২০২৬ সালে ৳৫০০'],
];

for (const [bijoy, unicode] of samples) {
    test(unicode, () => assert.equal(bijoyToUnicode(bijoy).normalize(), unicode.normalize()));
}

test('recognises Bijoy text', () => {
    for (const text of ['Avwg evsjvq Mvb MvB', 'evsjv‡`k', 'XvKv', 'Kg©', 'wk¶v']) {
        assert.equal(looksLikeBijoy(text), true, text);
    }
});

test('leaves English and Unicode alone', () => {
    for (const text of ['The government announced a new budget.', 'obvious advice', 'Dhaka', '© 2026 Reuters', '25°C', 'TV and video', 'বাংলাদেশ', '']) {
        assert.equal(looksLikeBijoy(text), false, text);
    }
});

test('trusts the font name in pasted HTML', () => {
    assert.equal(namesBijoyFont('<span style="font-family:SutonnyMJ">x</span>'), true);
    assert.equal(namesBijoyFont('<font face="SutonnyMJ">x</font>'), true);
    assert.equal(namesBijoyFont('<span style="font-family:Arial">x</span>'), false);
});
