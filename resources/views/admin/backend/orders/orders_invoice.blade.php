<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Invoice {{ $order->number }} | Bestow Tech BD</title>
@vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="bg-white">
<main class="mx-auto max-w-3xl p-6 sm:p-10">
<div class="mb-6 flex justify-end print:hidden"><button type="button" class="btn btn-primary" data-print>Print or save as PDF</button></div>
<header class="flex flex-wrap items-start justify-between gap-4 border-b-2 border-brand-500 pb-5"><div><img src="/assets/frontend/images/logo/wordmark.svg" width="170" height="40" alt="Bestow Tech"><p class="mt-2">{{ config('app.name') }}<br>{{ \App\Support\Site::get('branch1_address') }}<br>{{ \App\Support\Site::get('phone_primary') }}</p></div><div class="text-right"><h1 class="text-2xl">Invoice</h1><p>{{ $order->number }}<br>{{ $order->created_at->format('j M Y') }}<br>Status: {{ $order->statusLabel() }}</p></div></header>
<section class="mt-5 grid gap-4 sm:grid-cols-2"><div><h2 class="text-base">Bill to</h2><p>{{ $order->name }}<br>{{ $order->phone }}<br>{{ $order->email }}<br>{{ $order->address }}, {{ $order->area }}, {{ $order->district }}</p></div><div class="sm:text-right"><h2 class="text-base">Payment</h2><p>{{ $order->payment_method }}<br>{{ $order->paymentLabel() }}@if ($order->payment_reference)<br>Ref: {{ $order->payment_reference }}@endif</p></div></section>
<table class="table mt-6"><thead><tr><th>Item</th><th>Price</th><th>Qty</th><th class="text-right">Amount</th></tr></thead><tbody>
@foreach ($order->items as $item)
<tr><td>{{ $item->name }}</td><td>৳{{ number_format($item->price) }}</td><td>{{ $item->qty }}</td><td class="text-right">৳{{ number_format($item->price * $item->qty) }}</td></tr>
@endforeach
</tbody></table>
<dl class="mt-4 ml-auto grid max-w-xs gap-1"><div class="flex justify-between"><dt>Subtotal</dt><dd>৳{{ number_format($order->subtotal) }}</dd></div>@if ($order->discount)<div class="flex justify-between"><dt>Discount</dt><dd>−৳{{ number_format($order->discount) }}</dd></div>@endif<div class="flex justify-between"><dt>Delivery</dt><dd>৳{{ number_format($order->shipping) }}</dd></div><div class="flex justify-between border-t border-line pt-2 text-lg font-semibold text-ink"><dt>Total</dt><dd>৳{{ number_format($order->total) }}</dd></div></dl>
<p class="mt-10 text-center text-mute">Thank you for shopping with {{ config('app.name') }}.</p>
</main>
</body>
</html>
