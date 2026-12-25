<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Tambah Foto / Video</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4">
        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium">Tipe Media</label>
                <select name="type" id="media-type" class="mt-1 w-full border-gray-300 rounded">
                    <option value="photo" @selected(old('type')==='photo' )>Foto (Upload Gambar)</option>
                    <option value="video" @selected(old('type')==='video' )>Video (Link YouTube)</option>
                </select>
                @error('type') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Judul</label>
                <input type="text" name="title" value="{{ old('title') }}" class="mt-1 w-full border-gray-300 rounded" required>
                @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category_id" class="block text-sm font-medium">Kategori</label>
                <select name="category_id" id="category_id" class="mt-1 w-full border-gray-300 rounded">
                    <option value="">-- Tanpa Kategori --</option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id')==$category->id)>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Caption / Cerita Singkat</label>
                <textarea name="caption" rows="3" class="mt-1 w-full border-gray-300 rounded">{{ old('caption') }}</textarea>
                @error('caption') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div id="photo-field">
                <label class="block text-sm font-medium">Upload Foto (JPG/PNG/WEBP, maks 4MB)</label>
                <input type="file" name="photo" accept="image/*" class="mt-1 w-full">
                @error('photo') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div id="video-field" class="hidden">
                <label class="block text-sm font-medium">Link YouTube (Unlisted / Publik)</label>
                <input type="url" name="video_url" value="{{ old('video_url') }}" placeholder="https://youtu.be/..." class="mt-1 w-full border-gray-300 rounded">
                @error('video_url') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))>
                Tampilkan di About Us
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
                <a href="{{ route('admin.media.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
            </div>
        </form>
    </div>

    <script>
        const typeSelect = document.getElementById('media-type');
        const photoField = document.getElementById('photo-field');
        const videoField = document.getElementById('video-field');

        function toggleFields() {
            const isPhoto = typeSelect.value === 'photo';
            photoField.classList.toggle('hidden', !isPhoto);
            videoField.classList.toggle('hidden', isPhoto);
        }

        typeSelect.addEventListener('change', toggleFields);
        toggleFields();
    </script>
</x-app-layout>