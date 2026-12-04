(function () {
  const BT = window.BT, { $, $$, esc, icon, money, store, notify } = BT;
  const P = (BT.pages ||= {});
  const orderRows = l => l.length ? l.map(o => `<li class="card flex flex-wrap items-center gap-3 p-4"><div class="flex-1"><strong class="text-ink">#${o.no}</strong><p class="text-xs">${BT.date(o.at)} · ${o.items.length} item(s)</p></div><span class="badge ${BT.orders.badge(o)}">${BT.orders.status(o)}</span><strong class="text-ink">${money(o.total)}</strong><a class="btn btn-line btn-sm" href="account-order.html?no=${o.no}">Details</a></li>`).join('') : '<li class="card p-8 text-center">No orders yet. <a class="link" href="categories.html">Start shopping</a></li>';
  P.account = async () => {
    const signed = store.get('user', null), u = signed || store.get('previewProfile', BT.demo.user), view = $('[data-view]').dataset.view;
    BT.$$('[data-uname]').forEach(e => (e.textContent = u.name)); BT.avatar.paint();
    if (!signed) {
      $('[data-view]').insertAdjacentHTML('afterbegin', '<div class="mb-5 flex flex-wrap items-center gap-3 rounded-2xl border border-brand-200 bg-brand-50 p-4 text-sm" data-preview-note><p class="mr-auto text-ink"><strong>Preview mode.</strong> You are browsing as a guest with sample customer data.</p><button class="btn btn-primary btn-sm" data-action="demoLogin">Activate demo login</button><a class="btn btn-line btn-sm" href="login.html">Log in</a></div>');
      const out = $('[data-action=logout]'); out.dataset.action = 'demoLogin'; out.lastChild.textContent = 'Demo login';
    }
    BT.actions.logout = async () => { if (await notify.confirm('Log out?', 'You can sign back in at any time.', 'Log out')) { store.set('user', null); location.href = 'login.html'; } };
    const orders = store.get('orders', []);
    if (view === 'dashboard') { $('[data-stats]').innerHTML = [['Orders', orders.length, 'account-orders.html'], ['Wishlist', BT.wishlist.get().length, 'wishlist.html'], ['Compare', BT.compare.get().length, 'compare.html'], ['Saved PC builds', store.get('builds', []).length, 'pc-builder.html']].map(([n, v, h]) => `<a class="card corner p-5 pt-6" href="${h}"><strong class="font-display text-3xl text-ink">${v}</strong><span class="block text-sm">${n}</span></a>`).join(''); $('[data-orders]').innerHTML = orderRows(orders.slice(0, 3)); }
    if (view === 'orders') $('[data-orders]').innerHTML = orderRows(orders);
    if (view === 'order') {
      const current = () => BT.params().get('no') || store.get('orders', [])[0]?.no;
      const draw = () => { const o = store.get('orders', []).find(o => o.no === current()); $('[data-order]').innerHTML = o ? BT.orderDetail(o) + (BT.orders.canCancel(o) ? '<button class="btn btn-line mt-5" data-action="cancelOrder">Cancel order</button>' : '') : '<p class="card p-8">Order not found. <a class="link" href="account-orders.html">Back to orders</a></p>'; };
      BT.actions.cancelOrder = async () => { if (await notify.confirm('Cancel this order?', 'This cannot be undone.', 'Cancel order')) { store.set('orders', store.get('orders', []).map(o => (o.no === current() ? { ...o, cancelled: true } : o))); draw(); notify.toast('Order cancelled', 'info'); } };
      draw();
    }
    if (view === 'profile') $('[data-profile]').innerHTML = [['Full name', u.name], ['Email', u.email], ['Mobile number', u.phone], ['Default address', (a => (a ? BT.addressLine(a) : 'None saved'))(store.get('addresses', [])[0])]].map(([k, v]) => `<tr><th scope="row">${k}</th><td>${esc(v)}</td></tr>`).join('');
    if (view === 'profile-edit') { const f = $('form[data-form=profile]'); ['name', 'email', 'phone'].forEach(k => (f.elements[k].value = u[k] || '')); }
    if (view === 'settings') { const pf = store.get('prefs', { email: true, sms: false }); $('[name=email_offers]').checked = pf.email; $('[name=sms_updates]').checked = pf.sms; BT.actions.wipe = async () => { if (await notify.confirm('Reset demo data?', 'Your changes on this browser will be erased and the sample data restored.', 'Reset')) { Object.keys(localStorage).filter(k => k.startsWith('bt_')).forEach(k => localStorage.removeItem(k)); location.href = 'index.html'; } }; }
    if (view === 'addresses') {
      const f = $('form[data-form=address]'), places = await BT.locationSelects(f);
      const draw = () => { const l = store.get('addresses', []); $('[data-addresses]').innerHTML = l.length ? l.map(a => `<li class="card p-4 text-sm"><span class="badge badge-warn">${esc(a.label)}</span><p class="mt-2"><strong class="text-ink">${esc(a.name)}</strong><br>${esc(BT.addressLine(a))}<br>${esc(a.phone)}</p><div class="mt-3 flex gap-2"><button class="btn btn-line btn-sm" data-action="editAddr" data-id="${a.id}">Edit</button><button class="btn btn-line btn-sm" data-action="delAddr" data-id="${a.id}">Remove</button></div></li>`).join('') : '<li class="card p-6 text-sm">No saved addresses.</li>'; };
      BT.actions.editAddr = el => { const a = store.get('addresses', []).find(a => a.id === +el.dataset.id); Object.entries(a).forEach(([k, v]) => f.elements[k] && !['district', 'area'].includes(k) && (f.elements[k].value = v)); places.set(a.district, a.area); f.scrollIntoView({ behavior: 'smooth', block: 'center' }); };
      BT.actions.delAddr = async el => { if (await notify.confirm('Remove this address?', 'You can add it again later.', 'Remove')) { store.set('addresses', store.get('addresses', []).filter(a => a.id !== +el.dataset.id)); notify.toast('Address removed', 'info'); } };
      f.addEventListener('bt:success', () => (f.elements.id.value = ''));
      document.addEventListener('bt:change', e => e.detail === 'addresses' && draw()); draw();
    }
  };
})();
