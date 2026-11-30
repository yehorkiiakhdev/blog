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
        <nav aria-label="Main navigation" class="mx-auto flex max-w-3xl gap-6 px-6 py-4">
            <a href="{{ route('home') }}" class="hover:underline">Home</a>
            <a href="{{ route('buttons') }}" class="hover:underline">Buttons</a>
        </nav>
    </header>

    <main class="mx-auto max-w-3xl px-6 py-10">
        @yield('content')
    </main>
</body>
</html>