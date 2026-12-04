/* Boot: shared components first, then the page module. */
(function () {
  const BT = window.BT;
  const start = async () => {
    try { await BT.demo.seed(); } catch (e) { console.warn('Demo data not seeded', e); }
    BT.init.forEach(f => f());
    const page = BT.pages?.[document.body.dataset.page];
    if (page) Promise.resolve(page()).catch(e => { console.error(e); BT.notify.toast('This page could not load its data', 'error'); });
  };
  document.readyState === 'complete' ? start() : addEventListener('DOMContentLoaded', start, { once: true });
})();
