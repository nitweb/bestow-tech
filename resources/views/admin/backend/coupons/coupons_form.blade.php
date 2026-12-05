@extends('admin.dashboard')

@section('admin_title', $coupon->exists ? 'Edit coupon' : 'Add coupon')

@section('admin_contents')
<div class="mb-5"><h1 class="text-2xl">{{ $coupon->exists ? 'Edit coupon' : 'Add coupon' }}</h1></div>
<form method="POST" action="{{ $coupon->exists ? route('admin.coupon.update', $coupon) : route('admin.coupon.store') }}" class="card grid max-w-3xl gap-4 p-5 sm:grid-cols-2 sm:p-8">
@csrf @if ($coupon->exists) @method('PATCH') @endif
<label class="block"><span class="label">Code</span><input class="field uppercase" name="code" value="{{ old('code', $coupon->code) }}" required maxlength="40">@error('code')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Type</span><select class="field" name="type"><option value="percent" @selected(old('type', $coupon->type) === 'percent')>Percent off</option><option value="flat" @selected(old('type', $coupon->type) === 'flat')>Fixed amount off (৳)</option></select>@error('type')<span class="err">{{ $message }}</span>@enderror</label>
@foreach (['value' => 'Value (percent or ৳)', 'max_discount' => 'Largest discount ৳ (percent only, optional)', 'min_spend' => 'Minimum spend ৳', 'usage_limit' => 'Total uses allowed (blank = no limit)'] as $name => $label)
<label class="block"><span class="label">{{ $label }}</span><input class="field" type="number" min="0" name="{{ $name }}" value="{{ old($name, $coupon->$name) }}" @required($name === 'value')>@error($name)<span class="err">{{ $message }}</span>@enderror</label>
@endforeach
@foreach (['starts_at' => 'Starts (optional)', 'ends_at' => 'Ends (optional)'] as $name => $label)
<label class="block"><span class="label">{{ $label }}</span><input class="field" type="datetime-local" name="{{ $name }}" value="{{ old($name, $coupon->$name?->format('Y-m-d\TH:i')) }}">@error($name)<span class="err">{{ $message }}</span>@enderror</label>
@endforeach
<label class="flex items-center gap-2 sm:col-span-2"><input type="checkbox" name="is_active" value="1" class="rounded border-line text-brand-600" @checked(old('_token') ? old('is_active') : $coupon->is_active)> Active</label>
<div class="flex gap-2 sm:col-span-2"><button class="btn btn-primary">Save</button><a class="btn btn-line" href="{{ route('admin.coupon.list') }}">Back</a></div>
</form>
@endsection
