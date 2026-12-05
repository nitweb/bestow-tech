@extends('admin.dashboard')

@section('admin_title', 'Edit brand')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Edit brand</h1></div>
<form method="POST" action="{{ route('admin.brand.update', $brand) }}" enctype="multipart/form-data" class="card grid max-w-4xl gap-4 p-5 sm:p-8">
@csrf @method('PATCH')
<div class="grid gap-4 sm:grid-cols-2">
<label class="block"><span class="label">Name</span><input class="field" type="text" name="name" value="{{ old('name', $brand->name) }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">URL name (blank = from name)</span><input class="field" type="text" name="slug" value="{{ old('slug', $brand->slug) }}" >@error('slug')<span class="err">{{ $message }}</span>@enderror</label>
</div>
<label class="block"><span class="label">Logo (JPG, PNG or WebP)</span>@if ($brand->logo)<img src="{{ $brand->logo }}" alt="" class="mb-2 h-12">@endif<input type="file" name="logo" accept="image/jpeg,image/png,image/webp">@error('logo')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Description</span><textarea class="field" name="description" rows="4" >{{ old('description', $brand->description) }}</textarea>@error('description')<span class="err">{{ $message }}</span>@enderror</label>
<details class="rounded-xl border border-line p-4"><summary class="cursor-pointer font-semibold text-ink">Search engine text (optional)</summary><div class="mt-3 grid gap-4"><label class="block"><span class="label">Title</span><input class="field" type="text" name="meta_title" value="{{ old('meta_title', $brand->meta_title) }}" >@error('meta_title')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Description</span><input class="field" type="text" name="meta_description" value="{{ old('meta_description', $brand->meta_description) }}" >@error('meta_description')<span class="err">{{ $message }}</span>@enderror</label>
</div></details>
<label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" class="rounded border-line text-brand-600" @checked(old('_token') ? old('is_active') : $brand->is_active)> Visible on the website</label>
<div class="flex gap-2"><button class="btn btn-primary">Save</button><a class="btn btn-line" href="{{ route('admin.brand.list') }}">Back</a></div>
</form>
@endsection
