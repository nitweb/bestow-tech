/* The signed-in customer's photo, shown in the header. Uploading happens on the account pages (Laravel). */
(function () {
  const BT = window.BT, { store } = BT;
  BT.avatar = {
    get: () => store.get('user', null)?.avatar || '',
    html: (name = '') => { const s = BT.avatar.get(); return s ? `<img src="${BT.esc(s)}" alt="Profile photo">` : `<span aria-hidden="true">${BT.esc(name.trim().split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase() || '?')}</span>`; },
  };
  function paint() {
    document.querySelectorAll('[data-headavatar]').forEach(e => { const s = BT.avatar.get(); e.classList.toggle('has-photo', !!s); e.querySelector('img')?.remove(); if (s) { const i = new Image(); i.src = s; i.alt = ''; e.append(i); } });
  }
  document.addEventListener('bt:change', e => e.detail === 'user' && paint());
  (BT.init ||= []).push(paint);
  BT.avatar.paint = paint;
})();
