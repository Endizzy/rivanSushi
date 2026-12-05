import { readdir, writeFile, readFile } from 'node:fs/promises';
import path from 'node:path';
import { pathToFileURL, fileURLToPath } from 'node:url';
import { removeBackground } from '@imgly/background-removal-node';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const iconsDir = path.resolve(__dirname, '..');

const files = (await readdir(iconsDir))
  .filter((f) => f.endsWith('.jpg') && !f.startsWith('.'));

console.log(`Processing ${files.length} icons...`);

for (const file of files) {
  const input = path.join(iconsDir, file);
  const base = path.basename(file, path.extname(file));
  const output = path.join(iconsDir, `${base}.png`);

  console.log(`→ ${file}`);
  const bytes = await readFile(input);
  const blob = new Blob([bytes], { type: 'image/jpeg' });
  const result = await removeBackground(blob, {
    output: { format: 'image/png' },
    model: 'medium',
  });
  const buffer = Buffer.from(await result.arrayBuffer());
  await writeFile(output, buffer);
  console.log(`  saved ${base}.png (${buffer.length} bytes)`);
}

console.log('All done.');
