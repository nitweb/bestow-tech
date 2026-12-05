@extends('admin.dashboard')

@section('admin_title', 'Order '.$order->number)

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><div><h1 class="text-2xl">Order {{ $order->number }}</h1><p>{{ $order->created_at->format('j M Y, g:i A') }} · <span class="badge">{{ $order->statusLabel() }}</span> <span class="badge">{{ $order->paymentLabel() }}</span></p></div><div class="flex gap-2"><a class="btn btn-primary" href="{{ route('admin.order.invoice', $order) }}" target="_blank" rel="noopener">Invoice</a><a class="btn btn-line" href="{{ route('admin.order.list') }}">Back</a></div></div>
@error('order')<p class="err mb-4" role="alert">{{ $message }}</p>@enderror
<div class="grid items-start gap-4 xl:grid-cols-[1.5fr_1fr]">
<div class="grid min-w-0 gap-4">
<div class="card overflow-x-auto"><table class="table"><thead><tr><th>Product</th><th>Price</th><th>Qty</th><th class="text-right">Total</th></tr></thead><tbody>
@foreach ($order->items as $item)
<tr><td><strong class="text-ink">{{ $item->name }}</strong>@if ($item->sku)<br><span class="text-xs">SKU {{ $item->sku }}</span>@endif @unless ($item->took_stock)<span class="badge">Pre-order</span>@endunless</td><td>৳{{ number_format($item->price) }}</td><td>{{ $item->qty }}</td><td class="text-right">৳{{ number_format($item->price * $item->qty) }}</td></tr>
@endforeach
</tbody></table>
<dl class="ml-auto grid max-w-xs gap-1 p-4"><div class="flex justify-between"><dt>Subtotal</dt><dd>৳{{ number_format($order->subtotal) }}</dd></div>@if ($order->discount)<div class="flex justify-between"><dt>Discount ({{ $order->coupon_code }})</dt><dd>−৳{{ number_format($order->discount) }}</dd></div>@endif<div class="flex justify-between"><dt>Delivery ({{ $order->zone }})</dt><dd>৳{{ number_format($order->shipping) }}</dd></div><div class="flex justify-between font-semibold text-ink"><dt>Total</dt><dd>৳{{ number_format($order->total) }}</dd></div></dl></div>
<div class="card p-5"><h2 class="text-lg">Customer and delivery</h2><p class="mt-2">{{ $order->name }}<br>{{ $order->phone }} · {{ $order->email }}<br>{{ $order->address }}, {{ $order->area }}, {{ $order->district }}</p>@if ($order->note)<p class="mt-2"><strong>Note:</strong> {{ $order->note }}</p>@endif @if ($order->user && auth('admin')->user()->hasPermission('customers.view'))<a class="btn btn-line mt-3" href="{{ route('admin.customer.show', $order->user) }}">Customer account</a>@endif</div>
<div class="card p-5"><h2 class="text-lg">History</h2><ul class="mt-2 grid gap-1">@foreach ($order->events as $event)<li>{{ $event->created_at->format('j M, g:i A') }} · {{ $event->label }}@if ($event->admin) · {{ $event->admin->name }}@endif</li>@endforeach</ul></div>
</div>
<div class="grid gap-4">
@unless ($order->isCancelled())
<form method="POST" action="{{ route('admin.order.status', $order) }}" class="card grid gap-3 p-5">@csrf @method('PATCH')<label class="block"><span class="label">Order status</span><select class="field" name="stage">@foreach (\App\Models\Order::STAGES as $i => $label)<option value="{{ $i }}" @selected($order->stage === $i)>{{ $label }}</option>@endforeach</select></label><button class="btn btn-primary">Update status</button></form>
@endunless
<form method="POST" action="{{ route('admin.order.payment', $order) }}" class="card grid gap-3 p-5">@csrf @method('PATCH')<p><strong>Method:</strong> {{ $order->payment_method }}</p><label class="block"><span class="label">Payment status</span><select class="field" name="payment_status">@foreach (\App\Models\Order::PAYMENT_STATUSES as $key => $label)<option value="{{ $key }}" @selected($order->payment_status === $key)>{{ $label }}</option>@endforeach</select></label><label class="block"><span class="label">Transaction reference</span><input class="field" name="payment_reference" value="{{ $order->payment_reference }}" maxlength="100"></label><label class="block"><span class="label">Internal note (not shown to the customer)</span><textarea class="field" name="admin_note" rows="3" maxlength="1000">{{ $order->admin_note }}</textarea></label><button class="btn btn-primary">Save payment</button></form>
@if (! $order->isCancelled() && $order->stage < \App\Models\Order::DELIVERED)
<form method="POST" action="{{ route('admin.order.cancel', $order) }}" class="card p-5" data-confirm="Cancel this order?" data-confirm-text="Stock is returned. A cancelled order cannot be reopened." data-confirm-button="Cancel order">@csrf @method('PATCH')<button class="btn btn-danger w-full">Cancel order</button></form>
@endif
</div>
</div>
@endsection
