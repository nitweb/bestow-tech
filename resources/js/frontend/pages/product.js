(function () {
  const BT = window.BT, { $, $$, esc, icon, money } = BT;
  (BT.pages ||= {}).product = async () => {
    const c = await BT.api.catalog(), p = await BT.api.product(BT.params().get('id') || 6);
    if (!p) { $('[data-pdp]').innerHTML = '<div class="py-24 text-center"><h1 class="text-3xl">Product not found</h1><a class="btn btn-primary mt-5" href="/categories">Browse categories</a></div>'; $('[data-pdp-more]').hidden = true; return; }
    BT.store.set('recent', [p.id, ...BT.store.get('recent', []).filter(i => i !== p.id)].slice(0, 8));
    document.title = `${p.name} | Bestow Tech BD`;
    const cat = c.categories.find(k => k.slug === p.cat), sub = cat.subs.find(s => s.slug === p.sub);
    const keys = Object.entries(p.specs);
    $('[data-pdp]').innerHTML = `<nav class="py-5 text-xs" aria-label="Breadcrumb"><a href="/">Home</a> / <a href="/category/${cat.slug}">${cat.name}</a> / <a href="/category/${cat.slug}/${sub.slug}">${sub.name}</a></nav>
<div class="grid gap-8 lg:grid-cols-[1.05fr_1fr]">
<div class="min-w-0 self-start lg:sticky lg:top-40"><div class="card relative aspect-square cursor-zoom-in overflow-hidden !bg-sand sm:aspect-[5/4]" data-zoom><img data-main src="${p.images[0]}" alt="${esc(p.name)}" width="600" height="600" class="size-full object-contain p-6 transition-transform duration-200" fetchpriority="high"><button type="button" class="btn btn-line btn-sm absolute bottom-3 right-3" data-action="lightbox">${icon('eye', '!size-4')}View larger</button></div>
<div class="mt-3 grid grid-cols-4 gap-3">${p.images.map((s, i) => `<button type="button" class="aspect-square rounded-2xl border-2 border-transparent bg-sand aria-pressed:border-brand-500" data-action="thumb" data-i="${i}" aria-pressed="${!i}" aria-label="Image ${i + 1}"><img src="${s}" alt="" width="120" height="120" class="size-full p-2"></button>`).join('')}</div>${p.demo ? '<p class="mt-2 text-xs text-mute">Demo product: illustrations are placeholders.</p>' : ''}</div>
<div class="min-w-0"><a class="eyebrow" href="/brand/${BT.slug(p.brand)}">${esc(p.brand)}</a><h1 class="mt-1 text-2xl sm:text-3xl">${esc(p.name)}</h1>
<div class="mt-2 flex flex-wrap items-center gap-3 text-sm">${p.reviews ? `${BT.stars(p.rating)}<a class="link" href="#reviews">${p.reviews} sample reviews</a>` : ''}<span>Model: <span class="text-ink">${p.sku}</span></span></div>
<div class="card mt-5 p-5"><div class="flex flex-wrap items-baseline gap-3"><span class="font-display text-3xl font-bold text-ink">${money(p.price)}</span>${p.oldPrice ? `<del>${money(p.oldPrice)}</del><span class="badge badge-sale">Save ${money(p.oldPrice - p.price)}</span>` : ''}</div>
<div class="mt-2 flex flex-wrap items-center gap-3 text-sm">${BT.stockBadge(p)}<span>EMI from <strong class="text-ink">${money(p.price / 12)}</strong>/month* · <a class="link" href="/emi-information">terms</a></span></div>
<div class="mt-5 flex flex-wrap gap-2"><label class="flex items-center gap-2 text-sm">Qty<input data-pqty type="number" min="1" max="${p.stock < 0 ? 2 : Math.max(1, p.stock)}" value="1" class="field !w-20"></label>
<button class="btn btn-line flex-1" data-action="add" data-useqty="1" data-id="${p.id}" ${p.stock === 0 ? 'disabled' : ''}>${icon('cart')}Add to cart</button><button class="btn btn-primary flex-1" data-action="buy" data-id="${p.id}" ${p.stock === 0 ? 'disabled' : ''}>${p.stock === 0 ? 'Sold out' : 'Buy now'}</button></div>
<div class="mt-3 flex flex-wrap gap-2"><button class="chip" data-action="wish" data-id="${p.id}" aria-pressed="${BT.wishlist.has(p.id)}">${icon('heart', '!size-4')}Wishlist</button><button class="chip" data-action="compare" data-id="${p.id}" aria-pressed="${BT.compare.has(p.id)}">${icon('compare', '!size-4')}Compare</button><button class="chip" data-action="shareProduct">${icon('share', '!size-4')}Share</button></div></div>
<h2 class="mt-7 text-lg">Key features</h2><ul class="mt-2 grid gap-1.5 text-sm">${keys.map(([k, v]) => `<li class="flex gap-2">${icon('check', '!size-4 text-brand-700 mt-1')}<span>${esc(k)}: <strong class="font-medium text-ink">${esc(v)}</strong></span></li>`).join('')}</ul>
<div class="mt-6 grid gap-3 sm:grid-cols-3">${[['shield', p.warranty ? p.warranty + ' warranty' : 'Warranty information', '/warranty-policy'], ['truck', 'Nationwide delivery', '/delivery-information'], ['refresh', 'Return policy', '/return-policy']].map(x => `<a href="${x[2]}" class="card flex items-center gap-2 p-3 text-xs font-medium text-ink">${icon(x[0], 'text-brand-700')}${x[1]}</a>`).join('')}</div></div></div>`;
    $('[data-spec]').innerHTML = [['Brand', p.brand], ['Model', p.sku], ...keys, ['Warranty', p.warranty]].map(([k, v]) => `<tr><th scope="row">${esc(k)}</th><td>${esc(v)}</td></tr>`).join('');
    if (p.description) $('[data-desc]').innerHTML = `<p class="whitespace-pre-line">${esc(p.description)}</p>`;
    else $('[data-desc]').innerHTML = `<p>The <strong>${esc(p.name)}</strong> is part of our ${esc(sub.name.toLowerCase())} range from ${esc(p.brand)}. It pairs ${keys.slice(0, 3).map(([k, v]) => `${esc(v)} (${esc(k.toLowerCase())})`).join(', ')} in a configuration suited to everyday work and play.</p><h3 class="mt-4 text-base">Highlights</h3><ul>${keys.map(([k, v]) => `<li>${esc(v)} ${esc(k.toLowerCase())}</li>`).join('')}${p.warranty ? `<li>${esc(p.warranty)} warranty support</li>` : ''}</ul>`;
    $('[data-warranty]').innerHTML = `<p>${p.warranty ? `This product carries a <strong>${esc(p.warranty)}</strong> warranty${p.demo ? ' (demo value)' : ''}.` : 'Ask us about warranty cover for this product.'} Keep your invoice and bring the product to either Agargaon branch. See the full <a class="link" href="/warranty-policy">warranty policy</a>.</p>`;
    /* Demo reviews are generated to match the product's sample average and count, and are labelled as samples. */
    const sample = (() => {
      const n = p.reviews, total = Math.round(p.rating * n), r = Array.from({ length: n }, () => Math.floor(total / n));
      for (let i = 0; i < total - r[0] * n; i++) r[i]++;
      for (let i = 0; i + 1 < n; i += 3) if (r[i] < 5 && r[i + 1] > 1) { r[i]++; r[i + 1]--; }
      const words = { 5: ['Excellent choice', 'Sample feedback: does everything expected and feels well made.'], 4: ['Very good overall', 'Sample feedback: solid performance with only minor things to improve.'], 3: ['Does the job', 'Sample feedback: acceptable for the price, with some limitations.'], 2: ['Expected more', 'Sample feedback: a few issues made it less satisfying.'], 1: ['Not for me', 'Sample feedback: it did not meet the need.'] };
      return r.map((v, i) => ({ id: `s${p.id}-${i}`, name: `Sample reviewer ${i + 1}`, rating: Math.max(1, Math.min(5, v)), title: words[v]?.[0], text: words[v]?.[1], at: Date.now() - (i + 2) * 864e5 * 3, helpful: (p.id + i * 5) % 9, sample: true }));
    })();
    let shown = 4;
    const reviews = () => {
      const mine = BT.store.get('myreviews', []).filter(r => r.product === p.id).map(r => ({ ...r, id: 'm' + r.at, helpful: 0 }));
      const all = [...mine, ...sample], avg = all.reduce((s, r) => s + r.rating, 0) / (all.length || 1), liked = BT.store.get('helpful', []);
      $('[data-rsummary]').innerHTML = `<div class="grid items-center gap-6 md:grid-cols-[200px_1fr_auto]"><div class="rounded-2xl bg-brand-50 p-5 text-center"><strong class="font-display text-5xl text-ink" data-ravg>${avg.toFixed(1)}</strong><div class="mt-1">${BT.stars(avg)}</div><p class="mt-1 text-xs" data-rcount>${all.length} reviews</p></div><ul class="grid gap-1.5">${[5, 4, 3, 2, 1].map(k => { const n = all.filter(r => r.rating === k).length; return `<li class="flex items-center gap-3 text-xs"><span class="w-10 text-ink">${k} ★</span><span class="h-2 flex-1 overflow-hidden rounded-full bg-sand"><span class="block h-full rounded-full bg-brand-500" style="width:${n / (all.length || 1) * 100}%"></span></span><span class="w-7 text-right tabular-nums">${n}</span></li>`; }).join('')}</ul><a class="btn btn-dark" href="#write-review">Write a review</a></div>`;
      $('[data-reviews]').innerHTML = all.slice(0, shown).map(r => `<li class="card p-5"><div class="flex items-start gap-3"><span class="avatar size-10 text-sm">${r.sample ? 'S' : esc(r.name[0].toUpperCase())}</span><div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-x-2"><strong class="text-sm text-ink">${esc(r.name)}</strong><span class="badge badge-warn">${r.sample ? 'Sample' : 'Your demo review'}</span></div><p class="text-xs text-mute">${BT.date(r.at)}</p></div>${BT.stars(r.rating)}</div>${r.title ? `<h4 class="mt-3 text-sm font-semibold text-ink">${esc(r.title)}</h4>` : ''}<p class="mt-1 break-words text-sm">${esc(r.text)}</p><button type="button" class="chip mt-3" data-action="helpful" data-id="${r.id}" aria-pressed="${liked.includes(r.id)}">${icon('check', '!size-3.5')}Helpful (${r.helpful + (liked.includes(r.id) ? 1 : 0)})</button></li>`).join('');
      $('[data-action=moreReviews]').hidden = shown >= all.length;
    };
    BT.actions.moreReviews = () => { shown += 4; reviews(); };
    BT.actions.helpful = el => { const l = BT.store.get('helpful', []), id = el.dataset.id; BT.store.set('helpful', l.includes(id) ? l.filter(x => x !== id) : [...l, id]); reviews(); };
    const who = () => { const u = BT.store.get('user', null); if (u && !$('[name=name]', $('#write-review')).value) $('[name=name]', $('#write-review')).value = u.name; $('[data-reviewas]').textContent = u ? `Posting with your demo account (${u.email}).` : 'You are posting as a guest. This demo saves reviews in this browser only.'; };
    reviews(); $('[name=product]').value = p.id; $('[name=product]').defaultValue = p.id; who();
    $('#write-review').addEventListener('reset', () => setTimeout(who));
    document.addEventListener('bt:change', e => { if (e.detail === 'myreviews') { shown = Math.max(shown, 4); reviews(); } if (e.detail === 'user') who(); });
    const others = c.products.filter(x => x.id !== p.id);
    const pairs = { laptop: ['mouse', 'headphone'], desktop: ['monitor', 'keyboard'], processor: ['motherboard', 'cpu-cooler'], motherboard: ['processor', 'ram'], 'graphics-card': ['power-supply', 'casing'], monitor: ['keyboard', 'speaker'] };
    const want = pairs[p.sub] || pairs[p.cat] || ['mouse', 'ups'];
    const bundle = [p, ...want.map(s => others.find(x => x.stock > 0 && (x.sub === s || x.cat === s) && (!p.compat?.socket || !x.compat?.socket || x.compat.socket === p.compat.socket) && (s !== 'ram' || !p.compat?.mem || [p.compat.mem].flat().includes(x.compat?.mem)) && (s !== 'cpu-cooler' || x.compat?.sockets?.includes(p.compat?.socket)))).filter(Boolean)].filter(x => x.stock !== 0);
    const fbt = $('[data-fbt]');
    fbt.innerHTML = `<div class="grid gap-3 md:grid-cols-3">${bundle.map(x => `<label class="card flex cursor-pointer items-center gap-3 p-3"><input type="checkbox" checked value="${x.id}" class="size-4 accent-[#f7941e]"><img src="${x.images[0]}" alt="" width="64" height="64" loading="lazy" class="rounded-lg bg-sand"><span class="min-w-0 text-sm"><span class="line-clamp-2 text-ink">${esc(x.name)}</span><strong class="text-ink">${money(x.price)}</strong></span></label>`).join('')}</div><div class="mt-4 flex flex-wrap items-center gap-4"><p>Bundle total: <strong class="font-display text-xl text-ink" data-fbt-total></strong></p><button class="btn btn-dark" data-action="addBundle">Add selected to cart</button></div>`;
    const picked = () => $$('input:checked', fbt).map(i => bundle.find(x => x.id === +i.value));
    const sum = () => ($('[data-fbt-total]').textContent = money(picked().reduce((s, x) => s + x.price, 0))); fbt.onchange = sum; sum();
    BT.actions.addBundle = async () => { const l = picked(); if (!l.length) return BT.notify.toast('Select at least one item', 'warning'); let n = 0; for (const x of l) n += +(await BT.cart.add(x.id, 1, true)); if (n) BT.notify.toast(`${n} item${n > 1 ? 's' : ''} added to cart`); };
    $('[data-related]').innerHTML = others.filter(x => x.sub === p.sub).slice(0, 8).map(BT.card).join('');
    $('[data-similar]').innerHTML = others.filter(x => x.cat === p.cat).sort((a, b) => Math.abs(a.price - p.price) - Math.abs(b.price - p.price)).slice(0, 8).map(BT.card).join('');
    const zoom = $('[data-zoom]'), img = $('[data-main]'); let cur = 0;
    zoom.onpointermove = e => { if (e.pointerType !== 'mouse' || e.target.closest('button')) return; const r = zoom.getBoundingClientRect(); img.style.transformOrigin = `${(e.clientX - r.left) / r.width * 100}% ${(e.clientY - r.top) / r.height * 100}%`; img.style.transform = 'scale(2.2)'; };
    zoom.onpointerleave = () => (img.style.transform = '');
    const show = i => { cur = (i + p.images.length) % p.images.length; img.src = p.images[cur]; $$('[data-action=thumb]').forEach((b, k) => b.setAttribute('aria-pressed', k === cur)); const l = $('[data-lb] img'); l.src = p.images[cur]; };
    BT.actions.thumb = el => show(+el.dataset.i);
    BT.actions.lightbox = () => { show(cur); $('[data-lb]').showModal(); }; BT.actions.lbStep = el => show(cur + +el.dataset.step); BT.actions.lbClose = () => $('[data-lb]').close();
    let x0; zoom.ontouchstart = e => (x0 = e.touches[0].clientX); zoom.ontouchend = e => { const d = e.changedTouches[0].clientX - x0; if (Math.abs(d) > 40) show(cur + (d < 0 ? 1 : -1)); };
    BT.actions.shareProduct = () => BT.share(p.name, location.href);
  };
})();
