import assert from 'node:assert/strict';
import { test } from 'node:test';
import { seoScore } from '../../resources/js/admin/seo.js';

const full = { title: 'নতুন বছরে রপ্তানি আয় বাড়াতে বিশেষ প্রণোদনা', summary: 'সারাংশ', hasImage: true, caption: 'ছবি', tags: 2 };

test('a complete story is good', () => {
    assert.deepEqual([seoScore(full).passed, seoScore(full).level], [5, 'good']);
});

test('an empty story is poor', () => {
    assert.deepEqual([seoScore({}).passed, seoScore({}).level], [0, 'poor']);
});

test('a short or endless headline does not pass', () => {
    assert.equal(seoScore({ ...full, title: 'ছোট' }).checks.title, false);
    assert.equal(seoScore({ ...full, title: 'ক'.repeat(91) }).checks.title, false);
});

test('a caption without a picture does not count', () => {
    const score = seoScore({ ...full, hasImage: false });

    assert.equal(score.checks.caption, false);
    assert.equal(score.level, 'fair');
});
