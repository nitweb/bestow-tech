@extends('admin.dashboard')

@section('admin_title', 'Dashboard')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Dashboard</h1></div>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
@foreach ($stats as $label => $value)
    <div class="card p-5"><p class="text-xs font-semibold uppercase tracking-wide text-mute">{{ $label }}</p><p class="mt-2 text-3xl font-semibold text-ink">{{ number_format($value) }}</p></div>
@endforeach
</div>
<div class="card mt-4 p-5"><h2 class="text-lg">Coming next</h2><p class="mt-1">Products, categories and brands arrive in Phase 4. Orders and sales figures arrive in Phase 7.</p></div>
@endsection
