(function () {
  const BT = window.BT, { $, esc } = BT;
  /* Chat transport: replace reply() with WhatsApp / helpdesk / Laravel when ready. */
  BT.chat = { async reply(text) {
    await new Promise(r => setTimeout(r, 600)); const t = text.toLowerCase();
    if (/order|track/.test(t)) return 'You can follow any order on the <a class="link" href="/track-order">Track Order</a> page.';
    if (/pc|build/.test(t)) return 'Try the <a class="link" href="/pc-builder">PC Builder</a> — it checks compatibility as you pick parts.';
    if (/store|address|where|shop/.test(t)) return 'We are in Agargaon, Dhaka. See <a class="link" href="/stores">both branches</a>.';
    if (/warranty|return/.test(t)) return 'Details are in our <a class="link" href="/warranty-policy">warranty</a> and <a class="link" href="/return-policy">return</a> policies.';
    if (/price|offer|discount|emi/.test(t)) return 'Current deals are on the <a class="link" href="/offers">Offers</a> page.';
    return 'This is an automated assistant. For a person, call <a class="link" href="' + (document.querySelector('a[href^="tel:"]')?.getAttribute('href') || '/contact-us') + '">' + BT.esc(document.querySelector('a[href^="tel:"]')?.textContent.trim() || 'our shop') + '</a> or use the <a class="link" href="/contact-us">contact form</a>.';
  } };
  BT.init.push(() => {
    const top = $('[data-top]'); let tick = false;
    const onScroll = () => { const on = scrollY > 500; ['pointer-events-none', 'translate-y-3', 'opacity-0'].forEach(c => top.classList.toggle(c, !on)); top.tabIndex = on ? 0 : -1; tick = false; };
    addEventListener('scroll', () => { if (!tick) { tick = true; requestAnimationFrame(onScroll); } }, { passive: true }); onScroll();
    top.onclick = () => scrollTo({ top: 0, behavior: 'smooth' });
    const box = $('[data-chat]'), log = $('[data-chat-log]'), btn = $('[data-chat-toggle]'), fab = $('[data-fab]'), form = $('[data-chat-form]');
    const say = (html, me) => { const d = document.createElement('div'); d.className = `w-fit max-w-[85%] rounded-2xl px-4 py-2.5 ${me ? 'ml-auto bg-ink text-white' : 'bg-sand text-ink'}`; d.innerHTML = html; log.append(d); log.scrollTop = log.scrollHeight; };
    const send = async t => { say(esc(t), true); say(await BT.chat.reply(t)); };
    const toggle = open => { box.hidden = !open; fab.hidden = open; btn.setAttribute('aria-expanded', open); if (open) { if (!log.children.length) say('Hello! How can we help you today?'); form.msg.focus(); } else btn.focus(); };
    btn.onclick = () => toggle(true); $('[data-chat-close]').onclick = () => toggle(false);
    $('[data-chat-quick]').innerHTML = ['Track my order', 'Help me build a PC', 'Store address', 'Warranty'].map(q => `<button type="button" class="chip shrink-0">${q}</button>`).join('');
    $('[data-chat-quick]').onclick = e => { const b = e.target.closest('button'); if (b) send(b.textContent); };
    form.onsubmit = e => { e.preventDefault(); const v = form.msg.value.trim(); if (v) { form.msg.value = ''; send(v); } };
  });
})();
