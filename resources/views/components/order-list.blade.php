@props(['orders'])
@forelse ($orders as $order)
<a href="{{ route('frontend.account.orders.show', $order->number) }}" class="card mb-3 flex flex-wrap items-center gap-x-4 gap-y-2 p-4 transition hover:border-brand-500">
    <span class="min-w-0 flex-1"><strong class="block text-ink">#{{ $order->number }}</strong><span class="text-sm">{{ $order->created_at->format('j M Y') }} · {{ $order->items->sum('qty') }} item(s) · {{ $order->payment_method }}</span></span>
    <span class="badge {{ $order->isCancelled() ? 'badge-no' : ($order->stage === \App\Models\Order::DELIVERED ? 'badge-ok' : 'badge-warn') }}">{{ $order->statusLabel() }}</span>
    <strong class="money text-ink">৳{{ number_format($order->total) }}</strong>
</a>
@empty
<div class="card p-8 text-center"><p>You have not placed any orders yet.</p><div class="mt-4 flex flex-wrap justify-center gap-2"><a class="btn btn-primary btn-sm" href="{{ route('frontend.categories') }}">Browse products</a><a class="btn btn-line btn-sm" href="{{ route('frontend.track_order') }}">Track an order</a></div></div>
@endforelse
