<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Kotak Masukan & Saran</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4">
        @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 rounded shadow">
            <p class="text-sm text-gray-600 mb-4">
                Pesan di halaman ini bersifat <strong>privat</strong> dan hanya bisa dibaca oleh Admin.
            </p>
            <form action="{{ route('feedback.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Masukan / Saran / Request Foto</label>
                    <textarea name="content" rows="4" required maxlength="1000" class="mt-1 w-full border-gray-300 rounded">{{ old('content') }}</textarea>
                    @error('content') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm">Kirim ke Admin</button>
            </form>
        </div>
    </div>
</x-app-layout>