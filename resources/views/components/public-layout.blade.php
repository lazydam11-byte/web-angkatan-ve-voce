@props(['title' => 'Angkatan 42'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap gap-4 items-center text-sm font-medium">
            <a href="{{ route('home') }}" class="font-bold text-lg text-indigo-600 mr-auto">Angkatan 42</a>
            <a href="{{ route('home') }}">About Us</a>
            <a href="{{ route('gallery.index') }}">Gallery</a>
            <a href="{{ route('menfess.index') }}">Menfess</a>
            <a href="{{ route('feedback.create') }}">Kotak Saran</a>
            @auth
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.media.index') }}" class="text-indigo-600">Panel Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </nav>
    <main class="max-w-6xl mx-auto px-4 py-8">
        @foreach (['success' => 'bg-green-100 text-green-800', 'error' => 'bg-red-100 text-red-800'] as $key => $style)
            @if (session($key))
                <div class="mb-4 p-3 rounded text-sm {{ $style }}">{{ session($key) }}</div>
            @endif
        @endforeach
        {{ $slot }}
    </main>
</body>
</html>
