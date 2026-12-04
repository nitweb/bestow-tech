(function () {
  const BT = window.BT;
  BT.share = async (title, url) => { try { if (navigator.share && matchMedia('(pointer: coarse)').matches) return await navigator.share({ title, url }); await navigator.clipboard.writeText(url); BT.notify.toast('Link copied'); } catch (e) { if (e.name !== 'AbortError') BT.notify.info('Copy this link', url); } };
})();
