@php($site = \App\Support\Site::all())
<div class="bg-ink text-[12px] text-white/85 no-print">
  <div class="wrap flex h-9 items-center justify-between gap-4">
    <p class="flex items-center gap-2 truncate"><svg class="icon !size-3.5 text-brand-500"><use href="#i-phone"/></svg><a href="tel:{{ $site['phone_primary'] }}" class="hover:text-white">{{ $site['phone_primary'] }}</a>@if ($site['phone_secondary'])<span class="hidden sm:inline">·</span><a href="tel:{{ $site['phone_secondary'] }}" class="hidden hover:text-white sm:inline">{{ $site['phone_secondary'] }}</a>@endif</p>
    <nav aria-label="Utility" class="hidden items-center gap-5 md:flex"><a class="hover:text-brand-500" href="/stores">Our stores</a><a class="hover:text-brand-500" href="/track-order">Track order</a><a class="hover:text-brand-500" href="/emi-information">EMI</a><a class="hover:text-brand-500" href="/service-center">Service center</a><a class="hover:text-brand-500" href="/faq">Help</a></nav>
    @if ($site['promo_label'])<a href="{{ $site['promo_link'] ?: '/campaign' }}" class="font-semibold text-brand-500 md:hidden">{{ $site['promo_label'] }}</a>@endif
  </div>
</div>
<header class="sticky top-0 z-30 border-b border-line bg-white/95 backdrop-blur">
  <div class="wrap flex h-16 items-center gap-1 sm:gap-4 lg:h-20">
    <button type="button" class="icon-btn lg:hidden" data-action="drawer" aria-label="Open menu" aria-controls="drawer"><svg class="icon"><use href="#i-menu"/></svg></button>
    <a href="/" class="shrink-0" aria-label="Bestow Tech BD home">
      <img src="{{ $site['logo'] }}" data-fallback="/assets/frontend/images/logo/wordmark.svg" data-logo width="80" height="56" alt="Bestow Tech" class="h-11 w-auto min-w-16 object-contain lg:h-14">
    </a>
    <form action="/search" role="search" class="relative mx-auto hidden w-full max-w-2xl md:block" data-search>
      <label class="sr-only" for="q">Search products</label>
      <input id="q" name="q" class="field !rounded-full !bg-sand !border-transparent !pr-14 !pl-6 focus:!bg-white focus:!border-brand-500" placeholder="Search laptops, processors, printers…" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="q-list">
      <button class="absolute right-1 top-1 grid size-9 place-items-center rounded-full bg-brand-500 text-ink hover:bg-brand-600" aria-label="Search"><svg class="icon !size-4"><use href="#i-search"/></svg></button>
      <div id="q-list" data-suggest hidden class="card absolute inset-x-0 top-full z-50 mt-2 max-h-[70vh] overflow-y-auto p-2 shadow-soft"></div>
    </form>
    <div class="ml-auto flex items-center md:ml-0">
      <button type="button" class="icon-btn md:!hidden" data-action="search" aria-label="Search"><svg class="icon"><use href="#i-search"/></svg></button>
      <a class="icon-btn !hidden sm:!inline-grid" href="/compare" aria-label="Compare"><svg class="icon"><use href="#i-compare"/></svg><span class="count" data-count="compare" hidden></span></a>
      <a class="icon-btn !hidden sm:!inline-grid" href="/wishlist" aria-label="Wishlist"><svg class="icon"><use href="#i-heart"/></svg><span class="count" data-count="wishlist" hidden></span></a>
      <a class="icon-btn headavatar" href="/account" aria-label="Account" data-headavatar><svg class="icon"><use href="#i-user"/></svg></a>
      <button type="button" class="icon-btn" data-action="minicart" aria-label="Cart"><svg class="icon"><use href="#i-cart"/></svg><span class="count" data-count="cart" hidden></span></button>
    </div>
  </div>
  <div class="wrap pb-3 md:hidden" data-mobile-search hidden>
    <form action="/search" role="search" class="relative" data-search><input name="q" aria-label="Search products" class="field !rounded-full" placeholder="Search products…" autocomplete="off"><div data-suggest hidden class="card absolute inset-x-0 top-full z-50 mt-2 max-h-[60vh] overflow-y-auto p-2 shadow-soft"></div></form>
  </div>
  <nav aria-label="Categories" class="hidden border-t border-line lg:block">
    <div class="wrap flex h-12 items-center justify-between gap-1 text-[13px] font-medium text-ink" data-megamenu></div>
  </nav>
</header>
<div id="drawer" class="drawer" aria-label="Menu">
  <div class="mb-4 flex items-center justify-between"><img src="/assets/frontend/images/logo/wordmark.svg" width="150" height="35" alt="Bestow Tech"><button type="button" class="icon-btn" data-action="close" aria-label="Close menu"><svg class="icon"><use href="#i-x"/></svg></button></div>
  <div class="grid gap-2"><a class="pcb pcb-wide" href="/pc-builder"><span class="pcb-ico"><svg class="icon" aria-hidden="true"><use href="#i-desktop"/></svg></span><span class="pcb-text"><small>Build your PC</small><strong>PC Builder</strong></span><svg class="icon ml-auto !size-4" aria-hidden="true"><use href="#i-arrow"/></svg></a><a class="btn btn-dark btn-sm" href="/offers">Offers</a></div>
  <div class="mt-4 divide-y divide-line" data-drawer-cats></div>
  <div class="mt-5 grid gap-1"><a class="side-link" href="/brands">All brands</a><a class="side-link" href="/wishlist">Wishlist</a><a class="side-link" href="/compare">Compare</a><a class="side-link" href="/track-order">Track order</a><a class="side-link" href="/stores">Our stores</a><a class="side-link" href="/contact-us">Contact</a></div>
</div>
<aside id="minicart" class="fixed inset-y-0 right-0 z-50 flex w-[92%] max-w-md translate-x-[102%] flex-col bg-white shadow-2xl transition duration-300 invisible" aria-label="Cart">
  <div class="flex items-center justify-between border-b border-line p-5"><h2 class="text-lg">Your cart</h2><button type="button" class="icon-btn" data-action="close" aria-label="Close cart"><svg class="icon"><use href="#i-x"/></svg></button></div>
  <div class="flex-1 overflow-y-auto p-5" data-minicart-items></div>
  <div class="border-t border-line p-5" data-minicart-foot></div>
</aside>
<div class="fixed inset-0 z-40 bg-ink/35" data-overlay data-action="close" hidden></div>
