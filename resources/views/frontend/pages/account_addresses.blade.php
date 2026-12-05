@extends('frontend.dashboard')

@section('frontend_contents')
<x-account-shell title="Address Book" :user="$user">
<ul class="grid gap-3 sm:grid-cols-2">
@forelse ($addresses as $address)
<li class="card p-4 text-sm"><span class="badge badge-warn">{{ $address->label }}</span> @if ($address->is_default)<span class="badge badge-ok">Default</span>@endif
<p class="mt-2"><strong class="text-ink">{{ $address->name }}</strong><br>{{ $address->line() }}<br>{{ $address->phone }}</p>
<div class="mt-3 flex flex-wrap gap-2"><a class="btn btn-line btn-sm" href="{{ route('frontend.account.addresses', ['edit' => $address->id]) }}#address-form">Edit</a>
@unless ($address->is_default)<form method="POST" action="{{ route('frontend.account.addresses.default', $address->id) }}">@csrf @method('PATCH')<button class="btn btn-line btn-sm">Make default</button></form>@endunless
<form method="POST" action="{{ route('frontend.account.addresses.delete', $address->id) }}" data-confirm="Remove this address?" data-confirm-button="Remove">@csrf @method('DELETE')<button class="btn btn-line btn-sm">Remove</button></form></div></li>
@empty
<li class="card p-6 text-sm">No saved addresses.</li>
@endforelse
</ul>
<form id="address-form" data-form="address" data-server data-locations data-district="{{ old('district', $editing?->district->name) }}" data-area="{{ old('area', $editing?->area->name) }}" novalidate method="POST" action="{{ $editing ? route('frontend.account.addresses.update', $editing->id) : route('frontend.account.addresses.store') }}" class="card mt-5 grid scroll-mt-40 gap-4 p-5 sm:grid-cols-2">@csrf @if ($editing) @method('PATCH') @endif
<h2 class="text-lg sm:col-span-2">{{ $editing ? 'Edit address' : 'Add an address' }}</h2>
<label class="block"><span class="label">Label</span><select class="field" name="label">@foreach (\App\Models\Address::LABELS as $label)<option @selected(old('label', $editing?->label) === $label)>{{ $label }}</option>@endforeach</select></label>
<label class="block "><span class="label">Recipient name</span><input class="field" type="text" name="name" value="{{ old('name', $editing?->name ?? $user->name) }}" required>@error('name') <span class="err">{{ $message }}</span> @enderror</label>
<label class="block "><span class="label">Mobile number</span><input class="field" type="tel" name="phone" value="{{ old('phone', $editing?->phone ?? $user->phone) }}" required>@error('phone') <span class="err">{{ $message }}</span> @enderror</label>
<label class="block"><span class="label">District</span><select class="field" name="district" required><option value="">Select district</option>@foreach ($districts as $district)<option>{{ $district }}</option>@endforeach</select>@error('district') <span class="err">{{ $message }}</span> @enderror</label>
<label class="block"><span class="label">Area / Thana</span><select class="field" name="area" required></select>@error('area') <span class="err">{{ $message }}</span> @enderror</label>
<label class="block sm:col-span-2"><span class="label">Street address</span><textarea class="field" rows="4" name="address" required minlength="8">{{ old('address', $editing?->street) }}</textarea>@error('address') <span class="err">{{ $message }}</span> @enderror</label>
<div class="flex gap-2 sm:col-span-2"><button class="btn btn-primary">Save address</button>@if ($editing)<a class="btn btn-line" href="{{ route('frontend.account.addresses') }}">Cancel</a>@endif</div></form>
</x-account-shell>
@endsection
