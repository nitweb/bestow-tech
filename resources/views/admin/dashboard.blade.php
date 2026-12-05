<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>@yield('admin_title', 'Admin') | Bestow Tech BD Admin</title>
<link rel="icon" href="/assets/frontend/images/icons/favicon.svg" type="image/svg+xml">
@vite(['resources/css/admin.css', 'resources/js/admin.js'])
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@@11.14.5/dist/sweetalert2.all.min.js" defer></script>
</head>
<body>
<div class="min-h-screen lg:grid lg:grid-cols-[260px_minmax(0,1fr)]">
    @include('admin.layouts.sidebar')
    <div class="min-w-0">
        @include('admin.layouts.header')
        <main class="p-4 sm:p-8">
            @include('admin.layouts.alerts')
            @yield('admin_contents')
        </main>
    </div>
</div>
</body>
</html>
