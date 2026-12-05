@extends('frontend.dashboard')

@section('frontend_contents')
<div class="wrap"><nav class="pt-5 text-xs" aria-label="Breadcrumb"><a href="/">Home</a> / <span class="text-ink">All Categories</span></nav><div class="corner mt-4 pl-5 pt-3"><h1 class="text-3xl sm:text-4xl">All Categories</h1><p class="mt-2 max-w-2xl">Browse every department.</p></div></div><div class="wrap mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" data-all></div>
@endsection
