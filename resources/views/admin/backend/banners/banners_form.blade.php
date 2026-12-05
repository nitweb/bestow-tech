@extends('admin.dashboard')

@section('admin_title', $banner->exists ? 'Edit banner' : 'Add banner')

@section('admin_contents')
<div class="mb-5"><h1 class="text-2xl">{{ $banner->exists ? 'Edit banner' : 'Add banner' }}</h1></div>
<form method="POST" enctype="multipart/form-data" action="{{ $banner->exists ? route('admin.banner.update', $banner) : route('admin.banner.store') }}" class="card grid max-w-3xl gap-4 p-5 sm:grid-cols-2 sm:p-8">
@csrf @if ($banner->exists) @method('PATCH') @endif
<label class="block"><span class="label">Place</span><select class="field" name="placement">@foreach (\App\Models\Banner::PLACEMENTS as $key => $label)<option value="{{ $key }}" @selected(old('placement', $banner->placement) === $key)>{{ $label }}</option>@endforeach</select>@error('placement')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Background</span><select class="field" name="tone">@foreach (['sand' => 'Sand', 'brand' => 'Light orange', 'white' => 'White'] as $key => $label)<option value="{{ $key }}" @selected(old('tone', $banner->tone) === $key)>{{ $label }}</option>@endforeach</select>@error('tone')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block sm:col-span-2"><span class="label">Title (a new line starts a new line on the slider)</span><textarea class="field" name="title" rows="2" required maxlength="120">{{ old('title', $banner->title) }}</textarea>@error('title')<span class="err">{{ $message }}</span>@enderror</label>
@foreach (['eyebrow' => 'Small label above the title', 'text' => 'Description (slider only)', 'button_label' => 'Button text', 'link' => 'Link (e.g. /offers)'] as $name => $label)
<label class="block"><span class="label">{{ $label }}</span><input class="field" name="{{ $name }}" value="{{ old($name, $banner->$name) }}" @required($name === 'link')>@error($name)<span class="err">{{ $message }}</span>@enderror</label>
@endforeach
<label class="block"><span class="label">Order (smaller comes first)</span><input class="field" type="number" min="0" max="999" name="sort" value="{{ old('sort', $banner->sort) }}" required>@error('sort')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Image (JPG, PNG or WebP, up to 4 MB)</span><input class="field" type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(! $banner->exists)>@if ($banner->image)<img src="{{ $banner->image }}" alt="" width="96" height="96" class="mt-2 size-24 object-contain">@endif @error('image')<span class="err">{{ $message }}</span>@enderror</label>
<label class="flex items-center gap-2 sm:col-span-2"><input type="checkbox" name="is_active" value="1" class="rounded border-line text-brand-600" @checked(old('_token') ? old('is_active') : $banner->is_active)> Visible on the website</label>
<div class="flex gap-2 sm:col-span-2"><button class="btn btn-primary">Save</button><a class="btn btn-line" href="{{ route('admin.banner.list') }}">Back</a></div>
</form>
@endsection
