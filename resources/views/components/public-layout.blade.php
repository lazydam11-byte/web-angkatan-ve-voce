@props(['title' => 'Angkatan 41'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,500&family=Lato:wght@400;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <script src="{{ asset('js/site.js') }}" defer></script>
</head>
<body>
    <nav class="nav">
        <a href="{{ route('home') }}" class="brand">vê você<small>Angkatan 41</small></a>
        <button class="burger" type="button" aria-label="Menu">☰</button>
        <div class="links">
            <a href="{{ route('home') }}">About Us</a>
            <a href="{{ route('gallery.index') }}">Gallery</a>
            <a href="{{ route('menfess.index') }}">Menfess</a>
            <a href="{{ route('feedback.create') }}">Kotak Saran</a>
            @auth
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.media.index') }}" class="nav-btn">Panel Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button>Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-btn">Login</a>
                <a href="{{ route('register') }}" class="nav-btn gold">Register</a>
            @endauth
        </div>
    </nav>
    <main>
        @foreach (['success', 'error'] as $key)
            @if (session($key))
                <div class="alert">{{ session($key) }}</div>
            @endif
        @endforeach
        {{ $slot }}
    </main>
    <footer>SMA Negeri 1 Puruk Cahu · Angkatan 41 · <em>vê você</em></footer>
</body>
</html>
