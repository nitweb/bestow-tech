@extends('frontend.dashboard')

@section('frontend_contents')
<div class="wrap"><nav class="crumb" aria-label="Breadcrumb"><a href="/">Home</a><span>/</span><a aria-current="page">Warranty Policy</a></nav>
<header class="pt-6 sm:pt-8"><p class="eyebrow">After-sales</p><h1 class="mt-2 text-3xl sm:text-4xl">Warranty Policy</h1><p class="mt-2 max-w-2xl">What is covered, what is not, and how to raise a claim.</p><p class="mt-3 inline-flex items-start gap-2 rounded-xl border border-brand-200 bg-brand-50 px-3 py-2 text-xs text-ink"><svg class="icon !size-4 text-brand-700" aria-hidden="true"><use href="#i-info"/></svg><span><strong>Draft text.</strong> Bestow Tech should review and approve this before launch.</span></p></header>
<div class="policy">
@include('frontend.layouts.policy_nav')
<article class="policy-body">
<section id="coverage" class="policy-card" aria-labelledby="coverage-h"><h2 id="coverage-h">Coverage</h2><div class="policy-copy"><p>Warranty length differs by product and brand and is shown on the product page and invoice.</p></div></section>
<section id="not-covered" class="policy-card" aria-labelledby="not-covered-h"><h2 id="not-covered-h">What Is Not Covered</h2><div class="policy-copy"><ul><li>Physical, liquid or electrical surge damage</li><li>Removed or altered serial labels</li><li>Unauthorised repair</li></ul></div></section>
<section id="what-to-have-ready" class="policy-card" aria-labelledby="what-to-have-ready-h"><h2 id="what-to-have-ready-h">What to Have Ready</h2><div class="policy-copy"><ul><li>Invoice or order number</li><li>The product with its serial label intact</li><li>A short description of the fault</li></ul></div></section>
<section id="how-to-claim" class="policy-card" aria-labelledby="how-to-claim-h"><h2 id="how-to-claim-h">How to Claim</h2><div class="policy-copy"><p>Bring the product and invoice to a branch, or <a href="/service-center">raise a request</a>.</p></div></section>
<footer class="flex flex-wrap items-center gap-2 px-1 pt-3 text-sm"><span class="mr-auto">Questions? <a class="link" href="/contact-us">Contact us</a></span><a class="chip" href="/privacy-policy">Privacy policy</a><a class="chip" href="/return-policy">Return and Refund policy</a><a class="chip" href="/terms-and-conditions">Terms and Conditions</a></footer>
</article></div></div>
@endsection
