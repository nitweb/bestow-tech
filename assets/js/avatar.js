/* Profile photo: stored per account in localStorage. Laravel: POST/DELETE /profile/avatar. */
(function () {
  const BT = window.BT, { store, notify } = BT;
  const key = () => store.get('user', null)?.email || 'preview';
  BT.avatar = {
    get: () => store.get('avatars', {})[key()] || '',
    set(src) { const all = { ...store.get('avatars', {}) }; src ? (all[key()] = src) : delete all[key()]; store.set('avatars', all); if (BT.avatar.get() !== (src || '')) throw new Error('This browser could not save the photo. Free up some storage and try again.'); },
    move(from, to) { const all = { ...store.get('avatars', {}) }; if (all[from]) { all[to] = all[from]; delete all[from]; store.set('avatars', all); } },
    html: (name = '') => { const s = BT.avatar.get(); return s ? `<img src="${BT.esc(s)}" alt="Profile photo">` : `<span aria-hidden="true">${BT.esc(name.trim().split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase() || '?')}</span>`; },
  };
  const name = () => (store.get('user', null) || store.get('previewProfile', BT.demo.user)).name;
  function paint() {
    document.querySelectorAll('[data-avatar]').forEach(e => (e.innerHTML = BT.avatar.html(name())));
    document.querySelectorAll('[data-avatar-remove]').forEach(e => (e.hidden = !BT.avatar.get()));
    document.querySelectorAll('[data-headavatar]').forEach(e => { const s = store.get('user', null) && BT.avatar.get(); e.classList.toggle('has-photo', !!s); e.querySelector('img')?.remove(); if (s) { const i = new Image(); i.src = s; i.alt = ''; e.append(i); } });
  }
  const TYPES = ['image/jpeg', 'image/png', 'image/webp'], MAX = 3 * 1024 * 1024;
  const read = file => new Promise((ok, no) => {
    const url = URL.createObjectURL(file), img = new Image();
    img.onload = () => { /* Keep the photo's proportions (CSS anchors the crop to the top centre). Very tall or wide files keep the top / middle. */ const sw = Math.min(img.naturalWidth, img.naturalHeight * 2), sh = Math.min(img.naturalHeight, img.naturalWidth * 2), k = Math.min(1, 480 / Math.max(sw, sh)), c = document.createElement('canvas'); c.width = Math.max(1, Math.round(sw * k)); c.height = Math.max(1, Math.round(sh * k)); const x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height); x.drawImage(img, (img.naturalWidth - sw) / 2, 0, sw, sh, 0, 0, c.width, c.height); URL.revokeObjectURL(url); ok(c.toDataURL('image/jpeg', .86)); };
    img.onerror = () => { URL.revokeObjectURL(url); no(new Error('That file could not be read as an image.')); };
    img.src = url;
  });
  document.addEventListener('change', async e => {
    const input = e.target.closest('[data-avatar-input]'); if (!input) return;
    const file = input.files[0]; input.value = ''; if (!file) return;
    if (!TYPES.includes(file.type)) return notify.error('Unsupported file', 'Please choose a JPG, PNG or WebP image.');
    if (file.size > MAX) return notify.error('File too large', 'Please choose an image of 3 MB or less.');
    try { BT.avatar.set(await read(file)); notify.toast('Profile photo updated'); } catch (x) { notify.error('Photo not saved', x.message); }
  });
  BT.actions.avatarPick = () => document.querySelector('[data-avatar-input]')?.click();
  BT.actions.avatarRemove = async () => { if (await notify.confirm('Remove your photo?', 'Your profile will go back to the default avatar.', 'Remove')) { BT.avatar.set(''); notify.toast('Photo removed', 'info'); } };
  document.addEventListener('bt:change', e => ['avatars', 'user', 'previewProfile'].includes(e.detail) && paint());
  addEventListener('storage', paint);
  (BT.init ||= []).push(paint);
  BT.avatar.paint = paint;
})();
