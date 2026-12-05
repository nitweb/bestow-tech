@extends('frontend.dashboard')

@section('frontend_contents')
<div class="wrap"><nav class="pt-5 text-xs" aria-label="Breadcrumb"><a href="/">Home</a> / <span class="text-ink">{{ $content->title }}</span></nav><div class="corner mt-4 pl-5 pt-3"><h1 class="text-3xl sm:text-4xl">{{ $content->title }}</h1>@if ($content->intro)<p class="mt-2 max-w-2xl">{{ $content->intro }}</p>@endif</div></div><div class="wrap mt-6 max-w-3xl"><input class="field" data-fq placeholder="Search questions" aria-label="Search questions"><div class="mt-4 grid gap-3" data-faq>
@foreach ($content->sections() as $section)
<details class="card p-5"><summary class="font-medium text-ink">{{ $section['heading'] }}</summary><div class="mt-2 text-sm">{!! $section['html'] !!}</div></details>
@endforeach
</div></div>
@endsection
