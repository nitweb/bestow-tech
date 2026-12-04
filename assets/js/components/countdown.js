/* Counts down to midnight (daily flash deal). */
(function () {
  const BT = window.BT;
  BT.countdown = el => { if (!el) return; const tick = () => { const now = new Date(), end = new Date(now); end.setHours(24, 0, 0, 0); const s = Math.max(0, (end - now) / 1000 | 0); el.innerHTML = [['Hours', s / 3600 | 0], ['Min', (s % 3600) / 60 | 0], ['Sec', s % 60]].map(([l, v]) => `<span class="grid min-w-16 rounded-xl border border-line bg-white px-3 py-2 text-center"><strong class="font-display text-xl tabular-nums text-ink">${String(v).padStart(2, '0')}</strong><span class="text-[10px] uppercase tracking-wider">${l}</span></span>`).join(''); }; tick(); setInterval(tick, 1000); };
})();
