/**
 * Full-page screenshots of the public site, the admin and the design files, at
 * desktop and phone widths, into storage/screenshots.
 *
 * SITE_URL (default http://pressmedia.local) and CATEGORY (default economy)
 * can be set from the environment.
 *
 * The admin pages need DEMO_ADMIN_PASSWORD in .env (see DemoSeeder); without
 * it they are left out.
 */
import { mkdir, readFile } from 'node:fs/promises';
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

/** One value of .env, unless the environment already has it. */
async function setting(name) {
    if (process.env[name]) {
        return process.env[name];
    }

    const file = await readFile(path.join(root, '.env'), 'utf8').catch(() => '');
    const value = file.match(new RegExp(`^${name}=(.*)$`, 'm'))?.[1]?.trim() ?? '';

    return value.replace(/^(["'])(.*)\1$/, '$2');
}

async function adminShots() {
    const designs = { dashboard: 'dashboard', news: 'news-list', editor: 'news-editor', homepage: 'homepage-manager', quick: 'mobile-quick-post' };

    for (const [name, file] of Object.entries(designs)) {
        await shoot(`design-admin-${name}`, pathToFileURL(path.join(root, `docs/design/admin/html/${file}.html`)).href, name === 'quick' ? 390 : 1440, false);
    }

    const password = await setting('DEMO_ADMIN_PASSWORD');

    if (!password) {
        console.log('Admin screenshots skipped: DEMO_ADMIN_PASSWORD is not set in .env.');

        return;
    }

    for (const [size, width] of [['desktop', 1440], ['mobile', 390]]) {
        const context = await browser.newContext({ viewport: { width, height: size === 'mobile' ? 844 : 900 }, reducedMotion: 'reduce' });
        const page = await context.newPage();
        const errors = [];
        page.on('pageerror', (error) => errors.push(error.message));
        page.on('console', (message) => message.type() === 'error' && errors.push(message.text()));

        await page.goto(`${site}/admin/login`);
        await page.fill('input[name=email]', (await setting('DEMO_ADMIN_EMAIL')) || 'demo-admin@pressmedia.test');
        await page.fill('input[name=password]', password);
        await Promise.all([page.waitForLoadState('networkidle'), page.press('input[name=password]', 'Enter')]);

        if (page.url().includes('/login')) {
            console.log('Admin screenshots skipped: the demo Admin could not sign in. Run DemoSeeder after setting the password.');
            failed = true;
            await context.close();

            return;
        }

        for (const name of Object.keys(designs)) {
            if (name === 'editor') {
                await page.goto(`${site}/admin/news?status=published`, { waitUntil: 'networkidle' });
                const edit = await page.locator('table a[href$="/edit"]').first().getAttribute('href').catch(() => null);

                if (!edit) {
                    console.log(`admin-editor-${size}.png  !! no published story to open`);
                    continue;
                }

                await page.goto(edit, { waitUntil: 'networkidle' });
            } else {
                await page.goto(`${site}/admin${{ dashboard: '', news: '/news', homepage: '/homepage', quick: '/quick-post' }[name]}`, { waitUntil: 'networkidle' });
            }

            // The design shows the lead block open.
            if (name === 'homepage') {
                await page.locator('li[data-id]', { hasText: 'Lead block' }).getByRole('button', { name: 'Edit', exact: true }).click().catch(() => {});
            }

            await page.evaluate(() => document.fonts.ready);
            await page.waitForTimeout(500);
            await page.screenshot({ path: path.join(out, `admin-${name}-${size}.png`), fullPage: name !== 'quick' });

            const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
            const problems = [overflow > 0 ? `${overflow}px wider than the screen` : null, ...errors.splice(0)].filter(Boolean);
            failed ||= problems.length > 0;
            console.log(`admin-${name}-${size}.png${problems.length ? '  !! ' + problems.join('; ') : ''}`);
        }

        await context.close();
    }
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

await adminShots();

await browser.close();
process.exit(failed ? 1 : 0);
