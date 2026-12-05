@extends('frontend.dashboard')

@section('frontend_contents')
<div class="wrap"><nav class="pt-5 text-xs" aria-label="Breadcrumb"><a href="/">Home</a> / <span class="text-ink">Brand Directory</span></nav><div class="corner mt-4 pl-5 pt-3"><h1 class="text-3xl sm:text-4xl">Brand Directory</h1><p class="mt-2 max-w-2xl">Find products by manufacturer.</p></div></div><div class="wrap mt-6"><input class="field max-w-md" data-bq placeholder="Search brands" aria-label="Search brands"><div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6" data-brands>@foreach ($brands ?? [] as $brand)<a class="btile" href="{{ route('frontend.brand', $brand->slug) }}"><span class="btile-face"><strong>{{ $brand->name }}</strong></span></a>@endforeach</div></div>
@endsection
