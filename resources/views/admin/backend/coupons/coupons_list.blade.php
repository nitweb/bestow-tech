@extends('admin.dashboard')

@section('admin_title', 'Coupons')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Coupons</h1><a class="btn btn-primary" href="{{ route('admin.coupon.add') }}">Add coupon</a></div>
<div class="card overflow-x-auto"><table class="table"><thead><tr><th>Code</th><th>Discount</th><th>Minimum spend</th><th>Used</th><th>Ends</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
@forelse ($coupons as $item)
<tr><td><strong class="text-ink">{{ $item->code }}</strong></td><td>{{ $item->type === 'flat' ? '৳'.number_format($item->value) : $item->value.'%'.($item->max_discount ? ' up to ৳'.number_format($item->max_discount) : '') }}</td><td>৳{{ number_format($item->min_spend) }}</td><td>{{ $item->used_count }}{{ $item->usage_limit ? ' / '.$item->usage_limit : '' }}</td><td>{{ $item->ends_at?->format('j M Y, g:i A') ?? 'No end' }}</td><td><span class="badge">{{ $item->isUsable() ? 'Active' : 'Inactive' }}</span></td>
<td class="text-right"><div class="flex justify-end gap-2"><a class="btn btn-line" href="{{ route('admin.coupon.edit', $item) }}">Edit</a><form method="POST" action="{{ route('admin.coupon.delete', $item) }}" data-confirm="Delete this coupon?">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form></div></td></tr>
@empty
<tr><td colspan="7">No coupons yet.</td></tr>
@endforelse
</tbody></table></div><div class="mt-4">{{ $coupons->links() }}</div>
@endsection
