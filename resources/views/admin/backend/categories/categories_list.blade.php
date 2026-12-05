@extends('admin.dashboard')

@section('admin_title', 'Categories')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Categories</h1><a class="btn btn-primary" href="{{ route('admin.category.add') }}">Add category</a></div>
<div class="card overflow-x-auto"><table class="table"><thead><tr><th>Category</th><th>Products</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
@foreach ($departments as $department)
@foreach (collect([$department])->concat($department->children) as $item)
<tr><td>@if ($item->parent_id)<span class="pl-6">{{ $item->name }}</span>@else<strong class="text-ink">{{ $item->name }}</strong>@endif</td><td>{{ $item->parent_id ? $item->products_count : '' }}</td><td><span class="badge">{{ $item->is_active ? 'Visible' : 'Hidden' }}</span></td>
<td><div class="flex justify-end gap-2"><a class="btn btn-line" href="{{ route('admin.category.edit', $item) }}">Edit</a><form method="POST" action="{{ route('admin.category.delete', $item) }}" data-confirm="Delete {{ $item->name }}?">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form></div></td></tr>
@endforeach
@endforeach
</tbody></table></div>
@endsection
