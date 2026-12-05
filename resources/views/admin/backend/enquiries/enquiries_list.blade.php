@extends('admin.dashboard')

@section('admin_title', 'Messages')

@section('admin_contents')
<div class="mb-5"><h1 class="text-2xl">Messages</h1></div>
<nav class="mb-4 flex flex-wrap gap-2" aria-label="Filter"><a class="btn {{ $type ? 'btn-line' : 'btn-primary' }}" href="{{ route('admin.enquiry.list') }}">All</a>@foreach (\App\Models\Enquiry::TYPES as $key => $label)<a class="btn {{ $type === $key ? 'btn-primary' : 'btn-line' }}" href="{{ route('admin.enquiry.list', ['type' => $key]) }}">{{ $label }}s</a>@endforeach</nav>
<div class="card overflow-x-auto"><table class="table"><thead><tr><th>Received</th><th>Type</th><th>From</th><th>Subject</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
@forelse ($enquiries as $item)
<tr><td>{{ $item->created_at->format('j M Y, g:i A') }}</td><td>{{ \App\Models\Enquiry::TYPES[$item->type] ?? $item->type }}</td><td><strong class="text-ink">{{ $item->name ?? $item->email }}</strong>@if ($item->phone)<br>{{ $item->phone }}@endif</td><td>{{ $item->subject }}</td><td><span class="badge">{{ $item->type === 'newsletter' ? 'Subscribed' : ($item->handled_at ? 'Handled' : 'New') }}</span></td>
<td class="text-right"><div class="flex justify-end gap-2"><a class="btn btn-line" href="{{ route('admin.enquiry.show', $item) }}">View</a><form method="POST" action="{{ route('admin.enquiry.delete', $item) }}" data-confirm="Delete this entry?">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form></div></td></tr>
@empty
<tr><td colspan="6">Nothing here yet.</td></tr>
@endforelse
</tbody></table></div><div class="mt-4">{{ $enquiries->links() }}</div>
@endsection
