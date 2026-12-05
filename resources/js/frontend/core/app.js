/* Boot: shared components first, then the page module. */
(function () {
  const BT = window.BT;
  /* Laravel is the authority on who is signed in. Cart, wishlist and compare stay in the browser until Phase 6. */
  const syncCustomer = () => {
    const me = JSON.parse(document.body.dataset.user || 'null'), was = BT.store.get('user', null);
    BT.store.set('user', me ? { name: me.name, email: me.email, phone: me.phone, avatar: me.avatar } : null);
    if (me) BT.store.set('addresses', me.addresses);
    else if (was) BT.store.set('addresses', []);
    document.querySelectorAll('[data-count-text="wishlist"]').forEach(e => (e.textContent = BT.wishlist.get().length));
  };
  const start = async () => {
    try { await BT.demo.seed(); } catch (e) { console.warn('Demo data not seeded', e); }
    syncCustomer();
    await BT.sync?.start();
    BT.init.forEach(f => f());
    const page = BT.pages?.[document.body.dataset.page];
    const flash = document.querySelector('[data-flash]');
    if (flash) BT.notify.toast(flash.dataset.flash, flash.dataset.flashType);
    if (page) Promise.resolve(page()).catch(e => { console.error(e); BT.notify.toast('This page could not load its data', 'error'); });
  };
  document.readyState === 'complete' ? start() : addEventListener('DOMContentLoaded', start, { once: true });
})();
