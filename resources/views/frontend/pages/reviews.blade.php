@extends('frontend.dashboard')

@section('frontend_contents')
<div class="wrap"><nav class="pt-5 text-xs" aria-label="Breadcrumb"><a href="/">Home</a> / <span class="text-ink">Customer Reviews</span></nav><div class="corner mt-4 pl-5 pt-3"><h1 class="text-3xl sm:text-4xl">Customer Reviews</h1><p class="mt-2 max-w-2xl">Reviews you submit appear here and on the product page. Ratings in this preview are demo data.</p></div></div><div class="wrap mt-6"><ul class="grid gap-3 md:grid-cols-2" data-mine></ul></div><section class="wrap mt-14 sm:mt-20 "><div class="mb-6 flex items-end justify-between gap-4"><div><p class="eyebrow">Ratings</p><h2 class="h-sec mt-1">Highest rated (demo)</h2></div></div><div class="grid-products" data-rated></div></section>
@endsection
