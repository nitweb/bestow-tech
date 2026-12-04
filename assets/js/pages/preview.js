(function () {
  const BT = window.BT, { $, store, notify } = BT;
  (BT.pages ||= {}).preview = async () => {
    const who = () => { const u = store.get('user', null); $('[data-who]').textContent = u ? `signed in as ${u.name}` : 'guest'; };
    BT.actions.pvLogin = () => { BT.demo.login(); notify.toast('Demo login active'); };
    BT.actions.pvLogout = () => { store.set('user', null); notify.toast('You are now browsing as a guest', 'info'); };
    BT.actions.pvReset = async () => { if (await notify.confirm('Reset all demo data?', 'Cart, orders, lists and account changes will be restored to the sample state.', 'Reset')) { Object.keys(localStorage).filter(k => k.startsWith('bt_')).forEach(k => localStorage.removeItem(k)); location.reload(); } };
    BT.actions.pvModals = async () => { await notify.success('Success state', 'Shown after important submissions.'); await notify.error('Error state', 'Shown when something fails.'); await notify.warning('Warning state', 'Shown when attention is needed.'); await notify.info('Information state', 'Shown for helpful notes.'); await notify.confirm('Confirmation state', 'Shown before destructive actions.'); notify.toast('Top-right toast'); };
    document.addEventListener('bt:change', e => e.detail === 'user' && who()); who();
    const c = await BT.api.catalog(), pick = (k, n) => `${k}-${c.products.find(p => p.name.startsWith(n)).id}`;
    $('[data-sample-build]').href = 'pc-builder.html?build=' + [pick('cpu', 'AMD Ryzen 5 7600'), pick('board', 'Asus Prime B650M'), pick('ram', 'Kingston Fury'), pick('gpu', 'Gigabyte GeForce RTX 4060'), pick('ssd', 'WD Black'), pick('psu', 'Corsair CX550'), pick('cooler', 'DeepCool AG400'), pick('case', 'Corsair 4000D'), pick('monitor', 'MSI G274F')].join(',');
  };
})();
