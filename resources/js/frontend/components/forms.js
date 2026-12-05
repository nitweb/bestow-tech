/* Every <form data-form="action"> is validated, locked while submitting, and answered with SweetAlert2. */
(function () {
  const BT = window.BT, { $, $$, notify } = BT;
  const rules = {
    phone: v => /^(\+?88)?01[3-9]\d{8}$/.test(v.replace(/[\s-]/g, '')) || 'Enter a valid Bangladeshi mobile number (01XXXXXXXXX).',
    password: (v, f) => f.dataset.form === 'login' || f.hasAttribute('data-existing-password') || (v.length >= 8 && /\d/.test(v) && /[a-z]/i.test(v)) || 'Use at least 8 characters with letters and numbers.',
    password_confirmation: (v, f) => v === f.elements.password.value || 'Passwords do not match.',
  };
  function check(el, form) {
    let msg = '';
    if (el.type === 'radio') { if (el.required && !form.querySelector(`[name="${el.name}"]:checked`)) msg = 'Please choose an option.'; }
    else if (el.type === 'checkbox') { if (el.required && !el.checked) msg = 'Please tick this box to continue.'; }
    else { const v = el.value.trim(); if (el.required && !v) msg = 'This field is required.'; else if (v && el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) msg = 'Enter a valid email address.'; else if (v && el.minLength > 0 && v.length < el.minLength) msg = `Enter at least ${el.minLength} characters.`; else if (v && rules[el.name]) { const r = rules[el.name](v, form); if (r !== true) msg = r; } }
    const host = el.closest('.ifield')?.parentElement || el.closest('label, fieldset') || el.parentElement; let s = $(':scope > .err', host);
    el.setAttribute('aria-invalid', !!msg);
    if (msg) { if (!s) { s = document.createElement('span'); s.className = 'err'; host.append(s); } s.textContent = msg; } else s?.remove();
    return !msg;
  }
  BT.forms = {
    handlers: {
      contact: { ok: ['Message submitted successfully', 'Our team will get back to you shortly.'] },
      newsletter: { ok: ['You are subscribed', 'Watch your inbox for offers and new arrivals.'] },
      complaint: { ok: ['Request received', 'Our service team will contact you about it.'] },
      review: { ok: ['Review submitted', 'Thank you for sharing your experience.'], fail: 'Review not submitted' },
      order: { ok: ['Order placed successfully', 'We will contact you to confirm it.'], then: o => (location.href = '/order-success/' + o.no) },
    },
  };
  document.addEventListener('submit', async e => {
    const form = e.target.closest('form[data-form]'); if (!form || form.hasAttribute('data-server')) return; e.preventDefault();
    if (form.dataset.busy) return;
    const fields = [...form.elements].filter(el => el.name && el.type !== 'hidden' && !el.closest('[hidden]'));
    const bad = fields.filter(el => !check(el, form));
    if (bad.length) { bad[0].focus(); return notify.toast('Please check the highlighted fields', 'error'); }
    const h = BT.forms.handlers[form.dataset.form] || { ok: ['Done', ''] };
    const data = Object.fromEntries(new FormData(form)); const btns = $$('button', form);
    form.dataset.busy = 1; btns.forEach(b => (b.disabled = true)); notify.loading();
    try {
      const res = await BT.api.submit(form.dataset.form, data); notify.close();
      if (!h.keep) form.reset();
      form.dispatchEvent(new CustomEvent('bt:success', { bubbles: true, detail: res }));
      await notify.success(...h.ok); h.then?.(res);
    } catch (err) { notify.close(); form.dispatchEvent(new CustomEvent('bt:error', { bubbles: true, detail: err.message })); notify.error(h.fail || 'Something went wrong', err.message); }
    finally { delete form.dataset.busy; btns.forEach(b => (b.disabled = false)); }
  });
  const lock = form => { form.dataset.busy = 1; setTimeout(() => $$('button', form).forEach(b => (b.disabled = true))); };
  /* Forms that post to Laravel: check the fields, ask first when data-confirm is set, then submit normally. */
  document.addEventListener('submit', async e => {
    const form = e.target; if (!form.matches('form[data-server], form[data-confirm]')) return;
    if (form.dataset.busy) return e.preventDefault();
    const bad = form.hasAttribute('data-server') ? [...form.elements].filter(el => el.name && el.type !== 'hidden' && !check(el, form)) : [];
    if (bad.length) { e.preventDefault(); bad[0].focus(); return notify.toast('Please check the highlighted fields', 'error'); }
    if (!form.dataset.confirm) return lock(form);
    e.preventDefault();
    if (await notify.confirm(form.dataset.confirm, form.dataset.confirmText || '', form.dataset.confirmButton || 'Yes, continue')) { lock(form); form.submit(); }
  });
  document.addEventListener('change', e => {
    const input = e.target.closest('input[type=file][data-autosubmit]'); if (!input?.files[0]) return;
    if (input.files[0].size > +input.dataset.max) { input.value = ''; return notify.error('File too large', 'Please choose an image of 3 MB or less.'); }
    input.form.submit();
  });
  (BT.init ||= []).push(() => document.querySelectorAll('form[data-locations]').forEach(async form => {
    const places = await BT.locationSelects(form); places.set(form.dataset.district, form.dataset.area);
  }));
  document.addEventListener('input', e => { if (e.target.getAttribute('aria-invalid') === 'true') check(e.target, e.target.form); });
})();
