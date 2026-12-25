<x-app-layout>
    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl mx-auto my-8 p-6 bg-white rounded shadow space-y-4">
        @csrf
        @method('PUT')
        <h2 class="font-semibold text-xl">Edit About Us</h2>
        @if (session('success'))<p class="text-green-700">{{ session('success') }}</p>@endif
        @foreach ($errors->all() as $error)<p class="text-red-600">{{ $error }}</p>@endforeach
        <label class="block">Banner (maks 4MB)<input type="file" name="banner" accept="image/*" class="w-full"></label>
        <label class="block">Deskripsi angkatan<textarea name="description" rows="5" class="w-full rounded">{{ old('description', $about->description) }}</textarea></label>
        <label class="block">Pencapaian (satu per baris: tahun - judul - keterangan)<textarea name="achievements" rows="6" class="w-full rounded">{{ old('achievements', $about->achievements) }}</textarea></label>
        <fieldset class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <legend class="font-semibold mb-2">Foto perwakilan kelas (maks 5MB per foto)</legend>
            @foreach ($classes as $class)
                <label class="block">{{ $class->name }} @if ($class->photo)<img src="{{ asset('storage/' . $class->photo) }}" alt="" class="h-20 rounded">@endif
                    <input type="file" name="class_photos[{{ $class->id }}]" accept="image/*" class="w-full"></label>
            @endforeach
        </fieldset>
        <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
    </form>
</x-app-layout>
