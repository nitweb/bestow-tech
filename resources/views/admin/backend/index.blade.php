@extends('admin.dashboard')

@section('admin_title', 'Dashboard')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Dashboard</h1></div>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
@foreach ($stats as $label => $value)
    <div class="card p-5"><p class="text-xs font-semibold uppercase tracking-wide text-mute">{{ $label }}</p><p class="mt-2 text-3xl font-semibold text-ink">{{ number_format($value) }}</p></div>
@endforeach
</div>
@if ($recent !== null)
<h2 class="mt-8 mb-3 text-lg">Sales</h2>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
@foreach ($sales as $label => $value)
    <div class="card p-5"><p class="text-xs font-semibold uppercase tracking-wide text-mute">{{ $label }}</p><p class="mt-2 text-3xl font-semibold text-ink">{{ $value }}</p></div>
@endforeach
</div>
<h2 class="mt-8 mb-3 text-lg">Recent orders</h2>
@include('admin.backend.orders.orders_table', ['orders' => $recent])
@endif
@endsection
