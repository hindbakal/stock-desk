// Takes README screenshots of a running Stock Desk with demo data.
// Usage: node scripts/screenshots.mjs http://127.0.0.1:8000 docs
import { chromium } from 'playwright';
import { mkdirSync } from 'node:fs';

const [base = 'http://127.0.0.1:8000', out = 'docs'] = process.argv.slice(2);
mkdirSync(out, { recursive: true });

const browser = await chromium.launch();
const shoot = async (lang, path, file, width = 1280) => {
  const page = await browser.newPage({ viewport: { width, height: 800 }, locale: lang, extraHTTPHeaders: { 'Accept-Language': lang } });
  await page.goto(base + path, { waitUntil: 'networkidle' });
  await page.screenshot({ path: `${out}/${file}`, fullPage: true });
  await page.close();
};

await shoot('en', '/', 'dashboard-en.png');
await shoot('fr', '/', 'dashboard-fr.png');
await shoot('en', '/products', 'products-en.png');
await shoot('fr', '/products/3', 'product-fr.png');
await shoot('en', '/', 'mobile-en.png', 390);
await browser.close();
console.log('Screenshots saved in', out);
