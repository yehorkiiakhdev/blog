<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Laravel Blog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-zinc-900">
    <header class="border-b border-zinc-200">
        @include('partials.nav')
    </header>

    <main class="mx-auto max-w-3xl px-6 py-10">
        @yield('content')
    </main>
</body>
</html>