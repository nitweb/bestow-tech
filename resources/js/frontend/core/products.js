/* Product card component (maps to a Blade component: <x-product-card>) */
(function () {
  const BT = window.BT, { esc, money, icon } = BT;
  BT.card = p => {
    const off = p.oldPrice ? Math.round((1 - p.price / p.oldPrice) * 100) : 0;
    return `<article class="pcard" data-pid="${p.id}">
<div class="pcard-img"><a href="/product/${p.slug || p.id}" aria-label="${esc(p.name)}"><img src="${p.images[0]}" alt="${esc(p.name)}" width="600" height="600" loading="lazy" decoding="async"></a>
${off ? `<span class="badge badge-sale absolute left-2 top-2">−${off}%</span>` : p.isNew ? '<span class="badge absolute left-2 top-2 bg-ink text-white">New</span>' : ''}
<div class="absolute right-1.5 top-1.5 grid gap-1"><button type="button" class="icon-btn !size-9 bg-white/90 aria-pressed:!bg-accent-600 aria-pressed:!text-white" data-action="wish" data-id="${p.id}" aria-pressed="${BT.wishlist.has(p.id)}" aria-label="Wishlist">${icon('heart', '!size-4')}</button><button type="button" class="icon-btn !size-9 bg-white/90 aria-pressed:!bg-ink aria-pressed:!text-white" data-action="compare" data-id="${p.id}" aria-pressed="${BT.compare.has(p.id)}" aria-label="Compare">${icon('compare', '!size-4')}</button></div></div>
<div class="flex min-w-0 flex-1 flex-col px-1 pt-3"><div class="flex flex-wrap items-center justify-between gap-1"><span class="text-[11px] font-semibold uppercase tracking-wider text-mute">${esc(p.brand)}</span>${p.reviews ? BT.stars(p.rating) : ''}</div>
<h3 class="mt-1 line-clamp-2 min-h-[2.6em] font-sans text-[13.5px] font-medium sm:text-[15px]"><a class="hover:text-brand-700" href="/product/${p.slug || p.id}">${esc(p.name)}</a></h3>
<ul class="pcard-specs mt-2 hidden text-sm">${Object.entries(p.specs).slice(0, 4).map(([k, v]) => `<li>${esc(k)}: <span class="text-ink">${esc(v)}</span></li>`).join('')}</ul>
<div class="mt-auto pt-3"><div class="flex flex-wrap items-baseline gap-x-2"><span class="font-display text-base font-bold text-ink sm:text-lg">${money(p.price)}</span>${off ? `<del class="text-xs text-mute">${money(p.oldPrice)}</del>` : ''}</div><div class="mt-1">${BT.stockBadge(p)}</div>
<button type="button" class="btn btn-line btn-sm mt-3 w-full" data-action="add" data-id="${p.id}" ${p.stock === 0 ? 'disabled' : ''}>${icon('cart', '!size-4')}${p.stock === 0 ? 'Sold out' : p.stock < 0 ? 'Pre-order' : 'Add to cart'}</button></div></div></article>`;
  };
  BT.skeletons = n => Array.from({ length: n }, () => '<div class="skeleton aspect-[3/5]" data-skel></div>').join('');
})();
