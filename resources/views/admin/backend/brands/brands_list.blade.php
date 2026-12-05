@extends('admin.dashboard')

@section('admin_title', 'Brands')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Brands</h1><a class="btn btn-primary" href="{{ route('admin.brand.add') }}">Add brand</a></div>
<div class="card overflow-x-auto"><table class="table"><thead><tr><th>Brand</th><th>Products</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
@foreach ($brands as $item)
<tr><td><strong class="text-ink">{{ $item->name }}</strong></td><td>{{ $item->products_count }}</td><td><span class="badge">{{ $item->is_active ? 'Visible' : 'Hidden' }}</span></td>
<td><div class="flex justify-end gap-2"><a class="btn btn-line" href="{{ route('admin.brand.edit', $item) }}">Edit</a><form method="POST" action="{{ route('admin.brand.delete', $item) }}" data-confirm="Delete {{ $item->name }}?">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form></div></td></tr>
@endforeach
</tbody></table></div><div class="mt-4">{{ $brands->links() }}</div>
@endsection
