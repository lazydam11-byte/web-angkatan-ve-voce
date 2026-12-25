<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Kotak Masuk Saran (Privat)</h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4">
        @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">{{ session('success') }}</div>
        @endif

        <div class="space-y-4">
            @forelse ($feedbackList as $item)
            <div class="bg-white p-5 rounded shadow">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $item->user->name }} <span class="text-xs font-normal text-gray-500">({{ $item->user->email }})</span></p>
                        <p class="text-xs text-gray-400">{{ $item->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <form action="{{ route('admin.feedback.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus masukan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
                <p class="mt-3 text-gray-800 whitespace-pre-line">{{ $item->content }}</p>
                @if ($item->photo)
                    <a href="{{ route('admin.feedback.photo', $item) }}" target="_blank"><img src="{{ route('admin.feedback.photo', $item) }}" alt="Lampiran" class="mt-3 max-h-64 rounded"></a>
                @endif
            </div>
            @empty
            <p class="text-gray-500 text-sm">Belum ada masukan atau saran masuk.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $feedbackList->links() }}</div>
    </div>
</x-app-layout>