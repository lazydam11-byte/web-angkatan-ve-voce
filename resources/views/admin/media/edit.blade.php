<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit {{ ucfirst($media->type) }}: {{ $media->title }}</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4">
        <form action="{{ route('admin.media.update', $media) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium">Judul</label>
                <input type="text" name="title" value="{{ old('title', $media->title) }}" class="mt-1 w-full border-gray-300 rounded" required>
                @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category_id" class="block text-sm font-medium">Kategori</label>
                <select name="category_id" id="category_id" class="mt-1 w-full border-gray-300 rounded">
                    <option value="">-- Tanpa Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $media->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Caption</label>
                <textarea name="caption" rows="3" class="mt-1 w-full border-gray-300 rounded">{{ old('caption', $media->caption) }}</textarea>
            </div>

            @if ($media->type === 'photo')
            <div>
                <label class="block text-sm font-medium">Ganti Foto (kosongkan jika tidak diubah)</label>
                <input type="file" name="photo" accept="image/*" class="mt-1 w-full">
                @error('photo') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            @else
            <div>
                <label class="block text-sm font-medium">Link YouTube</label>
                <input type="url" name="video_url" value="{{ old('video_url', $media->source) }}" class="mt-1 w-full border-gray-300 rounded" required>
                @error('video_url') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            @endif

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $media->is_featured))>
                Tampilkan di About Us
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan Perubahan</button>
                <a href="{{ route('admin.media.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>