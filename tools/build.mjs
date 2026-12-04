/* Assembles src/ (layout + partials + pages) into static HTML and minifies JS when esbuild is installed. */
import fs from 'node:fs';
import path from 'node:path';
import { createRequire } from 'node:module';
import { fileURLToPath } from 'node:url';
const root = path.join(path.dirname(fileURLToPath(import.meta.url)), '..');
const read = p => fs.readFileSync(path.join(root, p), 'utf8');
const write = (p, s) => fs.writeFileSync(path.join(root, p), s);
let esbuild; try { esbuild = createRequire(import.meta.url)('esbuild'); } catch { console.warn('esbuild not installed: JavaScript is bundled without minification.'); }
const min = (code, loader) => (esbuild ? esbuild.transformSync(code, { loader, minify: true, target: 'es2020' }).code : code);
fs.mkdirSync(path.join(root, 'assets/js/dist/pages'), { recursive: true });
fs.mkdirSync(path.join(root, 'assets/js/dist/components'), { recursive: true });
const core = ['config', 'api', 'locations', 'common', 'notify', 'cart', 'wishlist', 'compare', 'products', 'avatar', 'components/header', 'components/search', 'components/floating', 'components/forms', 'components/preview', 'app'];
write('assets/js/dist/core.min.js', min(core.map(f => read(`assets/js/${f}.js`)).join('\n;'), 'js'));
for (const dir of ['pages', 'components']) for (const f of fs.readdirSync(path.join(root, 'assets/js', dir))) if (!core.includes(`${dir}/${f.slice(0, -3)}`)) write(`assets/js/dist/${dir}/${f.replace('.js', '.min.js')}`, min(read(`assets/js/${dir}/${f}`), 'js'));
const include = s => s.replace(/@include\('([\w-]+)'\)/g, (_, n) => include(read(`src/partials/${n}.html`).trimEnd()));
let layout = include(read('src/layouts/main.html'));
/* Self-host SweetAlert2 once `npm install` has run; otherwise keep the CDN tag. */
const swal = 'node_modules/sweetalert2/dist/sweetalert2.all.min.js';
if (fs.existsSync(path.join(root, swal))) {
  fs.mkdirSync(path.join(root, 'assets/vendor'), { recursive: true });
  fs.copyFileSync(path.join(root, swal), path.join(root, 'assets/vendor/sweetalert2.all.min.js'));
  layout = layout.replace(/https:\/\/cdn\.jsdelivr\.net\/npm\/sweetalert2@[^"]+/, 'assets/vendor/sweetalert2.all.min.js');
}
let n = 0;
for (const f of fs.readdirSync(path.join(root, 'src/pages'))) {
  const [, fm, body] = read('src/pages/' + f).match(/^---\n([\s\S]*?)\n---\n([\s\S]*)$/);
  const meta = Object.fromEntries(fm.split('\n').map(l => [l.slice(0, l.indexOf(':')), l.slice(l.indexOf(':') + 1).trim()]));
  const scripts = (meta.scripts || '').split(',').filter(Boolean).map(s => `<script src="assets/js/dist/${s}.min.js" defer></script>`).join('\n');
  const html = layout.replace("@yield('content')", () => include(body.trimEnd())).replace(/\{\{(\w+)\}\}/g, (_, k) => (k === 'scripts' ? scripts : meta[k] || ''));
  write(f, html); n++;
}
console.log(`Built ${n} pages.`);
