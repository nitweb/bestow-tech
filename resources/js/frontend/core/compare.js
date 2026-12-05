(function () {
  const BT = window.BT, { store, notify } = BT;
  BT.compare = {
    max: 4, get: () => store.get('compare', []), has: id => store.get('compare', []).includes(+id),
    toggle(id) { id = +id; const l = this.get(); if (l.includes(id)) { store.set('compare', l.filter(x => x !== id)); return notify.toast('Removed from comparison', 'info'); } if (l.length >= this.max) return notify.toast(`You can compare up to ${this.max} products`, 'warning'); store.set('compare', [...l, id]); notify.toast('Item added to comparison'); },
  };
  BT.actions.compare = el => BT.compare.toggle(el.dataset.id);
})();
