/* Wishlist is account-based: guests are asked to sign in. Stored per account in localStorage. */
(function () {
  const BT = window.BT, { store, notify } = BT;
  const user = () => store.get('user', null);
  const save = (email, list) => { store.set('wishlists', { ...store.get('wishlists', {}), [email]: list }); document.dispatchEvent(new CustomEvent('bt:change', { detail: 'wishlist' })); };
  const w = BT.wishlist = {
    get: () => (user() ? store.get('wishlists', {})[user().email] || [] : []),
    has: id => w.get().includes(+id),
    toggle(id) {
      id = +id; if (!user()) return w.askLogin(id);
      const l = w.get(), on = l.includes(id); save(user().email, on ? l.filter(x => x !== id) : [...l, id]);
      notify.toast(on ? 'Product removed from wishlist' : 'Product added to wishlist', on ? 'info' : 'success');
    },
    clear() { if (user()) save(user().email, []); },
    async askLogin(id) {
      const v = await notify.choose('Login required', 'Please log in or create an account to save products to your wishlist.', [['login', 'Log in', 'btn-primary'], ['register', 'Create account', 'btn-dark'], ['demo', 'Use demo login (preview)', 'btn-line']]);
      if (v === 'demo') { if (id) store.set('pendingWish', id); BT.demo.login(); notify.toast(id ? 'Demo login active. Product added to wishlist' : 'Demo login active'); }
      else if (v) { if (id) store.set('pendingWish', id); location.href = v + '.html'; }
    },
  };
  /* Complete the action the guest started. Silent, so it never replaces an open dialog. */
  document.addEventListener('bt:change', e => {
    const id = e.detail === 'user' && user() && store.get('pendingWish', null); if (!id) return;
    store.set('pendingWish', null); if (!w.has(id)) save(user().email, [...w.get(), id]);
  });
  BT.actions.wish = el => w.toggle(el.dataset.id);
  BT.actions.wishLogin = () => w.askLogin();
  BT.actions.demoLogin = async () => { BT.demo.login(); await notify.success('Demo login active', 'You are signed in as Demo Customer.'); /(login|register|forgot-password)/.test(location.pathname) ? (location.href = 'account.html') : location.reload(); };
})();
