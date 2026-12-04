(function () {
  const BT = window.BT, { $, $$, esc, icon, money } = BT;
  const layer = { open(el) { layer.close(); el.classList.add('is-open'); el.classList.remove('translate-x-[102%]', 'invisible'); $('[data-overlay]').hidden = false; document.body.style.overflow = 'hidden'; layer.back = document.activeElement; el.querySelector('button')?.focus({ preventScroll: true }); },
    close() { const d = $('#drawer'), m = $('#minicart'); const was = !$('[data-overlay]').hidden; d.classList.remove('is-open'); m.classList.remove('is-open'); m.classList.add('translate-x-[102%]', 'invisible'); $('[data-overlay]').hidden = true; document.body.style.overflow = ''; if (was) layer.back?.focus?.({ preventScroll: true }); } };
  BT.actions.drawer = () => layer.open($('#drawer'));
  BT.actions.minicart = () => { layer.open($('#minicart')); mini(); };
  BT.actions.close = layer.close;
  BT.actions.search = () => { const m = $('[data-mobile-search]'); m.hidden = !m.hidden; if (!m.hidden) m.querySelector('input').focus(); };
  document.addEventListener('keydown', e => { if (e.key === 'Escape') { layer.close(); $$('[data-suggest]').forEach(s => (s.hidden = true)); } });
  async function mini() {
    const t = await BT.cart.totals();
    $('[data-minicart-items]').innerHTML = t.lines.length ? t.lines.map(BT.cart.line).join('') : BT.cart.empty();
    $('[data-minicart-foot]').hidden = !t.lines.length;
    $('[data-minicart-foot]').innerHTML = BT.cart.summary(t, '<div class="mt-4 grid grid-cols-2 gap-2"><a class="btn btn-line" href="cart.html">View cart</a><a class="btn btn-primary" href="checkout.html">Checkout</a></div>');
  }
  function counts() {
    const n = { cart: BT.cart.count(), wishlist: BT.wishlist.get().length, compare: BT.compare.get().length };
    $$('[data-fcount]').forEach(e => { if (e.textContent !== String(n.cart)) { if (counts.ready) e.closest('[data-fcart]')?.animate?.([{ scale: 1 }, { scale: 1.14 }, { scale: .96 }, { scale: 1 }], { duration: 450, easing: 'ease-out' }); e.textContent = n.cart > 99 ? '99+' : n.cart; } }); counts.ready = true;
    $$('[data-count]').forEach(e => { e.textContent = n[e.dataset.count]; e.hidden = !n[e.dataset.count]; });
    $$('[data-action=wish]').forEach(b => b.setAttribute('aria-pressed', BT.wishlist.has(b.dataset.id)));
    $$('[data-action=compare]').forEach(b => b.setAttribute('aria-pressed', BT.compare.has(b.dataset.id)));
  }
  document.addEventListener('bt:change', e => { counts(); if (['cart', 'coupon'].includes(e.detail) && $('#minicart').classList.contains('is-open')) mini(); });
  addEventListener('storage', counts);
  async function menus() {
    const c = await BT.api.catalog();
    const url = (a, b) => `category.html?cat=${a}${b ? '&sub=' + b : ''}`;
    $('[data-megamenu]').innerHTML = c.categories.map((k, n) => {
      const top = [...new Set(c.products.filter(p => p.cat === k.slug).map(p => p.brand))].slice(0, 8);
      const hot = c.products.filter(p => p.cat === k.slug).sort((a, b) => b.sold - a.sold)[0];
      return `<div class="has-mega flex h-full items-center ${n > 6 ? 'max-[1439px]:hidden' : n > 4 ? 'max-xl:hidden' : ''}"><a class="flex h-full items-center gap-1 border-b-2 border-transparent px-1.5 hover:border-brand-500" href="${url(k.slug)}">${k.name}${icon('chevron', '!size-3 text-mute')}</a><div class="mega"><div class="wrap grid grid-cols-[2fr_1.2fr_1fr] gap-10 py-8"><div><p class="eyebrow mb-3">${k.name}</p><ul class="grid grid-cols-2 gap-x-6 gap-y-1">${k.subs.map(s => `<li><a class="side-link" href="${url(k.slug, s.slug)}">${s.name}</a></li>`).join('')}<li><a class="side-link !text-brand-700" href="${url(k.slug)}">Show all ${k.name}</a></li></ul></div><div><p class="eyebrow mb-3">Brands</p><div class="flex flex-wrap gap-2">${top.map(b => `<a class="chip" href="brand.html?brand=${encodeURIComponent(b)}">${esc(b)}</a>`).join('')}</div></div><a href="product.html?id=${hot.id}" class="rounded-xl2 bg-sand p-4 text-center"><img src="${hot.images[0]}" alt="" width="130" height="130" loading="lazy" class="mx-auto"><span class="mt-2 block text-xs">${esc(hot.name)}</span><strong class="text-ink">${money(hot.price)}</strong></a></div></div></div>`;
    }).join('') + `<a class="px-1.5 text-brand-700 min-[1440px]:hidden" href="categories.html">More</a><a class="pcb ml-auto" href="pc-builder.html" ${location.pathname.endsWith('pc-builder.html') ? 'aria-current="page"' : ''}><span class="pcb-ico">${icon('desktop')}</span><span class="pcb-text"><small>Build your PC</small><strong>PC Builder</strong></span></a><a class="btn btn-sm btn-dark" href="offers.html">Offers</a>`;
    $('[data-drawer-cats]').innerHTML = c.categories.map(k => `<details><summary class="flex items-center gap-3 py-3 text-sm font-medium text-ink">${icon(({ cpu: 'cpu', ups: 'ups', camera: 'camera', router: 'router', headphone: 'headphone', printer: 'printer', tablet: 'tablet', monitor: 'monitor', laptop: 'laptop', desktop: 'desktop' })[k.art], 'text-brand-700')}<span class="flex-1">${k.name}</span>${icon('chevron', '!size-4')}</summary><div class="grid pb-2 pl-8"><a class="side-link" href="${url(k.slug)}">All ${k.name}</a>${k.subs.map(s => `<a class="side-link" href="${url(k.slug, s.slug)}">${s.name}</a>`).join('')}</div></details>`).join('');
  }
  BT.init = BT.init || [];
  BT.init.push(() => {
    counts(); if (location.hash === '#cart') BT.actions.minicart(); menus().catch(() => BT.notify.toast('Could not load the catalog', 'error'));
    const img = $('[data-logo]'), fb = () => { img.src = img.dataset.fallback; };
    img.addEventListener('error', fb, { once: true }); if (img.complete && !img.naturalWidth) fb();
    const y = $('[data-year]'); if (y) y.textContent = new Date().getFullYear();
  });
})();
