<x-public-layout title="Gallery — Angkatan 42">
    <h1 class="text-2xl font-bold text-center mb-4">Gallery</h1>
    <div class="flex flex-wrap justify-center gap-2 mb-8">
        @foreach ($categories as $category)
            <a href="{{ route('gallery.index', ['kategori' => $category->slug]) }}"
                class="px-3 py-1.5 rounded-full text-sm border {{ $activeCategory === $category->slug ? 'bg-indigo-600 text-white' : 'bg-white' }}">{{ $category->name }}</a>
        @endforeach
    </div>
    @if (! $activeCategory)
        <p class="text-center text-gray-500">Pilih kelas atau kategori dulu.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse ($mediaItems as $item)
                <x-media-card :item="$item" />
            @empty
                <p class="text-gray-500">Belum ada media di kategori ini.</p>
            @endforelse
        </div>
        <div class="mt-8">{{ $mediaItems->links() }}</div>
    @endif
</x-public-layout>
