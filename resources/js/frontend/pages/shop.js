/* Cart, checkout, order success, tracking, wishlist, compare */
(function () {
  const BT = window.BT, { $, $$, esc, icon, money, store, notify } = BT;
  const P = (BT.pages ||= {});
  const sample = '<div class="pb-8 text-center"><button type="button" class="btn btn-line" data-action="sampleCart">Preview with sample items</button></div>';
  const pick = async names => { const c = await BT.api.catalog(); return names.map(n => c.products.find(p => p.name.startsWith(n)).id); };
  BT.actions.sampleCart = async () => { for (const id of await pick(['Asus TUF Gaming A15', 'Logitech G102'])) await BT.cart.add(id, 1, true); notify.toast('Sample items added to cart'); };
  BT.actions.sampleCompare = async () => { store.set('compare', await pick(['Asus TUF Gaming A15', 'Lenovo LOQ', 'MSI Katana'])); notify.toast('Sample comparison loaded'); };
  /* Shared coupon box (cart page and cart checkout). Not a <form>, so it can sit inside the order form. */
  const couponBox = (root, redraw) => {
    const input = $('input', root), btn = $('[data-apply]', root);
    const apply = async () => {
      const code = input.value.trim(); if (!code) { input.focus(); return notify.toast('Enter a coupon code', 'warning'); }
      btn.disabled = true;
      try { await BT.cart.coupon(code); input.value = ''; await redraw(); await notify.success('Coupon applied', `${code.toUpperCase()} has been added to your order.`); }
      catch (x) { notify.error('Coupon not applied', x.message); }
      btn.disabled = false;
    };
    btn.addEventListener('click', apply);
    input.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); apply(); } });
    BT.actions.dropCoupon = () => { store.set('coupon', null); redraw(); notify.toast('Coupon removed', 'info'); };
    return t => { const code = t.code || t.pending; $('[data-coupon-on]', root).innerHTML = code ? `<p class="flex items-center gap-2 rounded-xl border px-3 py-2 text-sm ${t.code ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-brand-200 bg-brand-50 text-ink'}">${icon('tag', '!size-4')}<span class="mr-auto"><strong>${esc(code)}</strong> ${t.code ? 'applied' : 'saved, but the minimum spend is not met'}</span><button type="button" class="link text-xs" data-action="dropCoupon">Remove</button></p>` : ''; };
  };
  P.cart = async () => {
    let showCoupon;
    const draw = async () => {
      const t = await BT.cart.totals();
      $('[data-cart]').hidden = !t.lines.length; $('[data-cart-empty]').hidden = !!t.lines.length;
      $('[data-cart-items]').innerHTML = t.lines.map(BT.cart.row).join('');
      const n = t.lines.reduce((s, x) => s + x.qty, 0); $('[data-cart-count]').textContent = `${n} item${n === 1 ? '' : 's'}`;
      $('[data-summary]').innerHTML = BT.cart.summary(t); showCoupon(t);
    };
    showCoupon = couponBox($('[data-couponbox]'), draw);
    $('[data-cart-empty]').innerHTML = BT.cart.empty() + sample;
    BT.actions.clearCart = async () => { if (await notify.confirm('Empty your cart?', 'All items will be removed.', 'Empty cart')) { store.set('cart', []); store.set('coupon', null); notify.toast('Cart cleared', 'info'); } };
    document.addEventListener('bt:change', e => ['cart', 'coupon'].includes(e.detail) && draw()); await draw();
  };
  P.checkout = async () => {
    const form = $('form[data-form=order]'), params = BT.params(), buy = params.get('mode') === 'buy';
    form.elements.mode.value = buy ? 'buy' : 'cart'; form.elements.mode.defaultValue = form.elements.mode.value;
    if (buy && params.get('id')) { const p = await BT.api.product(params.get('id')); if (p && p.stock !== 0) store.set('buynow', { id: p.id, qty: 1 }); }
    let showCoupon;
    const draw = async () => {
      const t = await BT.cart.totals({ mode: buy ? 'buy' : 'cart', district: form.elements.district.value });
      $('[data-checkout]').hidden = !t.lines.length; $('[data-cart-empty]').hidden = !!t.lines.length;
      $('[data-lines]').innerHTML = t.lines.map(x => `<li class="flex items-center gap-3"><img src="${x.p.images[0]}" alt="" width="56" height="56" class="rounded-xl bg-sand"><span class="min-w-0 flex-1 text-sm"><span class="line-clamp-2 font-medium text-ink">${esc(x.p.name)}</span><span class="text-xs text-mute">${money(x.p.price)} × ${x.qty}</span></span><span class="money text-sm font-semibold text-ink">${money(x.p.price * x.qty)}</span></li>`).join('');
      if (buy && t.lines[0]) $('[data-buyqty]').textContent = t.lines[0].qty;
      $('[data-summary]').innerHTML = BT.cart.summary({ ...t, shipHint: 'Select a district' }); showCoupon?.(t);
      $('[data-zonebox]').innerHTML = t.zone ? `${icon('truck')}<span class="mr-auto"><strong class="block text-ink">${t.zone.label}</strong><span class="text-xs">Delivery charge for ${esc(form.elements.district.value)}</span></span><strong class="money text-lg text-ink">${money(t.zone.charge)}</strong>` : `${icon('truck')}<span class="text-sm">Select your district to see the delivery charge.</span>`;
    };
    if (buy) {
      $('[data-couponbox]').remove(); $('[data-buybar]').hidden = false; $('[data-title]').textContent = 'Buy Now Checkout'; $('[data-ordertitle]').textContent = 'Your item';
      BT.actions.buyStep = async el => { const one = store.get('buynow', null); if (!one) return; const p = await BT.api.product(one.id), max = p.stock < 0 ? 2 : p.stock, q = one.qty + +el.dataset.step; if (q > max) return notify.toast(`Only ${max} available`, 'warning'); if (q > 0) { store.set('buynow', { ...one, qty: q }); draw(); } };
    } else showCoupon = couponBox($('[data-couponbox]'), () => draw());
    $('[data-cart-empty]').innerHTML = buy ? BT.cart.empty('No item selected', 'Choose “Buy now” on a product page to check out a single item.') : BT.cart.empty() + sample;
    const places = await BT.locationSelects(form, draw);
    const u = store.get('user', null), a = u && store.get('addresses', [])[0];
    const fill = o => Object.entries(o).forEach(([k, v]) => form.elements[k] && v && (form.elements[k].value = v));
    if (u) fill(u); if (a) { fill({ name: a.name, phone: a.phone, address: a.address }); places.set(a.district, a.area); }
    document.addEventListener('bt:change', e => e.detail === 'cart' && !buy && draw());
    await draw();
  };
  BT.timeline = o => {
    if (o.cancelled) return '<p class="badge badge-no">This order was cancelled</p>';
    const at = BT.orders.stage(o);
    return `<ol class="track" aria-label="Order progress">${BT.orders.steps.map((s, i) => { const state = i === at ? 'current' : i < at ? 'done' : 'todo'; return `<li class="track-step is-${state}" ${i === at ? 'aria-current="step"' : ''} style="--i:${i}"><span class="track-dot">${i <= at ? icon('check') : ''}</span>${icon(s.icon, 'track-icon')}<span class="track-label">${s.label}</span><span class="sr-only">${i <= at ? 'completed' : 'upcoming'}</span></li>`; }).join('')}</ol>`;
  };
  BT.orderDetail = o => {
    const c = o.customer, district = c.district || c.city || '—', zone = o.zone || BT.delivery.quote(c.district)?.label || '';
    const stat = (k, v) => `<div class="stat"><dt>${k}</dt><dd>${v}</dd></div>`;
    const info = (k, v) => `<div class="flex justify-between gap-4 border-b border-line py-2.5 last:border-0"><dt class="shrink-0 text-mute">${k}</dt><dd class="text-right text-ink">${v}</dd></div>`;
    return `<article class="card overflow-hidden" data-orderno="${esc(o.no)}"><header class="flex flex-wrap items-center justify-between gap-3 border-b border-line bg-paper px-5 py-4 sm:px-7"><div><p class="eyebrow">${o.demo ? 'Demo order' : 'Order'}</p><h2 class="text-xl sm:text-2xl">#${esc(o.no)}</h2></div><span class="badge ${BT.orders.badge(o)}" data-status-badge>${BT.orders.status(o)}</span></header><div class="px-3 py-7 sm:px-7">${BT.timeline(o)}</div><dl class="grid grid-cols-2 gap-px border-t border-line bg-line lg:grid-cols-5">${stat('Order date', BT.date(o.at))}${stat('Order status', BT.orders.status(o))}${stat('Payment status', `${BT.orders.payment(o)}<small>${esc(o.payment)}</small>`)}${stat('Delivery charge', money(o.shipping))}${stat('Total amount', money(o.total))}</dl></article><div class="mt-5 grid items-start gap-5 xl:grid-cols-[1.4fr_1fr]"><section class="card p-5"><h3 class="text-base">Ordered products</h3><ul class="mt-2 divide-y divide-line">${o.items.map(i => `<li class="flex items-center gap-3 py-3.5"><img src="${i.img}" alt="" width="68" height="68" class="rounded-xl bg-sand"><div class="min-w-0 flex-1"><a href="/product/${i.slug || i.id}" class="line-clamp-2 text-sm font-medium text-ink">${esc(i.name)}</a><p class="text-xs text-mute">Qty ${i.qty} × ${money(i.price)}</p></div><strong class="money text-sm text-ink">${money(i.price * i.qty)}</strong></li>`).join('')}</ul><div class="border-t border-line pt-4">${BT.cart.summary({ subtotal: o.subtotal, saved: 0, code: o.coupon, discount: o.discount, zone, shipping: o.shipping, total: o.total })}</div></section><section class="card p-5 text-sm"><h3 class="flex items-center gap-2 text-base">${icon('pin')} Delivery information</h3><dl class="mt-2">${info('Name', esc(c.name))}${info('Phone', esc(c.phone))}${c.email ? info('Email', `<span class="break-all">${esc(c.email)}</span>`) : ''}${info('District', esc(district))}${info('Area / Thana', esc(c.area || '—'))}${info('Street address', esc(c.address))}${info('Delivery zone', esc(zone || '—'))}${info('Delivery charge', money(o.shipping))}${o.note ? info('Order note', esc(o.note)) : ''}</dl></section></div>`;
  };
  P.success = () => { const no = BT.params().get('no'), all = store.get('orders', []), o = no ? all.find(o => o.no === no) : all[0]; $('[data-order]').innerHTML = o ? BT.orderDetail(o) : '<p class="card p-8 text-center">We could not find that order on this device. <a class="link" href="/track-order">Track an order</a></p>'; $('[data-ok]').hidden = !o; };
  P.track = () => {
    const out = $('[data-order]'), f = $('form[data-form=track]');
    const intro = out.innerHTML;
    BT.actions.sampleTrack = el => { const o = store.get('orders', []).find(o => o.no === (el.dataset.no || 'BTDEMO003')) || store.get('orders', [])[0]; if (!o) return notify.toast('Place a demo order first', 'info'); f.elements.order.value = o.no; f.elements.contact.value = o.customer.phone; f.requestSubmit(); };
    BT.mock.track = d => {
      const digits = s => String(s).replace(/\D/g, '').slice(-11), v = d.contact.trim().toLowerCase(), no = d.order.trim().replace('#', '').toLowerCase();
      const o = store.get('orders', []).find(o => o.no.toLowerCase() === no && (v.includes('@') ? String(o.customer.email || '').toLowerCase() === v : digits(v).length === 11 && digits(o.customer.phone) === digits(v)));
      if (!o) throw new Error('No order matches that Order ID with this phone or email.'); return o;
    };
    BT.forms.handlers.track = { ok: ['Order found', 'The latest status is shown below.'], keep: true, fail: 'Order not found' };
    f.addEventListener('bt:success', e => { out.innerHTML = BT.orderDetail(e.detail); });
    f.addEventListener('bt:error', e => { out.innerHTML = `<div class="card px-6 py-12 text-center" data-notfound><span class="mx-auto grid size-16 place-items-center rounded-2xl bg-red-50 text-accent-600">${icon('search', '!size-7')}</span><h2 class="mt-4 text-xl">We could not find that order</h2><p class="mx-auto mt-2 max-w-md text-sm">${esc(e.detail)} Check the Order ID on your confirmation and use the same phone number or email entered at checkout.</p><div class="mt-5 flex flex-wrap justify-center gap-2"><button type="button" class="btn btn-primary btn-sm" data-action="sampleTrack">Track a sample order</button><a class="btn btn-line btn-sm" href="/contact-us">Contact us</a></div></div>`; });
    f.addEventListener('input', () => { if ($('[data-notfound]', out)) out.innerHTML = intro; });
    const q = BT.params().get('order'); if (q) f.elements.order.value = q;
  };
  P.wishlist = async () => {
    const draw = async () => {
      const guest = !store.get('user', null), l = await BT.api.byIds(BT.wishlist.get());
      $('[data-guest]').hidden = !guest; $('[data-grid]').innerHTML = l.map(BT.card).join(''); $('[data-empty]').hidden = guest || !!l.length; $('[data-tools]').hidden = !l.length;
      if (guest) $('[data-sample]').innerHTML = (await BT.api.byIds(await pick(['Asus Zenbook', 'Sony WH-CH720N', 'MSI G274F', 'Apple Watch']))).map(BT.card).join('');
    };
    BT.actions.wishAll = async () => { let n = 0; for (const id of BT.wishlist.get()) n += +(await BT.cart.add(id, 1, true)); notify.toast(n ? `${n} item(s) added to cart` : 'Nothing could be added', n ? 'success' : 'warning'); };
    BT.actions.wishClear = async () => { if (await notify.confirm('Clear your wishlist?', 'All saved products will be removed.', 'Clear')) { BT.wishlist.clear(); notify.toast('Wishlist cleared', 'info'); } };
    document.addEventListener('bt:change', e => ['wishlist', 'user'].includes(e.detail) && draw()); await draw();
  };
  P.compare = async () => {
    let diff = false;
    const draw = async () => {
      const l = await BT.api.byIds(BT.compare.get()); $('[data-empty]').hidden = !!l.length; $('[data-cmp]').hidden = !l.length; if (!l.length) return;
      const keys = [...new Set(l.flatMap(p => Object.keys(p.specs)))];
      const rows = [['Price', p => money(p.price)], ['Brand', p => p.brand], ['Availability', p => (p.stock > 0 ? 'In stock' : p.stock < 0 ? 'Pre-order' : 'Out of stock')], ['Rating (demo)', p => p.rating], ['Warranty', p => p.warranty], ...keys.map(k => [k, p => p.specs[k] || '—'])].filter(([, fn]) => !diff || new Set(l.map(fn)).size > 1);
      $('[data-table]').innerHTML = `<thead><tr><td class="w-32 sm:w-44"></td>${l.map(p => `<th scope="col" class="min-w-44 p-3 align-top text-left"><div class="relative"><img src="${p.images[0]}" alt="" width="140" height="140" class="rounded-2xl bg-sand"><button class="icon-btn absolute right-0 top-0 bg-white" data-action="compare" data-id="${p.id}" aria-label="Remove">${icon('x', '!size-4')}</button></div><a class="mt-2 block text-sm font-medium text-ink" href="/product/${p.slug || p.id}">${esc(p.name)}</a><button class="btn btn-primary btn-sm mt-2" data-action="add" data-id="${p.id}" ${p.stock === 0 ? 'disabled' : ''}>Add to cart</button></th>`).join('')}</tr></thead><tbody>${rows.map(([n, fn]) => `<tr class="border-t border-line"><th scope="row" class="p-3 text-left text-sm font-medium text-mute">${esc(n)}</th>${l.map(p => `<td class="p-3 text-sm text-ink">${esc(fn(p))}</td>`).join('')}</tr>`).join('')}</tbody>`;
    };
    $('[data-diff]').onchange = e => { diff = e.target.checked; draw(); };
    BT.actions.cmpClear = async () => { if (await notify.confirm('Clear comparison?', 'All products will be removed from the table.', 'Clear')) { store.set('compare', []); notify.toast('Comparison cleared', 'info'); } };
    document.addEventListener('bt:change', e => e.detail === 'compare' && draw()); await draw();
  };
})();
