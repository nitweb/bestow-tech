(function () {
  const BT = window.BT, { $ } = BT;
  BT.actions.togglePw = el => { const i = el.closest('.ifield').querySelector('input'), show = i.type === 'password'; i.type = show ? 'text' : 'password'; el.setAttribute('aria-pressed', show); el.setAttribute('aria-label', show ? 'Hide password' : 'Show password'); };
  const f = $('form[data-form=register]'); if (!f) return;
  function draw() {
    const v = f.elements.password.value, c = f.elements.password_confirmation.value;
    const score = !v ? 0 : v.length < 8 || !/\d/.test(v) || !/[a-z]/i.test(v) ? 1 : 2 + (v.length >= 12) + (/[^a-z0-9]/i.test(v) && /[A-Z]/.test(v));
    $('[data-meter]').dataset.score = score;
    $('[data-meter-text]').textContent = ['Use at least 8 characters with letters and numbers.', 'Too weak: use 8+ characters with letters and numbers.', 'Fair password', 'Good password', 'Strong password'][score];
    const m = $('[data-match]'); m.textContent = !c ? '' : c === v ? '✓ Passwords match' : 'Passwords do not match yet'; m.className = 'mt-1.5 text-xs ' + (c === v ? 'text-emerald-700' : 'text-mute');
  }
  f.addEventListener('input', draw); f.addEventListener('reset', () => setTimeout(draw));
})();
