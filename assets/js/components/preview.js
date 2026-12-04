/* Development-only shortcut to preview.html. Disable with BT.config.preview = false. */
(function () {
  const BT = window.BT;
  BT.init.push(() => {
    if (!BT.config.preview || document.body.dataset.page === 'preview') return;
    document.body.insertAdjacentHTML('beforeend', '<a href="preview.html" class="floating fixed bottom-[4.5rem] left-3 z-30 inline-flex min-h-9 items-center gap-1.5 rounded-full border border-dashed border-ink/40 bg-white/95 px-3 text-[11px] font-semibold text-ink shadow-soft lg:bottom-4 lg:left-4" data-preview-link>' + BT.icon('grid', '!size-3.5') + 'Preview</a>');
  });
})();
