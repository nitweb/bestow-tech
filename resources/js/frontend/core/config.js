/* Central business configuration: the only place order stages, payment status and delivery zones are defined.
   Laravel: serve these from config/orders.php and config/delivery.php. */
(function () {
  const BT = (window.BT = window.BT || {});
  const ORDER_STEPS = [
    { key: 'placed', label: 'Order placed', icon: 'package' },
    { key: 'confirmed', label: 'Confirmed', icon: 'check' },
    { key: 'packed', label: 'Packed', icon: 'gift' },
    { key: 'shipping', label: 'On the way', icon: 'truck' },
    { key: 'delivered', label: 'Delivered', icon: 'home' },
  ];
  BT.orders = {
    steps: ORDER_STEPS,
    /* stage: index into steps (0-4), -1 when cancelled */
    stage: o => (o.cancelled ? -1 : Math.max(0, Math.min(ORDER_STEPS.length - 1, o.stage ?? 0))),
    status: o => (o.cancelled ? 'Cancelled' : ORDER_STEPS[BT.orders.stage(o)].label),
    badge: o => (o.cancelled ? 'badge-no' : BT.orders.stage(o) === ORDER_STEPS.length - 1 ? 'badge-ok' : 'badge-warn'),
    payment: o => o.paymentLabel || (o.cancelled ? 'Not charged' : o.paymentStatus === 'Paid' || BT.orders.stage(o) === ORDER_STEPS.length - 1 ? 'Paid' : o.payment === 'Cash on delivery' ? 'Due on delivery' : 'Pending verification'),
    canCancel: o => !o.cancelled && BT.orders.stage(o) < 2,
  };
  BT.delivery = {
    zones: { inside: { label: 'Inside Dhaka', charge: 70 }, nearby: { label: 'Nearby Dhaka', charge: 100 }, outside: { label: 'Outside Dhaka', charge: 130 } },
    /* Districts not listed here are "outside". Edit this map to change zones. */
    districtZone: { Dhaka: 'inside', Gazipur: 'nearby', Narayanganj: 'nearby', Manikganj: 'nearby', Munshiganj: 'nearby', Narsingdi: 'nearby' },
    /* The server sends the zones and charges edited in the admin panel; the values above are only a fallback. */
    quote(district) { if (!district) return null; const key = BT.delivery.districtZone[district] || 'outside'; return { key, ...BT.delivery.zones[key] }; },
  };
  const server = JSON.parse(document.body.dataset.delivery || 'null');
  if (server && Object.keys(server.zones).length) Object.assign(BT.delivery, { zones: server.zones, districtZone: server.districtZone });
})();
