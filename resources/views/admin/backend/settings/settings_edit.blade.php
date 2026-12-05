@extends('admin.dashboard')

@section('admin_title', 'Site settings')

@section('admin_contents')
<div class="mb-5"><h1 class="text-2xl">Site settings</h1></div>
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.setting.update') }}" class="grid max-w-3xl gap-5">
@csrf @method('PATCH')
<section class="card grid gap-4 p-5 sm:p-8"><h2 class="text-lg">Header logo</h2><img src="{{ $values['logo'] }}" alt="Current logo" width="120" height="56" class="h-14 w-auto justify-self-start object-contain"><label class="block"><span class="label">New logo (JPG, PNG or WebP)</span><input class="field" type="file" name="logo" accept="image/jpeg,image/png,image/webp">@error('logo')<span class="err">{{ $message }}</span>@enderror</label></section>
@foreach ($groups as $group => $fields)
<section class="card grid gap-4 p-5 sm:p-8"><h2 class="text-lg">{{ $group }}</h2>
@foreach ($fields as $key => [$label, $type])
<label class="block"><span class="label">{{ $label }}</span>@if ($type === 'textarea')<textarea class="field" name="{{ $key }}" rows="3">{{ old($key, $values[$key]) }}</textarea>@else<input class="field" name="{{ $key }}" value="{{ old($key, $values[$key]) }}">@endif @error($key)<span class="err">{{ $message }}</span>@enderror</label>
@endforeach
</section>
@endforeach
<div><button class="btn btn-primary">Save settings</button></div>
</form>
@endsection
