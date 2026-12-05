@extends('admin.dashboard')

@section('admin_title', 'Products')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Products</h1><a class="btn btn-primary" href="{{ route('admin.product.add') }}">Add product</a></div>
<form method="GET" class="mb-4 flex max-w-md gap-2"><input class="field" type="search" name="q" value="{{ $search }}" placeholder="Search name or SKU" aria-label="Search products"><button class="btn btn-line">Search</button></form>
<div class="card overflow-x-auto"><table class="table"><thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
@forelse ($products as $item)
<tr><td><div class="flex min-w-56 items-center gap-3"><img src="{{ $item->mainImage() }}" alt="" class="size-12 rounded-lg bg-sand object-contain"><span><strong class="text-ink">{{ $item->name }}</strong><br><span class="text-xs">{{ $item->brand->name }} · {{ $item->sku }}</span> @if ($item->is_demo)<span class="badge">Demo</span>@endif</span></div></td>
<td>{{ $item->category->parent?->name }} / {{ $item->category->name }}</td><td>৳{{ number_format($item->price) }}</td><td>{{ $item->is_preorder ? 'Pre-order' : $item->stock }}</td><td><span class="badge">{{ $item->is_active ? 'Visible' : 'Hidden' }}</span></td>
<td><div class="flex justify-end gap-2"><a class="btn btn-line" href="{{ route('admin.product.edit', $item) }}">Edit</a><form method="POST" action="{{ route('admin.product.delete', $item) }}" data-confirm="Delete {{ $item->name }}?">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form></div></td></tr>
@empty
<tr><td colspan="6">No products found.</td></tr>
@endforelse
</tbody></table></div><div class="mt-4">{{ $products->links() }}</div>
@endsection
