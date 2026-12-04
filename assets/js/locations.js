/* Dependent District -> Area/Thana selects, and the shared address formatter. */
(function () {
  const BT = window.BT;
  BT.addressLine = a => [a.address, a.area, a.district || a.city].filter(Boolean).join(', ');
  BT.locationSelects = async (form, onChange) => {
    const data = await BT.api.locations(), d = form.elements.district, a = form.elements.area;
    const opts = (list, first) => `<option value="">${first}</option>` + list.map(v => `<option value="${BT.esc(v)}">${BT.esc(v)}</option>`).join('');
    const areas = () => { const list = data[d.value]; a.innerHTML = opts(list || [], list ? 'Select area / thana' : 'Select a district first'); a.disabled = !list; a.value = ''; a.removeAttribute('aria-invalid'); a.closest('label')?.querySelector('.err')?.remove(); };
    d.innerHTML = opts(Object.keys(data), 'Select district'); areas();
    d.addEventListener('change', () => { areas(); onChange?.(); });
    form.addEventListener('reset', () => setTimeout(() => { areas(); onChange?.(); }));
    return { data, set(district, area) { d.value = data[district] ? district : ''; areas(); if (data[d.value]?.includes(area)) a.value = area; onChange?.(); } };
  };
})();
