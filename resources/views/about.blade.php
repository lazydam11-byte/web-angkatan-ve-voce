<x-public-layout title="About Us — Angkatan 42">
    <h1 class="text-3xl font-bold text-center mb-8">Angkatan 42</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @forelse ($mediaItems as $item)
            <x-media-card :item="$item" />
        @empty
            <p class="text-gray-500">Belum ada foto pilihan.</p>
        @endforelse
    </div>
</x-public-layout>
