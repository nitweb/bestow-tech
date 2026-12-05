@extends('frontend.dashboard')

@section('frontend_contents')
<div class="wrap"><nav class="crumb" aria-label="Breadcrumb"><a href="/">Home</a><span>/</span><span aria-current="page">Order Confirmation</span></nav><div class="mt-4"><h1 class="text-3xl sm:text-4xl">Order Confirmation</h1></div></div>
<div class="wrap mt-6"><p data-ok hidden class="mb-5 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800"><svg class="icon"><use href="#i-check"/></svg>Thank you. We have received your order.</p><div data-order data-json="{{ $order ? json_encode($order->toStorefront()) : '' }}"></div><div class="no-print mt-6 flex flex-wrap gap-2"><a class="btn btn-primary" href="/">Continue shopping</a><a class="btn btn-line" href="/track-order">Track order</a></div></div>
@endsection
