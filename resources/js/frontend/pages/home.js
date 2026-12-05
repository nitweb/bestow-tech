(function () {
  const BT = window.BT, { $, $$, esc, icon, money } = BT;
  (BT.pages ||= {}).home = async () => {
    const c = await BT.api.catalog(), all = c.products;
    const top = (key, n = 8, flt = () => true) => all.filter(flt).sort((a, b) => b[key] - a[key]).slice(0, n);
    $('[data-cats]').innerHTML = c.categories.map(k => `<a href="/category/${k.slug}" class="card group flex flex-col items-center p-3 text-center transition hover:-translate-y-1 hover:border-brand-500"><img src="/assets/frontend/images/categories/${k.art}.svg" alt="" width="120" height="120" loading="lazy" class="size-20 transition group-hover:scale-105"><span class="mt-1 text-[13px] font-medium text-ink">${k.name}</span></a>`).join('');
    const sets = { popular: top('sold'), latest: top('added'), best: top('sold', 8, p => p.cat === 'component' || p.cat === 'laptop'), deals: all.filter(p => p.oldPrice && p.stock > 0).slice(0, 10), flash: all.filter(p => p.oldPrice && p.stock > 0).sort((a, b) => b.price / b.oldPrice < a.price / a.oldPrice ? 1 : -1).slice(0, 4) };
    const seen = BT.store.get('recent', []), pref = seen.length ? all.find(p => p.id === seen[0])?.cat : null;
    sets.recommended = top('rating', 8, p => p.stock > 0 && (!pref || p.cat === pref));
    $$('[data-set]').forEach(el => (el.innerHTML = sets[el.dataset.set].map(BT.card).join('')));
    BT.actions.tab = el => { $$('[data-action=tab]').forEach(b => b.setAttribute('aria-pressed', b === el)); const g = $('[data-tabgrid]'); g.innerHTML = top('sold', 8, p => p.cat === el.dataset.cat).map(BT.card).join(''); };
    $('[data-action=tab]').click();
    $('[data-brandstrip]').innerHTML = ['Asus', 'HP', 'Lenovo', 'Dell', 'Apple', 'MSI', 'Gigabyte', 'Samsung', 'Corsair', 'Logitech', 'TP-Link', 'Epson'].map(n => BT.brandTile(c.brands.find(b => b.name === n) || { name: n })).join('');
    /* Hero slider */
    const slides = $$('[data-slide]'), dots = $$('[data-action=slide]'); let i = 0, timer;
    const go = n => { i = (n + slides.length) % slides.length; slides.forEach((s, k) => (s.hidden = k !== i)); dots.forEach((d, k) => d.setAttribute('aria-current', k === i)); };
    const play = () => { clearInterval(timer); if (!matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => go(i + 1), 6500); };
    const hero = $('[data-hero]');
    if (hero) { BT.actions.slide = el => { go(+el.dataset.n); play(); }; hero.onmouseenter = hero.onfocusin = () => clearInterval(timer); hero.onmouseleave = play; go(0); play(); }
    BT.countdown($('[data-countdown]'));
  };
})();
