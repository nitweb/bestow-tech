/* Single notification system: SweetAlert2 with a minimal offline fallback. */
(function () {
  const BT = window.BT;
  const base = () => ({ buttonsStyling: false, customClass: { popup: 'bt-pop', confirmButton: 'bt-ok', cancelButton: 'bt-cancel' } });
  function fbToast(title) { let box = BT.$('.fb-toasts'); if (!box) { box = document.createElement('div'); box.className = 'fb-toasts'; box.setAttribute('role', 'status'); document.body.append(box); } const t = document.createElement('div'); t.className = 'swal2-popup bt-toast text-sm font-medium text-ink'; t.textContent = title; box.append(t); setTimeout(() => t.remove(), 3200); }
  function fbDialog({ title, text, confirm, cancel }) {
    return new Promise(res => { const d = document.createElement('dialog'); d.className = 'fb card'; d.innerHTML = `<h2 class="text-xl">${BT.esc(title)}</h2><p class="mt-2">${BT.esc(text || '')}</p><form method="dialog" class="mt-6 flex justify-center gap-2">${cancel ? `<button class="btn btn-line" value="no">${BT.esc(cancel)}</button>` : ''}<button class="btn btn-primary" value="yes">${BT.esc(confirm || 'OK')}</button></form>`; document.body.append(d); d.onclose = () => { res(d.returnValue === 'yes'); d.remove(); }; d.showModal(); });
  }
  let loadingEl;
  BT.notify = {
    toast(title, icon = 'success') {
      if (!window.Swal) return fbToast(title);
      Swal.fire({ toast: true, position: 'top-end', icon, title, timer: 2800, timerProgressBar: true, showConfirmButton: false, showCloseButton: true, customClass: { popup: 'bt-toast' }, didOpen: el => { el.onmouseenter = Swal.stopTimer; el.onmouseleave = Swal.resumeTimer; } });
    },
    modal(icon, title, text, confirm = 'Continue') { return window.Swal ? Swal.fire({ ...base(), icon, title, text, confirmButtonText: confirm }) : fbDialog({ title, text, confirm }); },
    success(t, x, c) { return this.modal('success', t, x, c); }, error(t, x) { return this.modal('error', t, x, 'Try again'); }, warning(t, x) { return this.modal('warning', t, x, 'OK'); }, info(t, x) { return this.modal('info', t, x, 'OK'); },
    async confirm(title, text, confirm = 'Yes, continue') { if (!window.Swal) return fbDialog({ title, text, confirm, cancel: 'Cancel' }); return (await Swal.fire({ ...base(), icon: 'question', title, text, showCancelButton: true, confirmButtonText: confirm, cancelButtonText: 'Cancel', reverseButtons: true })).isConfirmed; },
    async choose(title, text, options) {
      const html = `<p>${BT.esc(text)}</p><div class="mt-5 grid gap-2">${options.map(([v, label, cls]) => `<button type="button" class="btn ${cls} w-full" data-v="${v}">${BT.esc(label)}</button>`).join('')}<button type="button" class="link mt-1 min-h-9 text-sm" data-v="">Not now</button></div>`;
      let picked = '';
      const bind = (el, close) => el.querySelectorAll('[data-v]').forEach(b => (b.onclick = () => { picked = b.dataset.v; close(); }));
      if (window.Swal) { await Swal.fire({ ...base(), icon: 'info', title, html, showConfirmButton: false, showCloseButton: true, didOpen: el => bind(el, () => Swal.close()) }); return picked; }
      return new Promise(res => { const d = document.createElement('dialog'); d.className = 'fb card'; d.innerHTML = `<h2 class="mb-2 text-xl">${BT.esc(title)}</h2>${html}`; document.body.append(d); bind(d, () => d.close()); d.onclose = () => { d.remove(); res(picked); }; d.showModal(); });
    },
    loading(title = 'Processing…') { if (window.Swal) return Swal.fire({ ...base(), title, allowOutsideClick: false, allowEscapeKey: false, showConfirmButton: false, didOpen: () => Swal.showLoading() }); loadingEl = document.createElement('dialog'); loadingEl.className = 'fb card'; loadingEl.textContent = title; document.body.append(loadingEl); loadingEl.showModal(); loadingEl.oncancel = e => e.preventDefault(); },
    close() { window.Swal?.close(); loadingEl?.remove(); loadingEl = null; },
  };
})();
