/* Shared by all policy pages: builds "On this page" from .policy-card sections, tracks the active one, scrolls smoothly. */
(function () {
  const BT = window.BT, { $, $$, esc } = BT;
  const toc = $('[data-toc]'), cards = $$('.policy-card'); if (!toc || !cards.length) return;
  const head = $('.toc-head', toc), list = $('[data-toclist]', toc), wide = matchMedia('(min-width: 1024px)');
  list.innerHTML = cards.map((c, i) => `<a href="#${c.id}"><b>${i + 1}</b><span>${esc($('h2', c).textContent)}</span></a>`).join('');
  const links = $$('a', list); let active = -1, locked = false;
  function set(i) {
    if (i === active) return; active = i;
    links.forEach((a, k) => (k === i ? a.setAttribute('aria-current', 'location') : a.removeAttribute('aria-current')));
    $('[data-tocnow]', toc).textContent = `${i + 1}. ${$('h2', cards[i]).textContent}`;
    $('[data-tocbar]', toc).style.width = ((i + 1) / cards.length) * 100 + '%';
  }
  const offset = () => parseFloat(getComputedStyle(cards[0]).scrollMarginTop) || 144;
  function spy() {
    if (locked) return;
    const line = offset() + 48; let i = 0;
    cards.forEach((c, k) => { if (c.getBoundingClientRect().top <= line) i = k; });
    if (scrollY > 0 && innerHeight + scrollY >= document.documentElement.scrollHeight - 4) i = cards.length - 1;
    set(i);
  }
  const open = v => { toc.classList.toggle('is-open', v); head.setAttribute('aria-expanded', v); };
  function go(i, smooth = true) {
    open(false); locked = true; set(i);
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    cards[i].scrollIntoView({ behavior: smooth && !calm ? 'smooth' : 'instant', block: 'start' });
    try { history.replaceState(null, '', '#' + cards[i].id); } catch {}
  }
  head.addEventListener('click', () => !wide.matches && open(!toc.classList.contains('is-open')));
  list.addEventListener('click', e => { const a = e.target.closest('a'); if (a) { e.preventDefault(); go(links.indexOf(a)); } });
  /* A clicked section stays highlighted until the reader scrolls by themselves (the last ones may not reach the top). */
  ['wheel', 'touchstart', 'keydown', 'mousedown'].forEach(t => addEventListener(t, e => { if (!toc.contains(e.target)) locked = false; }, { passive: true }));
  document.addEventListener('keydown', e => e.key === 'Escape' && open(false));
  let queued = false; addEventListener('scroll', () => { if (queued) return; queued = true; requestAnimationFrame(() => { queued = false; spy(); }); }, { passive: true });
  addEventListener('resize', spy);
  const start = cards.findIndex(c => '#' + c.id === location.hash);
  spy(); if (start >= 0) setTimeout(() => go(start, false), 60);
})();
