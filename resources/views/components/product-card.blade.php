{{-- Server-rendered twin of BT.card in resources/js/frontend/core/products.js. --}}
@props(['product'])
@php($url = route('frontend.product', $product->slug))
<article class="pcard" data-pid="{{ $product->id }}">
<div class="pcard-img"><a href="{{ $url }}" aria-label="{{ $product->name }}"><img src="{{ $product->mainImage() }}" alt="{{ $product->name }}" width="600" height="600" loading="lazy" decoding="async"></a></div>
<div class="flex min-w-0 flex-1 flex-col px-1 pt-3"><span class="text-[11px] font-semibold uppercase tracking-wider text-mute">{{ $product->brand->name }}</span>
<h3 class="mt-1 line-clamp-2 min-h-[2.6em] font-sans text-[13.5px] font-medium sm:text-[15px]"><a class="hover:text-brand-700" href="{{ $url }}">{{ $product->name }}</a></h3>
<div class="mt-auto pt-3"><div class="flex flex-wrap items-baseline gap-x-2"><span class="font-display text-base font-bold text-ink sm:text-lg">৳{{ number_format($product->price) }}</span>@if ($product->old_price)<del class="text-xs text-mute">৳{{ number_format($product->old_price) }}</del>@endif</div>
<div class="mt-1">@if ($product->is_preorder)<span class="badge badge-warn">Pre-order</span>@elseif ($product->stock > 0)<span class="badge badge-ok">In stock</span>@else<span class="badge badge-no">Out of stock</span>@endif</div></div></div></article>
