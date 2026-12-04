import { copyFile, mkdir, readFile } from 'node:fs/promises';

const output = new URL('../dist/', import.meta.url);
const page = new URL('../resources/views/bitacora.blade.php', import.meta.url);
const html = await readFile(page, 'utf8');

if (/<\?|\{\{|\{!!|^\s*@\w+/m.test(html)) {
    throw new Error('La vista contiene código de Blade o PHP y necesita renderizarse antes de publicar.');
}

await mkdir(output, { recursive: true });
await copyFile(page, new URL('index.html', output));

for (const asset of ['bitacora.css', 'bitacora.js', 'plugit-referencia.png']) {
    await copyFile(new URL('../public/' + asset, import.meta.url), new URL(asset, output));
}
