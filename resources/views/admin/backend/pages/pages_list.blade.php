@extends('admin.dashboard')

@section('admin_title', 'Pages')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Pages</h1><a class="btn btn-primary" href="{{ route('admin.page.add') }}">Add page</a></div>
<div class="card overflow-x-auto"><table class="table"><thead><tr><th>Title</th><th>Address</th><th>Content</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
@foreach ($pages as $item)
<tr><td><strong class="text-ink">{{ $item->title }}</strong></td><td><a class="link" href="{{ $item->url() }}" target="_blank" rel="noopener">{{ $item->url() }}</a></td><td>{{ filled($item->body) ? 'Your text' : 'Original design text' }}</td><td><span class="badge">{{ $item->is_published ? 'Published' : 'Hidden' }}</span></td>
<td class="text-right"><div class="flex justify-end gap-2"><a class="btn btn-line" href="{{ route('admin.page.edit', $item) }}">Edit</a>@unless ($item->is_system)<form method="POST" action="{{ route('admin.page.delete', $item) }}" data-confirm="Delete this page?">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form>@endunless</div></td></tr>
@endforeach
</tbody></table></div><div class="mt-4">{{ $pages->links() }}</div>
@endsection
