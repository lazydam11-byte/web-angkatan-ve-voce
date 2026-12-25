<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Angkatan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('home') }}" class="font-bold text-lg text-indigo-600">Web Angkatan</a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('menfess.index') }}" class="font-medium hover:text-indigo-600">Menfess</a>
                <a href="{{ route('feedback.create') }}" class="font-medium hover:text-indigo-600">Kotak Saran</a>
                @auth
                @if (Auth::user()->isAdmin())
                <a href="{{ route('admin.media.index') }}" class="px-3 py-1.5 bg-indigo-600 text-white rounded">Panel Admin</a>
                @else
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Akun</a>
                @endif
                @else
                <a href="{{ route('login') }}" class="px-3 py-1.5 bg-indigo-600 text-white rounded">Login / Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-10">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold">Dokumentasi & Kenangan Angkatan</h1>
            <p class="text-gray-600 mt-2">Kumpulan foto dan video kebersamaan kita.</p>
            <div class="mt-5 flex justify-center gap-3">
                <a href="{{ route('menfess.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">
                    Buka Menfess
                </a>
                <a href="{{ route('feedback.create') }}" class="px-4 py-2 bg-white border border-gray-300 rounded text-sm hover:bg-gray-100">
                    Kirim Saran
                </a>
            </div>
        </div>

        {{-- Filter Kategori --}}
        <div class="flex flex-wrap justify-center gap-2 mb-8">
            <a href="{{ route('home') }}"
                class="px-3 py-1.5 rounded-full text-sm {{ !$activeCategory ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border hover:bg-gray-100' }}">
                Semua
            </a>
            @foreach ($categories as $category)
            <a href="{{ route('home', ['kategori' => $category->slug]) }}"
                class="px-3 py-1.5 rounded-full text-sm {{ $activeCategory === $category->slug ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border hover:bg-gray-100' }}">
                {{ $category->name }}
            </a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse ($mediaItems as $item)
            <div class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
                @if ($item->type === 'photo')
                <img src="{{ asset('storage/' . $item->source) }}" alt="{{ $item->title }}" loading="lazy" class="w-full h-56 object-cover">
                @else
                <iframe class="w-full h-56" src="{{ $item->youtubeEmbedUrl() }}" allowfullscreen loading="lazy"></iframe>
                @endif
                <div class="p-4 flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs uppercase font-semibold text-indigo-600">{{ $item->type }}</span>
                        @if ($item->category)
                        <span class="inline-block px-2 py-0.5 text-xs bg-indigo-50 text-indigo-700 rounded">
                            {{ $item->category->name }}
                        </span>
                        @endif
                    </div>
                    <h2 class="font-bold text-lg mt-1">{{ $item->title }}</h2>
                    @if ($item->caption)
                    <p class="text-sm text-gray-600 mt-1">{{ $item->caption }}</p>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-center text-gray-500 col-span-3">Belum ada foto atau video yang diunggah.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $mediaItems->links() }}</div>
    </main>
</body>

</html>