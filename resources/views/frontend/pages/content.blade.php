@extends('frontend.dashboard')

@section('frontend_contents')
<div class="wrap"><nav class="crumb" aria-label="Breadcrumb"><a href="/">Home</a><span>/</span><a aria-current="page">{{ $content->title }}</a></nav>
<header class="pt-6 sm:pt-8"><h1 class="mt-2 text-3xl sm:text-4xl">{{ $content->title }}</h1>@if ($content->intro)<p class="mt-2 max-w-2xl">{{ $content->intro }}</p>@endif</header>
<div class="policy">
@include('frontend.layouts.policy_nav')
<article class="policy-body">
@foreach ($content->sections() as $section)
<section id="{{ $section['id'] }}" class="policy-card" aria-labelledby="{{ $section['id'] }}-h"><h2 id="{{ $section['id'] }}-h">{{ $section['heading'] }}</h2><div class="policy-copy">{!! $section['html'] !!}</div></section>
@endforeach
<footer class="flex flex-wrap items-center gap-2 px-1 pt-3 text-sm"><span class="mr-auto">Questions? <a class="link" href="/contact-us">Contact us</a></span></footer>
</article></div></div>
@endsection
