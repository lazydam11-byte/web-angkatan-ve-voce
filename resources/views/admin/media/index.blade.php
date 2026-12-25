<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Kelola Foto & Video Angkatan</h2>
            <a href="{{ route('admin.media.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm">
                + Tambah Media
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto px-4">
        @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($mediaItems as $item)
            <div class="bg-white rounded shadow overflow-hidden flex flex-col">
                @if ($item->type === 'photo')
                <img src="{{ asset('storage/' . $item->source) }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                @else
                <iframe class="w-full h-48" src="{{ $item->youtubeEmbedUrl() }}" allowfullscreen></iframe>
                @endif
                <div class="p-4 flex-1 flex flex-col">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs uppercase font-semibold text-indigo-600">{{ $item->type }}</span>
                        @if ($item->category)
                        <span class="inline-block px-2 py-0.5 text-xs bg-indigo-50 text-indigo-700 rounded">
                            {{ $item->category->name }}
                        </span>
                        @endif
                    </div>
                    <h3 class="font-bold text-lg mt-1">{{ $item->title }}</h3>
                    <p class="text-sm text-gray-600 mt-1 flex-1">{{ $item->caption }}</p>
                    <div class="mt-4 flex gap-3 text-sm">
                        <a href="{{ route('admin.media.edit', $item) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.media.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus media ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-gray-500 col-span-3">Belum ada foto atau video yang ditambahkan.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $mediaItems->links() }}</div>
    </div>
</x-app-layout>