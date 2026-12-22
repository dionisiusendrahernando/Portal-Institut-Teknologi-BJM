<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#001535">
    <meta name="description" content="Portal resmi Institut Teknologi Banjarmasin — informasi akademik, berita, riset, dan publikasi.">
    <title>@yield('title', 'Portal Institut Teknologi Banjarmasin')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-background text-ink">
    @include('components.navbar')
    <main class="flex-1">
        @yield('content')
    </main>
    @include('components.footer')
</body>
</html>
