<nav aria-label="Quick actions" class="floating fixed inset-x-0 bottom-0 z-30 grid h-16 grid-cols-5 border-t border-line bg-white text-[10.5px] font-medium text-ink lg:hidden">
  <a href="/" class="grid place-content-center justify-items-center gap-0.5"><svg class="icon"><use href="#i-home"/></svg>Home</a>
  <a href="/categories" class="grid place-content-center justify-items-center gap-0.5"><svg class="icon"><use href="#i-grid"/></svg>Categories</a>
  <a href="/pc-builder" class="pcb-tab"><span><svg class="icon"><use href="#i-desktop"/></svg></span>PC Builder</a>
  <a href="/wishlist" class="grid place-content-center justify-items-center gap-0.5"><span class="relative"><svg class="icon"><use href="#i-heart"/></svg><span class="count" data-count="wishlist" hidden></span></span>Wishlist</a>
  <a href="/compare" class="grid place-content-center justify-items-center gap-0.5"><span class="relative"><svg class="icon"><use href="#i-compare"/></svg><span class="count" data-count="compare" hidden></span></span>Compare</a>
</nav>
<button type="button" data-action="minicart" data-fcart class="floating fcart" aria-label="Open shopping cart">
  <svg class="icon" aria-hidden="true"><use href="#i-cart"/></svg><span class="fcart-label">Cart</span><span class="fcart-count" data-fcount>0</span>
</button>
<div class="floating fixed right-4 bottom-20 z-30 flex flex-col items-end gap-3 lg:right-6 lg:bottom-6" data-fab>
  <div class="group flex items-center gap-2"><span class="pointer-events-none rounded-full bg-ink px-3 py-1.5 text-xs font-medium text-white opacity-0 transition group-hover:opacity-100">Need Help?</span><button type="button" data-chat-toggle class="grid size-12 place-items-center lg:size-14 rounded-full bg-brand-500 text-ink shadow-soft transition hover:scale-105 active:scale-95" aria-label="Open chat. Need help?" aria-expanded="false"><svg class="icon !size-6"><use href="#i-chat"/></svg></button></div>
  <button type="button" data-top class="pointer-events-none grid size-11 translate-y-3 place-items-center rounded-full border border-line bg-white text-ink opacity-0 shadow-soft transition duration-300 hover:-translate-y-1 hover:border-brand-500" aria-label="Back to top" tabindex="-1"><svg class="icon"><use href="#i-up"/></svg></button>
</div>
<section data-chat hidden class="card floating fixed inset-x-2 bottom-2 z-[60] flex h-[min(520px,calc(100dvh-1rem))] flex-col overflow-hidden shadow-2xl sm:inset-x-auto sm:right-6 sm:bottom-6 sm:w-96" aria-label="Chat">
  <div class="flex items-center gap-3 border-b border-line bg-brand-50 p-4"><span class="grid size-10 place-items-center rounded-full bg-brand-500 text-ink"><svg class="icon"><use href="#i-headset"/></svg></span><div class="flex-1"><h2 class="text-sm">Bestow Tech Help</h2><p class="text-xs">Automated demo assistant</p></div><button type="button" class="icon-btn" data-chat-close aria-label="Minimise chat"><svg class="icon"><use href="#i-minus"/></svg></button></div>
  <div class="flex-1 space-y-3 overflow-y-auto p-4 text-sm" data-chat-log role="log" aria-live="polite"></div>
  <div class="flex gap-2 overflow-x-auto px-4 pb-2" data-chat-quick></div>
  <form data-chat-form class="flex gap-2 border-t border-line p-3"><input class="field !rounded-full" name="msg" aria-label="Message" placeholder="Type your message…" autocomplete="off"><button class="btn btn-primary !px-4" aria-label="Send"><svg class="icon !size-4"><use href="#i-send"/></svg></button></form>
</section>
