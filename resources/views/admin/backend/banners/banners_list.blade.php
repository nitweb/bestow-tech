@extends('admin.dashboard')

@section('admin_title', 'Banners')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Banners</h1><a class="btn btn-primary" href="{{ route('admin.banner.add') }}">Add banner</a></div>
<div class="card overflow-x-auto"><table class="table"><thead><tr><th>Image</th><th>Title</th><th>Place</th><th>Order</th><th>Link</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
@forelse ($banners as $item)
<tr><td><img src="{{ $item->image }}" alt="" width="56" height="56" class="size-14 rounded-xl object-contain"></td><td><strong class="text-ink">{{ $item->title }}</strong></td><td>{{ \App\Models\Banner::PLACEMENTS[$item->placement] ?? $item->placement }}</td><td>{{ $item->sort }}</td><td>{{ $item->link }}</td><td><span class="badge">{{ $item->is_active ? 'Visible' : 'Hidden' }}</span></td>
<td class="text-right"><div class="flex justify-end gap-2"><a class="btn btn-line" href="{{ route('admin.banner.edit', $item) }}">Edit</a><form method="POST" action="{{ route('admin.banner.delete', $item) }}" data-confirm="Delete this banner?">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form></div></td></tr>
@empty
<tr><td colspan="7">No banners yet.</td></tr>
@endforelse
</tbody></table></div>
@endsection
