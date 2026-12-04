/* Generates demo catalog + original vector product illustrations. Run: node tools/generate-data.mjs */
import fs from 'node:fs';
const out = (p, s) => fs.writeFileSync(new URL('../' + p, import.meta.url), s);

const INK = '#2b2d31', INK2 = '#44474d', MID = '#8b8f96', LIGHT = '#d9dbdf', ORANGE = '#F7941E', DEEP = '#F26522', RED = '#ED1C24';
const R = (x, y, w, h, r, f, e = '') => `<rect x="${x}" y="${y}" width="${w}" height="${h}" rx="${r}" fill="${f}" ${e}/>`;
const C = (x, y, r, f, e = '') => `<circle cx="${x}" cy="${y}" r="${r}" fill="${f}" ${e}/>`;
const P = (d, f, e = '') => `<path d="${d}" fill="${f}" ${e}/>`;
const T = (x, y, s, t, f = '#fff', w = 600) => `<text x="${x}" y="${y}" font-family="Arial,sans-serif" font-size="${s}" font-weight="${w}" fill="${f}" text-anchor="middle">${t}</text>`;
const times = (n, f) => Array.from({ length: n }, (_, i) => f(i)).join('');
const screen = (x, y, w, h, a) => R(x, y, w, h, 4, '#fbf6f0') + P(`M${x} ${y + h * .72}Q${x + w * .3} ${y + h * .28} ${x + w * .58} ${y + h * .62}T${x + w} ${y + h * .36}V${y + h}H${x}Z`, a, 'opacity=".9"') + P(`M${x} ${y + h * .86}Q${x + w * .4} ${y + h * .55} ${x + w} ${y + h * .78}V${y + h}H${x}Z`, RED, 'opacity=".75"') + C(x + w * .78, y + h * .24, h * .09, ORANGE);
const fan = (x, y, r, a) => C(x, y, r, '#1f2125') + times(9, i => P(`M${x} ${y}q${r * .55} ${-r * .15} ${r * .72} ${-r * .55}q${-r * .45} ${-r * .12} ${-r * .72} ${r * .55}`, INK2, `transform="rotate(${i * 40} ${x} ${y})"`)) + C(x, y, r * .28, a) + C(x, y, r, 'none', `stroke="${MID}" stroke-width="3"`);

const ART = {
  laptop: a => R(105, 90, 390, 255, 16, INK) + screen(118, 103, 364, 229, a) + P('M60 350H540L515 385Q510 392 498 392H102Q90 392 85 385Z', LIGHT) + R(250, 350, 100, 10, 5, MID),
  monitor: a => R(60, 90, 480, 295, 12, INK) + screen(70, 100, 460, 268, a) + P('M278 385h44l12 80h-68z', INK2) + R(205, 462, 190, 14, 7, INK),
  desktop: a => R(70, 130, 300, 210, 12, INK) + screen(80, 140, 280, 180, a) + R(200, 340, 40, 60, 0, MID) + R(150, 398, 140, 12, 6, INK2) + R(400, 120, 130, 290, 14, INK) + R(418, 145, 94, 6, 3, a) + C(465, 190, 12, 'none', `stroke="${LIGHT}" stroke-width="3"`) + R(90, 430, 300, 34, 8, LIGHT),
  cpu: a => R(150, 150, 300, 300, 18, '#2f6b4f') + times(11, i => R(170 + i * 25, 135, 10, 20, 2, '#c9a24a') + R(170 + i * 25, 445, 10, 20, 2, '#c9a24a')) + R(185, 185, 230, 230, 26, LIGHT) + R(205, 205, 190, 190, 14, '#eceef0') + R(205, 205, 190, 10, 4, a) + T(300, 290, 38, 'CPU', INK) + T(300, 330, 20, 'DESKTOP', MID),
  board: a => R(115, 75, 370, 450, 14, INK) + R(220, 140, 130, 130, 8, MID) + R(238, 158, 94, 94, 4, LIGHT) + times(4, i => R(375 + i * 24, 120, 14, 190, 3, i % 2 ? INK2 : a)) + times(3, i => R(155, 340 + i * 52, 260, 18, 4, INK2) + R(155, 340 + i * 52, 70, 18, 4, MID)) + R(135, 100, 60, 190, 6, INK2) + R(330, 465, 110, 38, 6, a, 'opacity=".9"') + times(6, i => C(445, 340 + i * 20, 6, '#c9a24a')),
  ram: a => [0, 1].map(k => `<g transform="translate(${k * 35} ${k * 110}) rotate(-8 280 230)">` + R(80, 180, 420, 100, 12, INK) + P('M80 200L120 170H460L500 200Z', a) + R(100, 215, 380, 36, 6, INK2) + T(290, 241, 24, 'DDR MEMORY') + times(26, i => R(96 + i * 15, 280, 8, 20, 1, '#c9a24a')) + '</g>').join(''),
  gpu: a => R(60, 170, 480, 235, 22, INK) + R(75, 185, 450, 14, 6, a) + fan(185, 300, 85, a) + fan(405, 300, 85, a) + R(40, 150, 22, 285, 4, LIGHT) + R(140, 405, 230, 24, 2, '#c9a24a'),
  ssd: a => R(80, 235, 440, 130, 10, INK) + R(110, 250, 280, 100, 6, '#fff') + R(110, 250, 14, 100, 2, a) + T(255, 298, 28, 'NVMe SSD', INK) + T(255, 328, 17, 'M.2 2280', MID) + R(410, 265, 65, 70, 4, INK2) + times(8, i => R(520, 242 + i * 15, 22, 9, 1, '#c9a24a')),
  hdd: a => R(150, 90, 300, 420, 22, LIGHT) + R(172, 120, 256, 230, 10, '#fff') + R(172, 120, 256, 46, 8, a) + T(300, 240, 40, 'HDD', INK) + T(300, 278, 18, 'INTERNAL DRIVE', MID) + [[170, 110], [430, 110], [170, 490], [430, 490]].map(p => C(...p, 8, MID)).join(''),
  psu: a => R(100, 165, 400, 270, 20, INK) + fan(235, 300, 105, a) + R(375, 200, 100, 200, 8, INK2) + T(425, 295, 20, 'POWER') + R(390, 315, 70, 8, 4, a),
  cooler: a => times(17, i => R(160, 110 + i * 17, 280, 9, 3, i % 2 ? MID : LIGHT)) + fan(300, 250, 130, a) + times(4, i => R(205 + i * 55, 390, 18, 75, 8, '#b87b52')) + R(185, 455, 230, 34, 8, INK),
  case: a => R(150, 60, 300, 470, 20, INK) + R(172, 85, 180, 400, 10, '#f4f2ef') + fan(262, 170, 55, a) + R(190, 260, 145, 90, 8, INK2) + fan(262, 420, 45, a) + R(370, 85, 58, 400, 8, INK2) + times(3, i => C(399, 150 + i * 120, 22, a)) + R(175, 530, 40, 16, 4, INK2) + R(385, 530, 40, 16, 4, INK2),
  keyboard: a => R(50, 205, 500, 195, 20, INK) + times(4, r => times(13, c => R(68 + c * 36, 222 + r * 33, 30, 27, 5, (c === 0 && r === 0) || (c === 12 && r === 2) ? a : '#e9e9ec'))) + R(176, 356, 215, 27, 5, '#e9e9ec') + times(3, c => R(68 + c * 36, 356, 30, 27, 5, INK2) + R(398 + c * 44, 356, 38, 27, 5, INK2)),
  mouse: a => P('M300 90C405 90 425 195 420 300C415 440 380 510 300 510S185 440 180 300C175 195 195 90 300 90Z', INK) + P('M300 94V260', 'none', `stroke="${MID}" stroke-width="3"`) + R(287, 140, 26, 70, 13, a) + P('M185 270Q300 305 415 270', 'none', `stroke="${INK2}" stroke-width="4"`) + R(225, 430, 150, 8, 4, a),
  headphone: a => P('M150 330V265C150 160 215 100 300 100S450 160 450 265V330', 'none', `stroke="${INK}" stroke-width="34" stroke-linecap="round"`) + R(105, 280, 105, 185, 48, INK2) + R(390, 280, 105, 185, 48, INK2) + R(180, 295, 45, 155, 22, a) + R(375, 295, 45, 155, 22, a),
  speaker: a => [[70, 150, 130], [400, 150, 130]].map(([x, y, w]) => R(x, y, w, 300, 18, INK) + C(x + 65, y + 90, 30, INK2) + C(x + 65, y + 205, 52, INK2) + C(x + 65, y + 205, 20, a)).join('') + R(220, 220, 160, 230, 18, INK2) + C(300, 360, 55, INK) + C(300, 360, 22, a) + C(300, 265, 14, a),
  printer: a => R(185, 95, 230, 130, 8, '#fff', `stroke="${LIGHT}" stroke-width="4"`) + R(80, 210, 440, 195, 26, INK) + R(100, 232, 400, 40, 8, INK2) + R(405, 242, 70, 20, 4, a) + R(160, 350, 280, 130, 6, '#fff', `stroke="${LIGHT}" stroke-width="4"`) + times(4, i => R(195, 385 + i * 20, 210 - i * 25, 7, 3, LIGHT)),
  router: a => [120, 220, 380, 480].map(x => R(x - 7, 100, 14, 270, 7, INK2)).join('') + R(75, 340, 450, 105, 28, INK) + times(5, i => C(200 + i * 50, 395, 7, i < 4 ? a : MID)) + R(120, 445, 50, 12, 4, INK2) + R(430, 445, 50, 12, 4, INK2),
  camera: a => R(80, 175, 440, 280, 32, INK) + R(200, 125, 150, 70, 14, INK2) + R(410, 150, 65, 30, 8, a) + C(300, 318, 118, INK2) + C(300, 318, 90, '#17181b') + C(300, 318, 54, '#34465c') + C(272, 290, 17, '#fff', 'opacity=".55"') + R(100, 210, 55, 210, 12, INK2),
  ups: a => R(180, 80, 240, 440, 24, INK) + R(210, 125, 180, 95, 10, '#dfeee4') + T(300, 185, 36, '230V', INK) + C(300, 280, 26, a) + times(7, i => R(220, 345 + i * 20, 160, 8, 4, INK2)),
  watch: a => R(235, 60, 130, 480, 45, INK2) + R(165, 165, 270, 270, 72, INK) + R(190, 190, 220, 220, 52, '#17181b') + T(300, 300, 62, '10:09') + C(300, 345, 8, a) + R(240, 365, 120, 8, 4, a) + R(432, 255, 18, 55, 7, MID),
  phone: a => R(170, 55, 260, 490, 44, INK) + screen(184, 70, 232, 460, a) + R(260, 82, 80, 22, 11, INK),
  tablet: a => R(90, 105, 420, 390, 28, INK) + screen(110, 125, 380, 350, a) + C(300, 115, 4, MID),
  projector: a => R(70, 200, 460, 215, 36, LIGHT) + C(200, 307, 82, INK) + C(200, 307, 55, '#34465c') + C(180, 287, 14, '#fff', 'opacity=".6"') + times(6, i => R(335, 250 + i * 22, 150, 9, 4, MID)) + R(400, 215, 80, 14, 7, a) + R(120, 415, 50, 18, 5, INK) + R(430, 415, 50, 18, 5, INK),
};
const ACCENTS = [ORANGE, DEEP, '#5b6b82'];
const wrap = (body, vb = '0 0 600 600') => `<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="${vb}">${body}</svg>`;
const shadow = '<ellipse cx="300" cy="545" rx="210" ry="13" fill="#000" opacity=".07"/>';
for (const [k, f] of Object.entries(ART)) {
  ACCENTS.forEach((a, i) => {
    out(`assets/images/products/${k}-${i}-1.svg`, wrap(shadow + f(a)));
    out(`assets/images/products/${k}-${i}-2.svg`, wrap(shadow + `<g transform="translate(300 300) skewY(-7) scale(.86 .94) translate(-300 -300)">${f(a)}</g>`));
    out(`assets/images/products/${k}-${i}-3.svg`, wrap(f(a), '130 130 340 340'));
    out(`assets/images/products/${k}-${i}-4.svg`, wrap(shadow + P('M110 120L150 80H530L490 120Z', '#e7791a') + P('M490 120L530 80V480L490 530Z', RED) + R(110, 120, 380, 410, 6, ORANGE) + R(135, 145, 330, 290, 10, '#fff') + `<g transform="translate(150 140) scale(.5)">${f(a)}</g>` + T(300, 490, 30, k.toUpperCase() + ' · BOXED', INK)));
  });
  out(`assets/images/categories/${k}.svg`, wrap(f(ORANGE)));
}

/* ---------- Catalog ---------- */
const cats = [
  ['desktop', 'Desktop', 'desktop', [['brand-pc', 'Brand PC'], ['all-in-one', 'All-in-One PC'], ['gaming-pc', 'Gaming PC']]],
  ['laptop', 'Laptop', 'laptop', [['ultrabook', 'Ultrabook'], ['gaming-laptop', 'Gaming Laptop'], ['business-laptop', 'Business Laptop'], ['macbook', 'MacBook']]],
  ['component', 'Component', 'cpu', [['processor', 'Processor'], ['motherboard', 'Motherboard'], ['ram', 'RAM'], ['graphics-card', 'Graphics Card'], ['ssd', 'SSD'], ['hdd', 'Hard Disk'], ['power-supply', 'Power Supply'], ['cpu-cooler', 'CPU Cooler'], ['casing', 'Casing']]],
  ['monitor', 'Monitor', 'monitor', [['gaming-monitor', 'Gaming Monitor'], ['office-monitor', 'Office Monitor']]],
  ['tablet', 'Tablet & Phone', 'tablet', [['tablets', 'Tablet'], ['mobile', 'Mobile Phone']]],
  ['security', 'Security', 'camera', [['ip-camera', 'IP Camera'], ['digital-camera', 'Digital Camera']]],
  ['networking', 'Networking', 'router', [['router', 'Router'], ['switch', 'Network Switch']]],
  ['power', 'UPS & Power', 'ups', [['ups', 'UPS']]],
  ['accessories', 'Accessories', 'headphone', [['keyboard', 'Keyboard'], ['mouse', 'Mouse'], ['headphone', 'Headphone'], ['speaker', 'Speaker'], ['smart-watch', 'Smart Watch']]],
  ['office', 'Office Equipment', 'printer', [['printer', 'Printer'], ['projector', 'Projector']]],
];
const products = []; let id = 0;
const slug = s => s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
function add(cat, sub, art, brand, name, price, specs, extra = {}) {
  id++;
  const disc = id % 3 === 0 ? 0.05 + (id % 5) * 0.02 : 0;
  const stock = id % 17 === 0 ? 0 : id % 13 === 0 ? -1 : 3 + (id * 7) % 20; // -1 = pre-order
  const v = id % 3;
  products.push({ id, slug: slug(name), sku: 'BT-' + String(1000 + id), name, brand, cat, sub, art, price: disc ? Math.round(price * (1 - disc) / 50) * 50 : price, oldPrice: disc ? price : 0, stock,
    rating: Math.round((3.9 + (id * 37 % 12) / 10) * 10) / 10, reviews: 2 + id * 11 % 40, sold: 10 + id * 53 % 400, added: id * 29 % 101,
    warranty: extra.warranty || (['ssd', 'ram'].includes(art) ? '5 years' : ['mouse', 'keyboard', 'headphone', 'speaker', 'watch'].includes(art) ? '1 year' : '3 years'),
    images: [1, 2, 3, 4].map(n => `assets/images/products/${art}-${v}-${n}.svg`), specs, compat: extra.compat || null });
}
const L = (sub, brand, name, price, cpu, ram, ssd, scr, gfx) => add('laptop', sub, 'laptop', brand, name, price, { Processor: cpu, RAM: ram, Storage: ssd, Display: scr, Graphics: gfx });
L('ultrabook', 'Asus', 'Asus Zenbook 14 OLED UX3405', 142000, 'Intel Core Ultra 7', '16GB', '1TB SSD', '14" OLED', 'Intel Arc');
L('ultrabook', 'HP', 'HP Pavilion Plus 14', 98000, 'AMD Ryzen 7', '16GB', '512GB SSD', '14" 2.8K', 'Radeon');
L('ultrabook', 'Dell', 'Dell Inspiron 14 5440', 89000, 'Intel Core 5', '16GB', '512GB SSD', '14" FHD+', 'Intel');
L('ultrabook', 'Lenovo', 'Lenovo Yoga Slim 7 14', 135000, 'Intel Core Ultra 7', '16GB', '1TB SSD', '14" OLED', 'Intel Arc');
L('ultrabook', 'Acer', 'Acer Swift Go 14', 94000, 'Intel Core Ultra 5', '16GB', '512GB SSD', '14" OLED', 'Intel Arc');
L('gaming-laptop', 'Asus', 'Asus TUF Gaming A15 FA507', 128000, 'AMD Ryzen 7', '16GB', '512GB SSD', '15.6" 144Hz', 'RTX 4060 8GB');
L('gaming-laptop', 'Lenovo', 'Lenovo LOQ 15IRX9', 119000, 'Intel Core i5', '12GB', '512GB SSD', '15.6" 144Hz', 'RTX 4050 6GB');
L('gaming-laptop', 'MSI', 'MSI Katana 15 B13V', 135000, 'Intel Core i7', '16GB', '1TB SSD', '15.6" 144Hz', 'RTX 4060 8GB');
L('gaming-laptop', 'Acer', 'Acer Nitro V 15', 108000, 'Intel Core i5', '16GB', '512GB SSD', '15.6" 144Hz', 'RTX 4050 6GB');
L('gaming-laptop', 'HP', 'HP Victus 15', 99000, 'AMD Ryzen 5', '16GB', '512GB SSD', '15.6" 144Hz', 'RTX 3050 6GB');
L('gaming-laptop', 'Gigabyte', 'Gigabyte G6 KF', 125000, 'Intel Core i7', '16GB', '512GB SSD', '16" 165Hz', 'RTX 4060 8GB');
L('business-laptop', 'Lenovo', 'Lenovo ThinkPad E14 Gen 6', 112000, 'Intel Core Ultra 5', '16GB', '512GB SSD', '14" WUXGA', 'Intel');
L('business-laptop', 'Dell', 'Dell Latitude 3450', 105000, 'Intel Core i5', '8GB', '512GB SSD', '14" FHD', 'Intel');
L('business-laptop', 'HP', 'HP ProBook 440 G11', 108000, 'Intel Core Ultra 5', '8GB', '512GB SSD', '14" WUXGA', 'Intel');
L('business-laptop', 'Asus', 'Asus ExpertBook B1', 76000, 'Intel Core i5', '8GB', '512GB SSD', '15.6" FHD', 'Intel');
L('macbook', 'Apple', 'Apple MacBook Air 13 M3', 138000, 'Apple M3', '16GB', '256GB SSD', '13.6" Retina', 'Apple GPU');
L('macbook', 'Apple', 'Apple MacBook Air 15 M3', 172000, 'Apple M3', '16GB', '512GB SSD', '15.3" Retina', 'Apple GPU');
L('macbook', 'Apple', 'Apple MacBook Pro 14 M4', 225000, 'Apple M4', '16GB', '512GB SSD', '14.2" XDR', 'Apple GPU');
const D = (sub, brand, name, price, cpu, ram, st) => add('desktop', sub, 'desktop', brand, name, price, { Processor: cpu, RAM: ram, Storage: st });
D('brand-pc', 'Dell', 'Dell OptiPlex 7020 Tower', 82000, 'Intel Core i5', '8GB', '512GB SSD'); D('brand-pc', 'HP', 'HP Pro Tower 280 G9', 68000, 'Intel Core i5', '8GB', '512GB SSD'); D('brand-pc', 'Lenovo', 'Lenovo ThinkCentre neo 50t', 72000, 'Intel Core i5', '8GB', '512GB SSD'); D('brand-pc', 'Asus', 'Asus ExpertCenter D500', 64000, 'Intel Core i3', '8GB', '512GB SSD');
D('all-in-one', 'HP', 'HP All-in-One 24', 88000, 'Intel Core i5', '8GB', '512GB SSD'); D('all-in-one', 'Apple', 'Apple iMac 24 M4', 185000, 'Apple M4', '16GB', '256GB SSD'); D('all-in-one', 'Asus', 'Asus V400 All-in-One', 79000, 'Intel Core 5', '8GB', '512GB SSD');
D('gaming-pc', 'Bestow Tech', 'Bestow Forge R5 Gaming PC', 96000, 'AMD Ryzen 5 7600', '16GB DDR5', '1TB SSD'); D('gaming-pc', 'Bestow Tech', 'Bestow Forge R7 Creator PC', 178000, 'AMD Ryzen 7 7800X3D', '32GB DDR5', '2TB SSD');

const cpu = (brand, name, price, socket, cores, tdp, igpu) => add('component', 'processor', 'cpu', brand, name, price, { Socket: socket, Cores: cores, TDP: tdp + 'W', Graphics: igpu ? 'Integrated' : 'None' }, { compat: { socket, tdp, igpu, mem: socket === 'AM4' ? ['DDR4'] : socket === 'AM5' ? ['DDR5'] : ['DDR4', 'DDR5'] } });
cpu('AMD', 'AMD Ryzen 5 5600G', 13500, 'AM4', '6C / 12T', 65, true); cpu('AMD', 'AMD Ryzen 7 5700X', 18500, 'AM4', '8C / 16T', 65, false); cpu('AMD', 'AMD Ryzen 5 7600', 22500, 'AM5', '6C / 12T', 65, true); cpu('AMD', 'AMD Ryzen 7 7800X3D', 46500, 'AM5', '8C / 16T', 120, true); cpu('AMD', 'AMD Ryzen 9 9950X', 72000, 'AM5', '16C / 32T', 170, true);
cpu('Intel', 'Intel Core i3-12100F', 9800, 'LGA1700', '4C / 8T', 89, false); cpu('Intel', 'Intel Core i5-12400', 16500, 'LGA1700', '6C / 12T', 117, true); cpu('Intel', 'Intel Core i5-14600K', 32000, 'LGA1700', '14C / 20T', 181, true); cpu('Intel', 'Intel Core i7-14700K', 46000, 'LGA1700', '20C / 28T', 253, true);
const mb = (brand, name, price, socket, mem, form) => add('component', 'motherboard', 'board', brand, name, price, { Socket: socket, Memory: mem, 'Form Factor': form, 'M.2 Slots': '2' }, { compat: { socket, mem, form } });
mb('Gigabyte', 'Gigabyte B550M DS3H', 11500, 'AM4', 'DDR4', 'mATX'); mb('MSI', 'MSI B550 Tomahawk', 18500, 'AM4', 'DDR4', 'ATX'); mb('Asus', 'Asus Prime B650M-A', 19500, 'AM5', 'DDR5', 'mATX'); mb('MSI', 'MSI MAG X670E Tomahawk', 36500, 'AM5', 'DDR5', 'ATX'); mb('Gigabyte', 'Gigabyte B760M DS3H DDR4', 14500, 'LGA1700', 'DDR4', 'mATX'); mb('Asus', 'Asus TUF Gaming Z790-Plus', 34500, 'LGA1700', 'DDR5', 'ATX'); mb('ASRock', 'ASRock B760I Lightning', 22000, 'LGA1700', 'DDR5', 'ITX');
const ram = (brand, name, price, type, cap, spd) => add('component', 'ram', 'ram', brand, name, price, { Type: type, Capacity: cap, Speed: spd }, { compat: { mem: type } });
ram('Corsair', 'Corsair Vengeance LPX 8GB DDR4', 3200, 'DDR4', '8GB', '3200MHz'); ram('Corsair', 'Corsair Vengeance LPX 16GB DDR4', 5800, 'DDR4', '16GB', '3200MHz'); ram('Kingston', 'Kingston Fury Beast 16GB DDR5', 8200, 'DDR5', '16GB', '5600MHz'); ram('G.Skill', 'G.Skill Trident Z5 32GB DDR5 Kit', 16500, 'DDR5', '32GB', '6000MHz'); ram('TeamGroup', 'TeamGroup T-Force Delta 16GB DDR5', 8800, 'DDR5', '16GB', '6000MHz');
const gpu = (brand, name, price, mem, tdp, len) => add('component', 'graphics-card', 'gpu', brand, name, price, { Memory: mem, 'Board Power': tdp + 'W', Length: len + 'mm' }, { compat: { tdp, len } });
gpu('MSI', 'MSI GeForce RTX 3050 Ventus 2X 6GB', 24500, '6GB', 70, 189); gpu('Gigabyte', 'Gigabyte GeForce RTX 4060 Windforce 8GB', 42000, '8GB', 115, 199); gpu('Asus', 'Asus Dual GeForce RTX 4060 Ti 8GB', 54000, '8GB', 160, 227); gpu('Sapphire', 'Sapphire Pulse Radeon RX 7600 8GB', 37500, '8GB', 165, 240); gpu('Sapphire', 'Sapphire Pulse Radeon RX 7800 XT 16GB', 72000, '16GB', 263, 280); gpu('Asus', 'Asus TUF GeForce RTX 4070 Super 12GB', 92000, '12GB', 220, 301); gpu('Gigabyte', 'Gigabyte GeForce RTX 4080 Super Gaming OC', 158000, '16GB', 320, 342);
const st = (sub, art, brand, name, price, cap, int) => add('component', sub, art, brand, name, price, { Capacity: cap, Interface: int }, { compat: {} });
st('ssd', 'ssd', 'Samsung', 'Samsung 980 500GB NVMe SSD', 5600, '500GB', 'PCIe 3.0'); st('ssd', 'ssd', 'Samsung', 'Samsung 990 Pro 1TB NVMe SSD', 13500, '1TB', 'PCIe 4.0'); st('ssd', 'ssd', 'Western Digital', 'WD Black SN770 1TB NVMe SSD', 9200, '1TB', 'PCIe 4.0'); st('ssd', 'ssd', 'Kingston', 'Kingston NV3 2TB NVMe SSD', 14500, '2TB', 'PCIe 4.0');
st('hdd', 'hdd', 'Western Digital', 'Western Digital Blue 1TB HDD', 4800, '1TB', 'SATA'); st('hdd', 'hdd', 'Seagate', 'Seagate Barracuda 2TB HDD', 7200, '2TB', 'SATA');
const psu = (brand, name, price, w, r) => add('component', 'power-supply', 'psu', brand, name, price, { Wattage: w + 'W', Rating: r }, { compat: { watt: w }, warranty: '5 years' });
psu('Antec', 'Antec Atom V450 450W', 3600, 450, 'Standard'); psu('Corsair', 'Corsair CX550 550W', 6200, 550, '80+ Bronze'); psu('Cooler Master', 'Cooler Master MWE 650 Bronze V2', 7400, 650, '80+ Bronze'); psu('Corsair', 'Corsair RM750e 750W', 12500, 750, '80+ Gold'); psu('MSI', 'MSI MAG A850GL 850W', 13800, 850, '80+ Gold');
const cl = (brand, name, price, sockets, h, cap) => add('component', 'cpu-cooler', 'cooler', brand, name, price, { Sockets: sockets.join(', '), Height: h + 'mm', 'Cooling Capacity': cap + 'W' }, { compat: { sockets, h, cap } });
cl('DeepCool', 'DeepCool AG400', 2800, ['AM4', 'AM5', 'LGA1700'], 150, 220); cl('Cooler Master', 'Cooler Master Hyper 212 Black', 3900, ['AM4', 'AM5', 'LGA1700'], 159, 180); cl('DeepCool', 'DeepCool AK620 Dual Tower', 7200, ['AM4', 'AM5', 'LGA1700'], 160, 260); cl('Noctua', 'Noctua NH-L9a AM5 Low Profile', 6500, ['AM5'], 37, 95);
const cs = (brand, name, price, forms, gl, ch) => add('component', 'casing', 'case', brand, name, price, { 'Motherboard Support': forms.join(', '), 'Max GPU Length': gl + 'mm', 'Max Cooler Height': ch + 'mm' }, { compat: { forms, gl, ch }, warranty: '1 year' });
cs('Xigmatek', 'Xigmatek Trident ATX Casing', 5500, ['ATX', 'mATX', 'ITX'], 330, 160); cs('Antec', 'Antec AX20 Mid Tower', 3900, ['ATX', 'mATX', 'ITX'], 320, 160); cs('Corsair', 'Corsair 4000D Airflow', 10500, ['ATX', 'mATX', 'ITX'], 360, 170); cs('Cooler Master', 'Cooler Master Q300L V2', 5200, ['mATX', 'ITX'], 360, 159); cs('Cooler Master', 'Cooler Master NR200P Mini ITX', 9800, ['ITX'], 330, 155);

const S = (cat, sub, art, brand, name, price, a, b, c) => add(cat, sub, art, brand, name, price, { [a[0]]: a[1], [b[0]]: b[1], [c[0]]: c[1] });
[['gaming-monitor', 'Asus', 'Asus TUF Gaming VG249Q3A 24', 19500, '23.8"', 'Fast IPS', '180Hz'], ['gaming-monitor', 'MSI', 'MSI G274F 27 Gaming Monitor', 24500, '27"', 'Rapid IPS', '180Hz'], ['gaming-monitor', 'Gigabyte', 'Gigabyte G27Q 27 QHD', 32500, '27"', 'IPS', '144Hz'], ['gaming-monitor', 'Samsung', 'Samsung Odyssey G5 32', 38500, '32"', 'VA Curved', '165Hz'], ['office-monitor', 'Dell', 'Dell P2425H 24 Professional', 23500, '23.8"', 'IPS', '100Hz'], ['office-monitor', 'HP', 'HP V22i G5 21.5', 12500, '21.5"', 'IPS', '75Hz'], ['office-monitor', 'LG', 'LG 24MR400 24 IPS', 13800, '23.8"', 'IPS', '100Hz'], ['office-monitor', 'Asus', 'Asus VY249HE 24 Eye Care', 15500, '23.8"', 'IPS', '75Hz']].forEach(([s, b, n, p, a, c, d]) => S('monitor', s, 'monitor', b, n, p, ['Size', a], ['Panel', c], ['Refresh Rate', d]));
[['tablets', 'tablet', 'Apple', 'Apple iPad 11 128GB', 49500, '11"', '128GB'], ['tablets', 'tablet', 'Samsung', 'Samsung Galaxy Tab A9+', 28500, '11"', '128GB'], ['tablets', 'tablet', 'Xiaomi', 'Xiaomi Pad 6', 38000, '11"', '128GB'], ['tablets', 'tablet', 'Lenovo', 'Lenovo Tab M11', 24000, '11"', '128GB'], ['mobile', 'phone', 'Samsung', 'Samsung Galaxy A55 5G', 46000, '6.6"', '256GB'], ['mobile', 'phone', 'Xiaomi', 'Xiaomi Redmi Note 13', 23000, '6.67"', '128GB'], ['mobile', 'phone', 'Apple', 'Apple iPhone 16 128GB', 115000, '6.1"', '128GB']].forEach(([s, art, b, n, p, a, c]) => S('tablet', s, art, b, n, p, ['Display', a], ['Storage', c], ['Network', 'Wi-Fi 6']));
[['security', 'ip-camera', 'camera', 'Hikvision', 'Hikvision DS-2CD1043G2 4MP IP Camera', 4800, '4MP'], ['security', 'ip-camera', 'camera', 'Dahua', 'Dahua IPC-HFW1230S 2MP Bullet', 3200, '2MP'], ['security', 'ip-camera', 'camera', 'Jovision', 'Jovision JVS-N410 4MP Network Camera', 5200, '4MP'], ['security', 'digital-camera', 'camera', 'Canon', 'Canon EOS R50 Mirrorless Kit', 89000, '24.2MP'], ['security', 'digital-camera', 'camera', 'Nikon', 'Nikon COOLPIX P950', 92000, '16MP'], ['networking', 'router', 'router', 'TP-Link', 'TP-Link Archer AX23 Wi-Fi 6 Router', 5400, 'AX1800'], ['networking', 'router', 'router', 'Asus', 'Asus RT-AX55 Wi-Fi 6 Router', 8900, 'AX1800'], ['networking', 'router', 'router', 'Tenda', 'Tenda AC10 Gigabit Router', 2900, 'AC1200'], ['networking', 'switch', 'router', 'Tenda', 'Tenda TEF1110P PoE Switch', 6800, '10 Port'], ['networking', 'switch', 'router', 'TP-Link', 'TP-Link LS1008G Gigabit Switch', 2100, '8 Port']].forEach(([c, s, art, b, n, p, a]) => S(c, s, art, b, n, p, [art === 'camera' ? 'Resolution' : 'Class', a], ['Connectivity', 'Ethernet'], ['Use', 'Home & Office']));
[['APC', 'APC Back-UPS 650VA', 7200, '650VA'], ['APC', 'APC Back-UPS 1100VA', 14500, '1100VA'], ['Apollo', 'Apollo 1200VA Offline UPS', 8200, '1200VA'], ['MaxGreen', 'MaxGreen MG-LI-EAP 650VA', 4300, '650VA']].forEach(([b, n, p, a]) => S('power', 'ups', 'ups', b, n, p, ['Capacity', a], ['Type', 'Line Interactive'], ['Output', '230V']));
[['keyboard', 'keyboard', 'Logitech', 'Logitech K380 Bluetooth Keyboard', 3600, 'Wireless'], ['keyboard', 'keyboard', 'Redragon', 'Redragon Kumara K552 Mechanical', 3900, 'Wired'], ['keyboard', 'keyboard', 'A4Tech', 'A4Tech Bloody B120N Gaming Keyboard', 1650, 'Wired'], ['mouse', 'mouse', 'Logitech', 'Logitech MX Master 3S', 11500, 'Wireless'], ['mouse', 'mouse', 'Logitech', 'Logitech G102 Lightsync', 1850, 'Wired'], ['mouse', 'mouse', 'Razer', 'Razer DeathAdder Essential', 2400, 'Wired'], ['mouse', 'mouse', 'A4Tech', 'A4Tech OP-330 Optical Mouse', 450, 'Wired'], ['headphone', 'headphone', 'Sony', 'Sony WH-CH720N Noise Cancelling', 12800, 'Wireless'], ['headphone', 'headphone', 'Beats', 'Beats Solo 4 Wireless', 23500, 'Wireless'], ['headphone', 'headphone', 'A4Tech', 'A4Tech HS-19 Headset', 999, 'Wired'], ['headphone', 'headphone', 'HyperX', 'HyperX Cloud II Gaming Headset', 8900, 'Wired'], ['speaker', 'speaker', 'Microlab', 'Microlab M-590 2.1 Speaker', 3700, 'Wired'], ['speaker', 'speaker', 'Edifier', 'Edifier R1280DB Bookshelf Speaker', 13500, 'Bluetooth'], ['speaker', 'speaker', 'F&D', 'F&D F210X 2.1 Speaker', 3200, 'Bluetooth'], ['smart-watch', 'watch', 'Xiaomi', 'Xiaomi Redmi Watch 5 Active', 3500, 'Bluetooth'], ['smart-watch', 'watch', 'Amazfit', 'Amazfit Bip 5', 7900, 'Bluetooth'], ['smart-watch', 'watch', 'Apple', 'Apple Watch SE 40mm', 34500, 'Bluetooth']].forEach(([s, art, b, n, p, a]) => S('accessories', s, art, b, n, p, ['Connectivity', a], ['Colour', 'Black'], ['Compatibility', 'Windows, macOS, Android']));
[['printer', 'printer', 'Brother', 'Brother DCP-T720DW Ink Tank Printer', 28500, 'Inkjet'], ['printer', 'printer', 'Epson', 'Epson EcoTank L3250', 21500, 'Inkjet'], ['printer', 'printer', 'Canon', 'Canon imageCLASS LBP6030', 14500, 'Laser'], ['printer', 'printer', 'HP', 'HP LaserJet M111w', 15500, 'Laser'], ['projector', 'projector', 'BenQ', 'BenQ MS560 SVGA Business Projector', 52000, 'DLP'], ['projector', 'projector', 'Epson', 'Epson EB-E01 XGA Projector', 56000, '3LCD'], ['projector', 'projector', 'ViewSonic', 'ViewSonic PA503S Projector', 48000, 'DLP']].forEach(([s, art, b, n, p, a]) => S('office', s, art, b, n, p, ['Technology', a], ['Connectivity', 'USB, HDMI'], ['Use', 'Office']));

const logos = fs.readdirSync(new URL('../assets/images/brands/', import.meta.url));
const brands = [...new Set(products.map(p => p.brand))].sort().map(n => { const file = logos.find(f => f.replace(/\.(svg|png|webp|jpe?g)$/i, '') === slug(n) && f !== slug(n)); return { name: n, slug: slug(n), ...(file && { logo: `assets/images/brands/${file}` }) }; });
const catalog = { categories: cats.map(([s, n, art, subs]) => ({ slug: s, name: n, art, subs: subs.map(([a, b]) => ({ slug: a, name: b })) })), brands, products,
  coupons: { BESTOW5: { type: 'percent', value: 5, max: 3000, min: 5000 }, WELCOME500: { type: 'flat', value: 500, min: 10000 } } };
out('data/catalog.json', JSON.stringify(catalog));
out('assets/js/data/catalog.js', 'window.BT_CATALOG=' + JSON.stringify(catalog) + ';');
console.log(products.length, 'products', brands.length, 'brands');
