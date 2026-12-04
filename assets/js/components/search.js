(function () {
  const BT = window.BT, { $, $$, esc, money } = BT;
  BT.init.push(() => $$('[data-search]').forEach(form => {
    const input = $('input', form), box = $('[data-suggest]', form); let seq = 0, idx = -1;
    const show = v => { box.hidden = !v; input.setAttribute('aria-expanded', v); };
    const run = BT.debounce(async () => {
      const q = input.value.trim(), mine = ++seq; if (q.length < 2) return show(false);
      const c = await BT.api.catalog(); if (mine !== seq) return;
      const all = BT.api.filter(c.products, { q }), cats = c.categories.flatMap(k => [{ n: k.name, u: `category.html?cat=${k.slug}` }, ...k.subs.map(s => ({ n: s.name, u: `category.html?cat=${k.slug}&sub=${s.slug}` }))]).filter(x => x.n.toLowerCase().includes(q.toLowerCase())).slice(0, 4);
      idx = -1;
      box.innerHTML = (cats.length ? `<div class="flex flex-wrap gap-2 p-2">${cats.map(x => `<a class="chip" href="${x.u}">${x.n}</a>`).join('')}</div>` : '') + (all.length ? all.slice(0, 6).map(p => `<a data-opt class="side-link aria-selected:bg-brand-100" href="product.html?id=${p.id}"><img src="${p.images[0]}" width="44" height="44" alt="" class="rounded-lg bg-sand"><span class="min-w-0 flex-1 truncate">${esc(p.name)}</span><strong class="text-sm">${money(p.price)}</strong></a>`).join('') + `<a data-opt class="side-link justify-center !text-brand-700" href="search.html?q=${encodeURIComponent(q)}">See all ${all.length} results</a>` : '<p class="p-4 text-sm">No products found. Try a brand or model name.</p>');
      show(true);
    }, 220);
    input.addEventListener('input', run); input.addEventListener('focus', run);
    input.addEventListener('keydown', e => {
      const o = $$('[data-opt]', box); if (box.hidden || !o.length) return;
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); idx = (idx + (e.key === 'ArrowDown' ? 1 : -1) + o.length) % o.length; o.forEach((x, i) => x.setAttribute('aria-selected', i === idx)); o[idx].scrollIntoView({ block: 'nearest' }); }
      if (e.key === 'Enter' && idx >= 0) { e.preventDefault(); location.href = o[idx].href; }
    });
    form.addEventListener('submit', e => { if (!input.value.trim()) { e.preventDefault(); input.focus(); } });
    document.addEventListener('click', e => { if (!form.contains(e.target)) show(false); });
  }));
})();
