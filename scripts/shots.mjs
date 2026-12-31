/**
 * Full-page screenshots of the public site and of the design files, at desktop
 * and phone widths, into storage/screenshots.
 *
 * SITE_URL (default http://pressmedia.local) and CATEGORY (default economy)
 * can be set from the environment.
 */
import { mkdir } from 'node:fs/promises';
import { fileURLToPath, pathToFileURL } from 'node:url';
import path from 'node:path';
import { chromium } from 'playwright';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const out = path.join(root, 'storage/screenshots');
const site = (process.env.SITE_URL ?? 'http://pressmedia.local').replace(/\/$/, '');
const category = process.env.CATEGORY ?? 'economy';
const widths = { desktop: 1280, mobile: 375 };

await mkdir(out, { recursive: true });
const browser = await chromium.launch();
let failed = false;

async function shoot(name, url, width, check = true) {
    const page = await browser.newPage({ viewport: { width, height: 900 }, reducedMotion: 'reduce', colorScheme: 'light' });
    const errors = [];
    page.on('pageerror', (error) => errors.push(error.message));
    page.on('console', (message) => message.type() === 'error' && errors.push(message.text()));

    const response = await page.goto(url, { waitUntil: 'networkidle' });
    // Scroll through once so lazy pictures load.
    await page.evaluate(async () => {
        for (let y = 0; y < document.body.scrollHeight; y += 600) {
            window.scrollTo(0, y);
            await new Promise((done) => setTimeout(done, 40));
        }
        window.scrollTo(0, 0);
        await document.fonts.ready;
    });
    await page.waitForLoadState('networkidle');
    await page.screenshot({ path: path.join(out, `${name}.png`), fullPage: true });

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
    const problems = check
        ? [response && !response.ok() && response.status() >= 400 ? `HTTP ${response.status()}` : null, overflow > 0 ? `${overflow}px wider than the screen` : null, ...errors].filter(Boolean)
        : [];
    failed ||= problems.length > 0;
    console.log(`${name}.png${problems.length ? '  !! ' + problems.join('; ') : ''}`);
    await page.close();
}

// A story to open: the first one linked from the homepage.
const probe = await browser.newPage();
await probe.goto(site, { waitUntil: 'domcontentloaded' });
const story = await probe.evaluate(() => [...document.querySelectorAll('main a[href]')].map((a) => a.href).find((href) => /\/news\/\d+/.test(href)));
await probe.close();

for (const [size, width] of Object.entries(widths)) {
    for (const layout of ['classic', 'magazine', 'modern']) {
        await shoot(`home-${layout}-${size}`, `${site}/?layout=${layout}`, width);
    }
    if (story) {
        await shoot(`news-${size}`, story, width);
    }
    await shoot(`category-${size}`, `${site}/${category}`, width);
}

for (const file of ['home', 'detail', 'category']) {
    await shoot(`design-${file}`, pathToFileURL(path.join(root, `docs/design/html/${file}.html`)).href, widths.desktop, false);
}
await shoot('design-mobile', pathToFileURL(path.join(root, 'docs/design/html/mobile.html')).href, 1400, false);

await browser.close();
process.exit(failed ? 1 : 0);
