import fs from 'node:fs';
import path from 'node:path';
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const sharpMod = require(path.join(process.env.TEMP, 'rivan-logo-tool', 'node_modules', 'sharp'));

/** Matches desktop CSS aspect-ratio 6 / 1 */
const W = 2400;
const H = 400;
const srcDir = 'C:/Users/Nikita/.cursor/projects/c-Users-Nikita-Projects-rivansushi/assets';
const outDir = 'C:/Users/Nikita/Projects/rivansushi/wp-content/themes/rivan-sushi/assets/img/banners';
const logoPath = 'C:/Users/Nikita/Projects/rivansushi/wp-content/themes/rivan-sushi/assets/img/logo.png';

fs.mkdirSync(outDir, { recursive: true });

function esc(s) {
  return s.replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
}

/** Compact layout for 2400×400 (6:1) — fits current CSS banner box. */
function textOverlay({ title, sub }) {
  return Buffer.from(`<?xml version="1.0" encoding="UTF-8"?>
<svg width="${W}" height="${H}" viewBox="0 0 ${W} ${H}" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="panel" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%" stop-color="#1a0c10" stop-opacity="1"/>
      <stop offset="42%" stop-color="#160a0e" stop-opacity="1"/>
      <stop offset="56%" stop-color="#1a1014" stop-opacity="0.95"/>
      <stop offset="70%" stop-color="#141414" stop-opacity="0"/>
    </linearGradient>
    <linearGradient id="sheen" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#ffffff" stop-opacity="0.07"/>
      <stop offset="50%" stop-color="#ffffff" stop-opacity="0"/>
      <stop offset="100%" stop-color="#e20613" stop-opacity="0.1"/>
    </linearGradient>
  </defs>
  <rect width="${W}" height="${H}" fill="url(#panel)"/>
  <rect width="1100" height="${H}" fill="url(#sheen)"/>
  <rect x="0" y="0" width="12" height="${H}" fill="#e20613"/>
  <ellipse cx="920" cy="200" rx="120" ry="160" fill="#e20613" opacity="0.12"/>
  <text x="170" y="210" font-family="Georgia, 'Times New Roman', serif" font-size="92" font-weight="600" fill="#ffffff">${esc(title)}</text>
  <path d="M310 228 C360 218, 410 238, 460 224" fill="none" stroke="#e20613" stroke-width="7" stroke-linecap="round"/>
  <text x="170" y="275" font-family="Arial, Helvetica, sans-serif" font-size="26" font-weight="500" fill="#e0e0e0">${esc(sub)}</text>
</svg>`);
}

async function makeBanner({ srcName, outName, title, sub }) {
  const food = await sharpMod(path.join(srcDir, srcName))
    .resize(W, H, { fit: 'cover', position: 'right' })
    .toBuffer();

  const overlay = await sharpMod(textOverlay({ title, sub }))
    .png()
    .toBuffer();

  const logo = await sharpMod(logoPath)
    .resize(150, 105, { fit: 'contain', background: { r: 0, g: 0, b: 0, alpha: 0 } })
    .png()
    .toBuffer();

  const out = path.join(outDir, outName);
  await sharpMod(food)
    .composite([
      { input: overlay, top: 0, left: 0 },
      { input: logo, top: 36, left: 150 },
    ])
    .jpeg({ quality: 92, mozjpeg: true })
    .toFile(out);

  const meta = await sharpMod(out).metadata();
  console.log(`${outName} ${meta.width}x${meta.height} ${Math.round(fs.statSync(out).size / 1024)}KB`);
}

await makeBanner({
  srcName: 'rivan-banner-akcijas-v2.jpg',
  outName: 'rivan-banner-akcijas-2400x400.jpg',
  title: 'Akcijas',
  sub: 'Atklāj šodienas īpašos piedāvājumus',
});

await makeBanner({
  srcName: 'rivan-banner-piegade-v2.jpg',
  outName: 'rivan-banner-piegade-2400x400.jpg',
  title: 'Piegāde',
  sub: 'Svaigi suši piegādājam ātri',
});

// Also keep aliases matching previous naming for convenience
fs.copyFileSync(
  path.join(outDir, 'rivan-banner-akcijas-2400x400.jpg'),
  path.join(outDir, 'rivan-banner-akcijas-2400x800.jpg')
);
fs.copyFileSync(
  path.join(outDir, 'rivan-banner-piegade-2400x400.jpg'),
  path.join(outDir, 'rivan-banner-piegade-2400x800.jpg')
);

// Refresh local WP media originals used by carousel
const uploads = 'C:/Users/Nikita/Projects/rivansushi/wp-content/uploads/2026/12';
if (fs.existsSync(uploads)) {
  fs.copyFileSync(path.join(outDir, 'rivan-banner-akcijas-2400x400.jpg'), path.join(uploads, 'akcijas-v2.jpg'));
  fs.copyFileSync(path.join(outDir, 'rivan-banner-piegade-2400x400.jpg'), path.join(uploads, 'tom-yum-v2-1.jpg'));
  console.log('Updated wp-content/uploads/2026/12 originals');
}
