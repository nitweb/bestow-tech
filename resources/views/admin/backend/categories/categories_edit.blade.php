@extends('admin.dashboard')

@section('admin_title', 'Edit category')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Edit category</h1></div>
<form method="POST" action="{{ route('admin.category.update', $category) }}" enctype="multipart/form-data" class="card grid max-w-4xl gap-4 p-5 sm:p-8">
@csrf @method('PATCH')
<div class="grid gap-4 sm:grid-cols-2">
<label class="block"><span class="label">Name</span><input class="field" type="text" name="name" value="{{ old('name', $category->name) }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">URL name (blank = from name)</span><input class="field" type="text" name="slug" value="{{ old('slug', $category->slug) }}" >@error('slug')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Parent</span><select class="field" name="parent_id"><option value="">None (main department)</option>@foreach ($parents as $parent)<option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id) == $parent->id)>{{ $parent->name }}</option>@endforeach</select>@error('parent_id')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Menu icon (main departments)</span><select class="field" name="icon"><option value="">Default</option>@foreach ($icons as $icon)<option @selected(old('icon', $category->icon) === $icon)>{{ $icon }}</option>@endforeach</select></label>
<label class="block"><span class="label">Sort order</span><input class="field" type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0" required>@error('sort_order')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Image (optional)</span><input type="file" name="image" accept="image/jpeg,image/png,image/webp">@error('image')<span class="err">{{ $message }}</span>@enderror</label>
</div>
<label class="block"><span class="label">Description</span><textarea class="field" name="description" rows="4" >{{ old('description', $category->description) }}</textarea>@error('description')<span class="err">{{ $message }}</span>@enderror</label>
<details class="rounded-xl border border-line p-4"><summary class="cursor-pointer font-semibold text-ink">Search engine text (optional)</summary><div class="mt-3 grid gap-4"><label class="block"><span class="label">Title</span><input class="field" type="text" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}" >@error('meta_title')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Description</span><input class="field" type="text" name="meta_description" value="{{ old('meta_description', $category->meta_description) }}" >@error('meta_description')<span class="err">{{ $message }}</span>@enderror</label>
</div></details>
<label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" class="rounded border-line text-brand-600" @checked(old('_token') ? old('is_active') : $category->is_active)> Visible on the website</label>
<div class="flex gap-2"><button class="btn btn-primary">Save</button><a class="btn btn-line" href="{{ route('admin.category.list') }}">Back</a></div>
</form>
@endsection
