@extends('frontend.dashboard')

@section('frontend_contents')
<div class="wrap"><nav class="crumb" aria-label="Breadcrumb"><a href="/">Home</a><span>/</span><a aria-current="page">Terms and Conditions</a></nav>
<header class="pt-6 sm:pt-8"><p class="eyebrow">Using this store</p><h1 class="mt-2 text-3xl sm:text-4xl">Terms and Conditions</h1><p class="mt-2 max-w-2xl">The basic terms for ordering from Bestow Tech.</p><p class="mt-3 inline-flex items-start gap-2 rounded-xl border border-brand-200 bg-brand-50 px-3 py-2 text-xs text-ink"><svg class="icon !size-4 text-brand-700" aria-hidden="true"><use href="#i-info"/></svg><span><strong>Draft text.</strong> Bestow Tech should review and approve this before launch.</span></p></header>
<div class="policy">
@include('frontend.layouts.policy_nav')
<article class="policy-body">
<section id="orders" class="policy-card" aria-labelledby="orders-h"><h2 id="orders-h">Orders</h2><div class="policy-copy"><p>An order is confirmed once our team verifies stock and price.</p></div></section>
<section id="pricing" class="policy-card" aria-labelledby="pricing-h"><h2 id="pricing-h">Pricing and Availability</h2><div class="policy-copy"><p>Prices and availability can change without notice.</p><p>Obvious pricing errors may be cancelled with a full refund.</p></div></section>
<section id="accounts" class="policy-card" aria-labelledby="accounts-h"><h2 id="accounts-h">Accounts</h2><div class="policy-copy"><p>Keep your login details private. You are responsible for activity on your account.</p></div></section>
<section id="delivery" class="policy-card" aria-labelledby="delivery-h"><h2 id="delivery-h">Delivery</h2><div class="policy-copy"><p>The delivery charge depends on the district chosen at checkout. See <a href="/delivery-information">Delivery Information</a>.</p></div></section>
<section id="returns-and-warranty" class="policy-card" aria-labelledby="returns-and-warranty-h"><h2 id="returns-and-warranty-h">Returns and Warranty</h2><div class="policy-copy"><p>Returns follow the <a href="/return-policy">Return and Refund Policy</a>. Warranty claims follow the <a href="/warranty-policy">Warranty Policy</a>.</p></div></section>
<footer class="flex flex-wrap items-center gap-2 px-1 pt-3 text-sm"><span class="mr-auto">Questions? <a class="link" href="/contact-us">Contact us</a></span><a class="chip" href="/privacy-policy">Privacy policy</a><a class="chip" href="/return-policy">Return and Refund policy</a><a class="chip" href="/warranty-policy">Warranty policy</a></footer>
</article></div></div>
@endsection
