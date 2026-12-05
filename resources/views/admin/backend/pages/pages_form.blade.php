@extends('admin.dashboard')

@section('admin_title', $page->exists ? 'Edit page' : 'Add page')

@section('admin_contents')
<div class="mb-5"><h1 class="text-2xl">{{ $page->exists ? 'Edit page' : 'Add page' }}</h1></div>
<form method="POST" action="{{ $page->exists ? route('admin.page.update', $page) : route('admin.page.store') }}" class="card grid max-w-3xl gap-4 p-5 sm:p-8">
@csrf @if ($page->exists) @method('PATCH') @endif
<label class="block"><span class="label">Title</span><input class="field" name="title" value="{{ old('title', $page->title) }}" required maxlength="150">@error('title')<span class="err">{{ $message }}</span>@enderror</label>
@unless ($page->is_system)
<label class="block"><span class="label">Address after /page/ (blank = made from the title)</span><input class="field" name="slug" value="{{ old('slug', $page->slug) }}" maxlength="120">@error('slug')<span class="err">{{ $message }}</span>@enderror</label>
@endunless
<label class="block"><span class="label">Short introduction</span><input class="field" name="intro" value="{{ old('intro', $page->intro) }}" maxlength="255">@error('intro')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Text</span><textarea class="field font-mono text-sm" name="body" rows="18">{{ old('body', $page->body) }}</textarea>@error('body')<span class="err">{{ $message }}</span>@enderror
<span class="mt-1 block text-xs text-mute">Start each section with <code>## Heading</code>{{ $page->slug === 'faq' ? ' (the heading is the question)' : '' }}. Use <code>- item</code> for lists, <code>**bold**</code>, and <code>[text](/contact-us)</code> for links.@if ($page->is_system) Leave empty to show the original design text.@endif</span></label>
<label class="block"><span class="label">Search engine title</span><input class="field" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" maxlength="190">@error('meta_title')<span class="err">{{ $message }}</span>@enderror</label>
<label class="block"><span class="label">Search engine description</span><textarea class="field" name="meta_description" rows="2" maxlength="320">{{ old('meta_description', $page->meta_description) }}</textarea>@error('meta_description')<span class="err">{{ $message }}</span>@enderror</label>
@unless ($page->is_system)
<label class="flex items-center gap-2"><input type="checkbox" name="is_published" value="1" class="rounded border-line text-brand-600" @checked(old('_token') ? old('is_published') : $page->is_published)> Published</label>
<label class="flex items-center gap-2"><input type="checkbox" name="show_in_footer" value="1" class="rounded border-line text-brand-600" @checked(old('_token') ? old('show_in_footer') : $page->show_in_footer)> Link in the website footer</label>
@endunless
<div class="flex gap-2"><button class="btn btn-primary">Save</button><a class="btn btn-line" href="{{ route('admin.page.list') }}">Back</a></div>
</form>
@endsection
