(function () {
  const BT = window.BT, { $, $$, esc, icon, money, store, notify } = BT;
  const SLOTS = [['cpu', 'Processor', 'processor', 'cpu', 1], ['board', 'Motherboard', 'motherboard', 'board', 1], ['ram', 'RAM', 'ram', 'ram', 1], ['gpu', 'Graphics Card', 'graphics-card', 'gpu'], ['ssd', 'SSD', 'ssd', 'ssd', 1], ['hdd', 'Hard Disk', 'hdd', 'ssd'], ['psu', 'Power Supply', 'power-supply', 'psu', 1], ['cooler', 'CPU Cooler', 'cpu-cooler', 'cooler'], ['case', 'Casing', 'casing', 'case', 1], ['monitor', 'Monitor', 'monitor', 'monitor'], ['keyboard', 'Keyboard', 'keyboard', 'keyboard'], ['mouse', 'Mouse', 'mouse', 'mouse'], ['headphone', 'Headphone', 'headphone', 'headphone'], ['ups', 'UPS', 'ups', 'ups']];
  const watts = b => Math.round((b.cpu?.compat.tdp || 0) + (b.gpu?.compat.tdp || 0) + (b.board ? 50 : 0) + (b.ram ? 10 : 0) + (b.ssd ? 8 : 0) + (b.hdd ? 10 : 0) + (b.case ? 20 : 0) + (b.cooler ? 8 : 0));
  /* Compatibility rules: returns a list of problems for a build. */
  function problems(b) {
    const out = [], { cpu, board, ram, gpu, psu, cooler } = b, cs = b.case, add = (slots, msg) => out.push({ slots, msg });
    if (cpu && board && cpu.compat.socket !== board.compat.socket) add(['cpu', 'board'], `Processor socket ${cpu.compat.socket} does not fit a ${board.compat.socket} motherboard.`);
    if (ram && board && ram.compat.mem !== board.compat.mem) add(['ram', 'board'], `Motherboard needs ${board.compat.mem} memory, not ${ram.compat.mem}.`);
    if (ram && cpu && !cpu.compat.mem.includes(ram.compat.mem)) add(['ram', 'cpu'], `This processor does not support ${ram.compat.mem}.`);
    if (cooler && cpu && !cooler.compat.sockets.includes(cpu.compat.socket)) add(['cooler', 'cpu'], `Cooler does not support socket ${cpu.compat.socket}.`);
    if (cooler && board && !cooler.compat.sockets.includes(board.compat.socket)) add(['cooler', 'board'], `Cooler does not support socket ${board.compat.socket}.`);
    if (cooler && cpu && cooler.compat.cap < cpu.compat.tdp) add(['cooler', 'cpu'], `Cooler is rated ${cooler.compat.cap}W; the processor can draw ${cpu.compat.tdp}W.`);
    if (board && cs && !cs.compat.forms.includes(board.compat.form)) add(['board', 'case'], `Casing does not take ${board.compat.form} motherboards.`);
    if (gpu && cs && gpu.compat.len > cs.compat.gl) add(['gpu', 'case'], `Graphics card (${gpu.compat.len}mm) is longer than the casing allows (${cs.compat.gl}mm).`);
    if (cooler && cs && cooler.compat.h > cs.compat.ch) add(['cooler', 'case'], `Cooler (${cooler.compat.h}mm) is too tall for this casing (${cs.compat.ch}mm).`);
    if (psu && psu.compat.watt < watts(b) * 1.3) add(['psu'], `Choose at least ${Math.ceil(watts(b) * 1.3 / 50) * 50}W for safe headroom.`);
    return out;
  }
  BT.pcRules = { problems, watts };
  (BT.pages ||= {}).builder = async () => {
    const c = await BT.api.catalog(), find = id => c.products.find(p => p.id === +id);
    const of = s => c.products.filter(p => (s === 'monitor' ? p.cat === s : p.sub === s) && (p.compat || !['processor', 'motherboard', 'ram', 'graphics-card', 'power-supply', 'cpu-cooler', 'casing'].includes(s)));
    const shared = BT.params().get('build');
    const parse = s => Object.fromEntries(String(s).split(',').map(x => x.split('-')).filter(([k, id]) => SLOTS.some(sl => sl[0] === k && of(sl[2]).some(p => p.id === +id))).map(([k, id]) => [k, +id]));
    let ids = shared ? parse(shared) : store.get('build', {});
    const build = () => Object.fromEntries(Object.entries(ids).map(([k, v]) => [k, find(v)]).filter(x => x[1]));
    const code = () => Object.entries(ids).map(x => x.join('-')).join(',');
    const dlg = $('[data-picker]'); let slot, strict = true;
    function render() {
      const b = build(), pr = problems(b), total = Object.values(b).reduce((s, p) => s + p.price, 0), n = Object.keys(b).length;
      const missing = SLOTS.filter(s => s[4] && !b[s[0]]).map(s => s[1]);
      if (b.cpu && !b.gpu && !b.cpu.compat.igpu) missing.push('Graphics Card (this processor has no integrated graphics)');
      if (b.cpu && !b.cooler && b.cpu.compat.tdp > 100) missing.push('CPU Cooler (recommended for this processor)');
      $('[data-slots]').innerHTML = SLOTS.map(([k, name, , ic, req]) => { const p = b[k], bad = pr.some(x => x.slots.includes(k));
        return `<li class="card flex flex-wrap items-center gap-3 p-3 sm:flex-nowrap sm:p-4 ${bad ? '!border-accent-600' : ''}"><span class="grid size-16 shrink-0 place-items-center rounded-2xl bg-sand">${p ? `<img src="${p.images[0]}" alt="" width="60" height="60">` : icon(ic, '!size-7 text-brand-700')}</span><div class="min-w-0 flex-1"><p class="text-[11px] font-semibold uppercase tracking-wider text-mute">${name}${req ? ' <span class="text-accent-700">· required</span>' : ''}</p>${p ? `<a class="block truncate text-sm font-medium text-ink" href="/product/${p.slug || p.id}">${esc(p.name)}</a><p class="text-sm font-semibold text-ink">${money(p.price)}</p>` : '<p class="text-sm">Nothing selected</p>'}</div><div class="ml-auto flex gap-1"><button class="btn btn-sm ${p ? 'btn-line' : 'btn-primary'}" data-action="pick" data-slot="${k}">${p ? 'Replace' : 'Choose'}</button>${p ? `<button class="icon-btn" data-action="unpick" data-slot="${k}" aria-label="Remove ${name}">${icon('trash', '!size-4')}</button>` : ''}</div></li>`; }).join('');
      $('[data-sum-total]').textContent = money(total); $('[data-sum-count]').textContent = `${n} component${n === 1 ? '' : 's'}`; $('[data-sum-watt]').textContent = watts(b) + 'W';
      $('[data-sum-list]').innerHTML = n ? SLOTS.filter(s => b[s[0]]).map(s => `<li class="flex justify-between gap-3"><span class="min-w-0 truncate">${esc(b[s[0]].name)}</span><span class="text-ink">${money(b[s[0]].price)}</span></li>`).join('') : '<li>Start with a processor.</li>';
      $('[data-compat]').innerHTML = pr.length ? `<div class="rounded-xl bg-accent-600/5 p-3 text-accent-700"><strong class="flex items-center gap-2">${icon('alert', '!size-4')}${pr.length} compatibility issue${pr.length > 1 ? 's' : ''}</strong><ul class="mt-1 list-disc pl-5">${pr.map(x => `<li>${x.msg}</li>`).join('')}</ul></div>` : n ? `<p class="flex items-center gap-2 rounded-xl bg-emerald-50 p-3 text-emerald-700">${icon('check', '!size-4')}No compatibility issues found</p>` : '';
      $('[data-missing]').textContent = n && missing.length ? 'Still needed: ' + missing.join(', ') : '';
      const sv = store.get('builds', []);
      $('[data-saved]').innerHTML = sv.length ? sv.map(s => `<li class="card flex flex-wrap items-center gap-3 p-4"><div class="flex-1"><strong class="text-ink">${esc(s.name)}</strong><p class="text-xs">${BT.date(s.at)} · ${money(s.total)}</p></div><button class="btn btn-line btn-sm" data-action="loadBuild" data-id="${s.at}">Load</button><button class="icon-btn" data-action="delBuild" data-id="${s.at}" aria-label="Delete saved build">${icon('trash', '!size-4')}</button></li>`).join('') : '<li class="text-sm">No saved builds yet.</li>';
    }
    const commit = () => { store.set('build', ids); render(); };
    function options() {
      const s = SLOTS.find(x => x[0] === slot), q = $('[data-pq]').value.toLowerCase(), b = build();
      const rows = of(s[2]).filter(p => p.name.toLowerCase().includes(q)).map(p => ({ p, why: problems({ ...b, [slot]: p }).filter(x => x.slots.includes(slot)).map(x => x.msg) }));
      const list = rows.filter(r => !strict || !r.why.length).sort((a, z) => a.p.price - z.p.price);
      $('[data-options]').innerHTML = (list.map(({ p, why }) => `<li class="flex flex-wrap items-center gap-3 border-b border-line py-3 sm:flex-nowrap"><img src="${p.images[0]}" alt="" width="64" height="64" loading="lazy" class="rounded-xl bg-sand"><div class="min-w-0 flex-1"><p class="text-sm font-medium text-ink">${esc(p.name)}</p><p class="text-xs">${Object.entries(p.specs).slice(0, 3).map(x => x.join(': ')).join(' · ')}</p>${why.length ? `<p class="text-xs text-accent-700">${why[0]}</p>` : ''}</div><div class="ml-auto text-right"><p class="text-sm font-semibold text-ink">${money(p.price)}</p><button class="btn btn-primary btn-sm mt-1" data-action="choose" data-id="${p.id}" ${p.stock === 0 ? 'disabled' : ''}>${p.stock === 0 ? 'Sold out' : 'Select'}</button></div></li>`).join('') || '<li class="py-8 text-center text-sm">No compatible parts match. Turn off the compatibility filter to see everything.</li>') + (strict && rows.length > list.length ? `<li class="py-3 text-xs">${rows.length - list.length} incompatible item(s) hidden.</li>` : '');
    }
    BT.actions.pick = el => { slot = el.dataset.slot; $('[data-pt]').textContent = 'Choose ' + SLOTS.find(x => x[0] === slot)[1]; $('[data-pq]').value = ''; options(); dlg.showModal(); };
    BT.actions.choose = el => { ids[slot] = +el.dataset.id; dlg.close(); commit(); notify.toast('Component selected'); };
    BT.actions.unpick = el => { delete ids[el.dataset.slot]; commit(); notify.toast('Component removed', 'info'); };
    BT.actions.pickerClose = () => dlg.close();
    $('[data-pq]').oninput = BT.debounce(options, 150); $('[data-strict]').onchange = e => { strict = e.target.checked; options(); };
    BT.actions.resetBuild = async () => { if (!Object.keys(ids).length) return notify.toast('The build is already empty', 'info'); if (await notify.confirm('Clear this build?', 'All selected components will be removed.', 'Clear build')) { ids = {}; commit(); notify.toast('Build cleared', 'info'); } };
    BT.actions.shareBuild = () => { if (!Object.keys(ids).length) return notify.toast('Select a component first', 'warning'); BT.share('My Bestow Tech PC build', location.href.split(/[?#]/)[0] + '?build=' + code()); };
    BT.actions.printBuild = () => print();
    BT.actions.buyBuild = async () => { const b = build(); if (!Object.keys(b).length) return notify.toast('Select a component first', 'warning'); const pr = problems(b); if (pr.length && !(await notify.confirm('Add incompatible parts?', pr[0].msg, 'Add anyway'))) return; let n = 0; for (const p of Object.values(b)) n += +(await BT.cart.add(p.id, 1, true)); notify.toast(`${n} components added to cart`); };
    BT.actions.loadBuild = el => { ids = parse(store.get('builds', []).find(s => s.at === +el.dataset.id).code); commit(); notify.toast('Saved build loaded'); };
    BT.actions.delBuild = async el => { if (await notify.confirm('Delete saved build?', 'This cannot be undone.', 'Delete')) { store.set('builds', store.get('builds', []).filter(s => s.at !== +el.dataset.id)); render(); notify.toast('Saved build deleted', 'info'); } };
    BT.mock.build = d => { if (!Object.keys(ids).length) throw new Error('Select at least one component before saving.'); store.set('builds', [{ name: d.name.trim(), at: Date.now(), code: code(), total: Object.values(build()).reduce((s, p) => s + p.price, 0) }, ...store.get('builds', [])].slice(0, 12)); return {}; };
    BT.forms.handlers.build = { ok: ['PC configuration saved successfully', 'Find it under Saved builds below.'], then: render };
    if (shared) { store.set('build', ids); notify.toast('Shared build loaded', 'info'); }
    render();
  };
})();
