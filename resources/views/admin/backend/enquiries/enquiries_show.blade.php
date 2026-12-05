@extends('admin.dashboard')

@section('admin_title', 'Message')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">{{ \App\Models\Enquiry::TYPES[$enquiry->type] ?? 'Message' }}</h1><a class="btn btn-line" href="{{ route('admin.enquiry.list') }}">Back</a></div>
<section class="card grid max-w-3xl gap-3 p-5 sm:p-8">
<dl class="grid gap-3">
@foreach (['Received' => $enquiry->created_at->format('j M Y, g:i A'), 'Name' => $enquiry->name, 'Mobile' => $enquiry->phone, 'Email' => $enquiry->email, 'Subject' => $enquiry->subject, 'Order or invoice' => $enquiry->order_ref, 'Product' => $enquiry->product] as $label => $value)
@if ($value)<div class="grid gap-1 sm:grid-cols-[10rem_1fr]"><dt class="text-mute">{{ $label }}</dt><dd class="text-ink">{{ $value }}</dd></div>@endif
@endforeach
</dl>
@if ($enquiry->message)<p class="whitespace-pre-line rounded-xl bg-sand p-4 text-ink">{{ $enquiry->message }}</p>@endif
@if ($enquiry->type !== 'newsletter')<form method="POST" action="{{ route('admin.enquiry.handle', $enquiry) }}">@csrf @method('PATCH')<button class="btn btn-primary">{{ $enquiry->handled_at ? 'Mark as new' : 'Mark as handled' }}</button></form>@endif
</section>
@endsection
