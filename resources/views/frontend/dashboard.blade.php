<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $seo['title'] }} | Bestow Tech BD</title>
<meta name="description" content="{{ $seo['description'] }}">
<meta name="robots" content="{{ $seo['robots'] }}">
<link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">
<meta property="og:site_name" content="Bestow Tech BD">
<meta property="og:locale" content="en_US">
<meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
<meta property="og:title" content="{{ $seo['title'] }} | Bestow Tech BD">
<meta property="og:description" content="{{ $seo['description'] }}">
<meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
@if ($shareImage = ($seo['image'] ?? \App\Support\Site::get('logo')))
<meta property="og:image" content="{{ url($shareImage) }}">
@endif
<meta name="twitter:card" content="{{ isset($seo['image']) ? 'summary_large_image' : 'summary' }}">
@if ($verification = \App\Support\Site::get('google_verification'))
<meta name="google-site-verification" content="{{ $verification }}">
@endif
@if (! empty($seo['schema']))
<script type="application/ld+json">{!! \App\Support\Seo::json($seo['schema']) !!}</script>
@endif
<meta name="theme-color" content="#f7941e">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://cdn.jsdelivr.net">
<link rel="icon" href="/assets/frontend/images/icons/favicon.svg" type="image/svg+xml">
@vite(array_merge(['resources/css/frontend.css', 'resources/js/frontend/core.js'], array_map(fn ($script) => "resources/js/frontend/{$script}.js", $seo['scripts'])))
@stack('styles')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js" defer></script>
</head>
<body data-user="{{ json_encode(\App\Support\Storefront::customer()) }}" data-delivery="{{ json_encode(\App\Support\Storefront::delivery()) }}" data-page="{{ $seo['page'] }}" data-route="{{ json_encode((object) ($routeParams ?? [])) }}" data-preview="{{ app()->environment('local') ? '1' : '0' }}">
@include('frontend.layouts.icons')
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[90] focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-white">Skip to content</a>
@include('frontend.layouts.header')
<main id="main" class="min-h-[70vh]">
@yield('frontend_contents')
</main>
@foreach (['success', 'error'] as $type)
    @if (session($type))<div hidden data-flash="{{ session($type) }}" data-flash-type="{{ $type }}"></div>@endif
@endforeach
@include('frontend.layouts.footer')
@include('frontend.layouts.floating')
@stack('scripts')
</body>
</html>
