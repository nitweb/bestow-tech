<div class="card overflow-x-auto"><table class="table"><thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
@forelse ($orders as $item)
<tr><td><strong class="text-ink">{{ $item->number }}</strong><br><span class="text-xs">{{ $item->created_at->format('j M Y, g:i A') }}</span></td><td>{{ $item->name }}<br><span class="text-xs">{{ $item->phone }}</span></td><td>৳{{ number_format($item->total) }}</td><td>{{ $item->payment_method }}<br><span class="text-xs">{{ $item->paymentLabel() }}</span></td><td><span class="badge {{ $item->isCancelled() ? 'bg-red-50 text-red-800' : ($item->stage === \App\Models\Order::DELIVERED ? 'bg-emerald-50 text-emerald-800' : 'bg-brand-100') }}">{{ $item->statusLabel() }}</span></td><td class="text-right"><a class="btn btn-line" href="{{ route('admin.order.show', $item) }}">View</a></td></tr>
@empty
<tr><td colspan="6">No orders found.</td></tr>
@endforelse
</tbody></table></div>
