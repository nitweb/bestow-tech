@extends('frontend.dashboard')

@section('frontend_contents')
<div class="wrap"><nav class="crumb" aria-label="Breadcrumb"><a href="/">Home</a><span>/</span><a aria-current="page">Privacy Policy</a></nav>
<header class="pt-6 sm:pt-8"><p class="eyebrow">Your information</p><h1 class="mt-2 text-3xl sm:text-4xl">Privacy Policy</h1><p class="mt-2 max-w-2xl">What we collect, why we collect it, and the choices you have.</p><p class="mt-3 inline-flex items-start gap-2 rounded-xl border border-brand-200 bg-brand-50 px-3 py-2 text-xs text-ink"><svg class="icon !size-4 text-brand-700" aria-hidden="true"><use href="#i-info"/></svg><span><strong>Draft text.</strong> Bestow Tech should review and approve this before launch.</span></p></header>
<div class="policy">
@include('frontend.layouts.policy_nav')
<article class="policy-body">
<section id="information-we-collect" class="policy-card" aria-labelledby="information-we-collect-h"><h2 id="information-we-collect-h">Information We Collect</h2><div class="policy-copy"><p>We collect the details you give us when ordering or contacting us: name, phone number, email and address.</p></div></section>
<section id="how-we-use-it" class="policy-card" aria-labelledby="how-we-use-it-h"><h2 id="how-we-use-it-h">How We Use It</h2><div class="policy-copy"><ul><li>To process and deliver orders</li><li>To provide warranty and support</li><li>To send offers, only if you opt in</li></ul></div></section>
<section id="who-we-share-it-with" class="policy-card" aria-labelledby="who-we-share-it-with-h"><h2 id="who-we-share-it-with-h">Who We Share It With</h2><div class="policy-copy"><p>We share information only with delivery and payment partners as needed, or where the law requires it.</p></div></section>
<section id="payments" class="policy-card" aria-labelledby="payments-h"><h2 id="payments-h">Payments</h2><div class="policy-copy"><p>No card or mobile wallet details are collected on this site.</p><p>The payment method you choose at checkout is recorded with your order. This preview takes no payment.</p></div></section>
<section id="cookies" class="policy-card" aria-labelledby="cookies-h"><h2 id="cookies-h">Cookies</h2><div class="policy-copy"><p>This preview uses your browser’s local storage to remember your cart, wishlist, comparison list and preferences. You can clear it at any time in your browser settings.</p><p>Embedded services, such as the Google Map on the contact page, may set their own cookies.</p></div></section>
<section id="your-choices" class="policy-card" aria-labelledby="your-choices-h"><h2 id="your-choices-h">Your Choices</h2><div class="policy-copy"><p>You can ask us to correct or delete your data by writing to <a href="mailto:info@bestowtechbd.com">info@bestowtechbd.com</a>.</p><p>This preview stores data only in your browser.</p></div></section>
<footer class="flex flex-wrap items-center gap-2 px-1 pt-3 text-sm"><span class="mr-auto">Questions? <a class="link" href="/contact-us">Contact us</a></span><a class="chip" href="/return-policy">Return and Refund policy</a><a class="chip" href="/terms-and-conditions">Terms and Conditions</a><a class="chip" href="/warranty-policy">Warranty policy</a></footer>
</article></div></div>
@endsection
