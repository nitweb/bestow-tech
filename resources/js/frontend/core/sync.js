/* Keeps a signed-in customer's cart, wishlist and comparison in the database. localStorage is the
   working copy; guests stay in the browser only, and their lists join the account when they sign in. */
(function () {
  const BT = window.BT, { store } = BT;
  const me = JSON.parse(document.body.dataset.user || 'null');
  const KEYS = ['cart', 'wishlist', 'compare'];
  let applying = false, sending = null, ready = false;
  const pending = new Set(store.get('unsynced', []));

  const read = key => (key === 'wishlist' ? store.get('wishlists', {})[me.email] || [] : store.get(key, []));
  const payload = keys => Object.fromEntries(keys.map(k => [k, read(k)]));
  const remember = () => store.set('unsynced', [...pending]);
  function apply(lists) {
    applying = true;
    KEYS.filter(k => !pending.has(k)).forEach(k => {
      if (JSON.stringify(read(k)) === JSON.stringify(lists[k])) return;
      if (k !== 'wishlist') return store.set(k, lists[k]);
      store.set('wishlists', { ...store.get('wishlists', {}), [me.email]: lists[k] });
      document.dispatchEvent(new CustomEvent('bt:change', { detail: 'wishlist' }));
    });
    applying = false;
  }
  async function send(path, method, body) {
    const r = await fetch(path, { method, keepalive: true, headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '' }, body: JSON.stringify(body) });
    if (!r.ok) throw new Error('Not saved');
    return r.json();
  }
  /* One request at a time, so an older save can never overwrite a newer one. */
  function flush() {
    if (!ready || sending || !pending.size) return;
    const keys = [...pending]; pending.clear();
    sending = send('/shop/lists', 'PUT', payload(keys))
      .then(lists => { remember(); sending = null; apply(lists); flush(); })
      .catch(() => { keys.forEach(k => pending.add(k)); remember(); sending = null; });
  }

  if (!me) {
    /* Signed out: the next person on this browser must not see the account's lists. */
    if (store.get('owner', null)) ['owner', 'cart', 'compare', 'coupon', 'buynow', 'unsynced'].forEach(k => { try { localStorage.removeItem('bt_' + k); } catch {} });
    return;
  }

  document.addEventListener('bt:change', e => {
    if (applying || !KEYS.includes(e.detail)) return;
    pending.add(e.detail); remember(); queueMicrotask(flush);
  });
  addEventListener('pagehide', () => { if (sending && pending.size) send('/shop/lists', 'PUT', payload([...pending])).catch(() => {}); });

  BT.sync = {
    async start() {
      const owner = store.get('owner', null);
      if (owner === me.email) { ready = true; apply(me.lists); return flush(); }
      /* First visit after signing in. Lists left by a different account are never merged. */
      const guest = payload(KEYS);
      if (owner) { guest.cart = []; guest.compare = []; ['coupon', 'buynow'].forEach(k => store.set(k, null)); }
      pending.clear(); remember();
      try { const lists = await send('/shop/lists/merge', 'POST', guest); store.set('owner', me.email); ready = true; apply(lists); flush(); }
      catch { BT.notify.toast('Your saved cart could not be loaded. Reload to try again.', 'error'); }
    },
  };
})();
