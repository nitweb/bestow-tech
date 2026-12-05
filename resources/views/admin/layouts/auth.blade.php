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
<body class="grid min-h-screen place-items-center p-4">
<main class="card w-full max-w-md p-6 sm:p-10">
    <img src="/assets/frontend/images/logo/wordmark.svg" width="190" height="44" alt="Bestow Tech" class="mb-6">
    @include('admin.layouts.alerts')
    @yield('admin_contents')
</main>
</body>
</html>
