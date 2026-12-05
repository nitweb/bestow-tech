@extends('frontend.dashboard')

@section('frontend_contents')
<div class="wrap"><nav class="crumb" aria-label="Breadcrumb"><a href="/">Home</a><span>/</span><a aria-current="page">Return and Refund Policy</a></nav>
<header class="pt-6 sm:pt-8"><p class="eyebrow">After-sales</p><h1 class="mt-2 text-3xl sm:text-4xl">Return and Refund Policy</h1><p class="mt-2 max-w-2xl">How to report a problem with an item you received, and how refunds work.</p><p class="mt-3 inline-flex items-start gap-2 rounded-xl border border-brand-200 bg-brand-50 px-3 py-2 text-xs text-ink"><svg class="icon !size-4 text-brand-700" aria-hidden="true"><use href="#i-info"/></svg><span><strong>Draft text.</strong> Bestow Tech should review and approve this before launch.</span></p></header>
<div class="policy">
@include('frontend.layouts.policy_nav')
<article class="policy-body">
<section id="reporting-a-problem" class="policy-card" aria-labelledby="reporting-a-problem-h"><h2 id="reporting-a-problem-h">Reporting a Problem</h2><div class="policy-copy"><p>Report a defective or wrong item within 7 days of delivery.</p></div></section>
<section id="item-condition" class="policy-card" aria-labelledby="item-condition-h"><h2 id="item-condition-h">Condition of the Item</h2><div class="policy-copy"><ul><li>Original box, accessories and invoice</li><li>No physical or liquid damage</li><li>Software and consumables must be unopened</li></ul></div></section>
<section id="refunds" class="policy-card" aria-labelledby="refunds-h"><h2 id="refunds-h">Refunds</h2><div class="policy-copy"><p>Approved refunds go back through the original payment method, typically within 7–10 working days.</p></div></section>
<section id="how-to-reach-us" class="policy-card" aria-labelledby="how-to-reach-us-h"><h2 id="how-to-reach-us-h">How to Reach Us</h2><div class="policy-copy"><p>Call 01309000146 or 01905406450, email <a href="mailto:info@bestowtechbd.com">info@bestowtechbd.com</a>, or <a href="/service-center">send a service request</a>.</p></div></section>
<footer class="flex flex-wrap items-center gap-2 px-1 pt-3 text-sm"><span class="mr-auto">Questions? <a class="link" href="/contact-us">Contact us</a></span><a class="chip" href="/privacy-policy">Privacy policy</a><a class="chip" href="/terms-and-conditions">Terms and Conditions</a><a class="chip" href="/warranty-policy">Warranty policy</a></footer>
</article></div></div>
@endsection
