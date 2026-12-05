@extends('admin.dashboard')

@section('admin_title', 'Delivery charges')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Delivery charges</h1></div>
<p class="mb-4 max-w-2xl">The website's checkout preview starts reading these values in Phase 7.</p>
<div class="grid max-w-3xl gap-4">
@foreach ($zones as $zone)
<form method="POST" action="{{ route('admin.delivery.update', $zone) }}" class="card grid items-end gap-3 p-5 sm:grid-cols-[1fr_160px_auto]">
@csrf @method('PATCH')
<label class="block"><span class="label">Zone ({{ $zone->districts_count }} districts)</span><input class="field" name="name" value="{{ $zone->name }}" required></label>
<label class="block"><span class="label">Charge (৳)</span><input class="field" type="number" min="0" name="charge" value="{{ $zone->charge }}" required></label>
<button class="btn btn-primary">Save</button>
</form>
@endforeach
@if ($errors->any())<p class="err" role="alert">{{ $errors->first() }}</p>@endif
</div>
@endsection
