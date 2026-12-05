@extends('admin.dashboard')

@section('admin_title', 'Edit product')

@section('admin_contents')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl">Edit product</h1>@if ($product->is_active)<a class="btn btn-line" href="{{ route('frontend.product', $product->slug) }}" target="_blank" rel="noopener">View on website</a>@endif</div>
<form method="POST" action="{{ route('admin.product.update', $product) }}" enctype="multipart/form-data" class="card grid max-w-4xl gap-4 p-5 sm:p-8">
@csrf @method('PATCH')
<div class="grid gap-4 sm:grid-cols-2">
<label class="block"><span class="label">Product name</span><input class="field" type="text" name="name" value="{{ old('name', $product->name) }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">URL name (blank = from product name)</span><input class="field" type="text" name="slug" value="{{ old('slug', $product->slug) }}" >@error('slug')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Category</span><select class="field" name="category_id" required><option value="">Select a subcategory</option>@foreach ($departments as $department)<optgroup label="{{ $department->name }}">@foreach ($department->children as $child)<option value="{{ $child->id }}" @selected(old('category_id', $product->category_id) == $child->id)>{{ $child->name }}</option>@endforeach</optgroup>@endforeach</select>@error('category_id')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Brand</span><select class="field" name="brand_id" required><option value="">Select a brand</option>@foreach ($brands as $item)<option value="{{ $item->id }}" @selected(old('brand_id', $product->brand_id) == $item->id)>{{ $item->name }}</option>@endforeach</select>@error('brand_id')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Price (৳)</span><input class="field" type="number" name="price" value="{{ old('price', $product->price) }}" min="1" required>@error('price')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Regular price before discount (optional)</span><input class="field" type="number" name="old_price" value="{{ old('old_price', $product->old_price) }}" min="1">@error('old_price')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Stock quantity</span><input class="field" type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required>@error('stock')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">SKU / model</span><input class="field" type="text" name="sku" value="{{ old('sku', $product->sku) }}" >@error('sku')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Warranty</span><input class="field" type="text" name="warranty" value="{{ old('warranty', $product->warranty) }}" >@error('warranty')<span class="err">{{ $message }}</span>@enderror</label>
</div>
<label class="block"><span class="label">Specifications, one "Name: value" per line</span><textarea class="field" name="specs" rows="8" >{{ old('specs', collect($product->exists ? $product->specs() : [])->map(fn ($v, $k) => "{$k}: {$v}")->implode("\n")) }}</textarea>@error('specs')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Description (plain text)</span><textarea class="field" name="description" rows="6" >{{ old('description', $product->description) }}</textarea>@error('description')<span class="err">{{ $message }}</span>@enderror</label>
<fieldset class="rounded-xl border border-line p-4"><legend class="label px-1">Images (JPG, PNG or WebP, up to 4 MB each)</legend>
@if ($product->exists && $product->images->isNotEmpty())<div class="mb-3 flex flex-wrap gap-3">@foreach ($product->images as $image)<label class="text-center text-xs"><img src="{{ $image->path }}" alt="" class="size-24 rounded-xl bg-sand object-contain p-1"><input type="checkbox" name="remove_images[]" value="{{ $image->id }}" class="rounded border-line"> Remove</label>@endforeach</div>@endif
<input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>@error('images')<span class="err">{{ $message }}</span>@enderror @error('images.*')<span class="err">{{ $message }}</span>@enderror</fieldset>
<details class="rounded-xl border border-line p-4"><summary class="cursor-pointer font-semibold text-ink">Search engine text (optional)</summary><div class="mt-3 grid gap-4"><label class="block"><span class="label">Title</span><input class="field" type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}" >@error('meta_title')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Description</span><input class="field" type="text" name="meta_description" value="{{ old('meta_description', $product->meta_description) }}" >@error('meta_description')<span class="err">{{ $message }}</span>@enderror</label>
</div></details>
<div class="flex flex-wrap gap-5"><label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" class="rounded border-line text-brand-600" @checked(old('_token') ? old('is_active') : $product->is_active)> Visible on the website</label>
<label class="flex items-center gap-2"><input type="checkbox" name="is_preorder" value="1" class="rounded border-line text-brand-600" @checked(old('_token') ? old('is_preorder') : $product->is_preorder)> Pre-order</label>
</div>
<div class="flex gap-2"><button class="btn btn-primary">Save</button><a class="btn btn-line" href="{{ route('admin.product.list') }}">Back</a></div>
</form>
@endsection
