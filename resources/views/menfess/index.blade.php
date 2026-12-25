<x-public-layout title="Menfess — Angkatan 42">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Menfess Angkatan</h1>
        @auth
        <form action="{{ route('menfess.store') }}" method="POST" class="bg-white p-5 rounded-lg shadow mb-8 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Dari (kosongkan = Anonim)</label>
                    <input type="text" name="sender_alias" value="{{ old('sender_alias') }}" placeholder="Anonim" class="mt-1 w-full border-gray-300 rounded">
                    @error('sender_alias') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Untuk (opsional)</label>
                    <input type="text" name="recipient" value="{{ old('recipient') }}" placeholder="Misal: Kelas XII IPA 1" class="mt-1 w-full border-gray-300 rounded">
                    @error('recipient') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium">Isi Pesan</label>
                <textarea name="content" rows="3" required maxlength="500" class="mt-1 w-full border-gray-300 rounded">{{ old('content') }}</textarea>
                @error('content') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <p class="text-xs text-gray-500">Nama bisa disamarkan di publik, tapi admin tetap bisa melihat akun pengirim.</p>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">Kirim Menfess</button>
        </form>
        @else
        <div class="bg-indigo-50 border border-indigo-200 p-4 rounded-lg mb-8 text-sm">
            Ingin ikut mengirim menfess? <a href="{{ route('login') }}" class="font-semibold text-indigo-700 underline">Login atau Daftar</a> terlebih dahulu.
        </div>
        @endauth

        <div class="space-y-4">
            @forelse ($menfessList as $msg)
            <div class="bg-white p-5 rounded-lg shadow">
                <div class="flex justify-between items-start gap-4">
                    <div class="text-sm text-gray-500">
                        <span class="font-semibold text-gray-800">{{ $msg->sender_alias ?: 'Anonim' }}</span>
                        @if ($msg->recipient)
                        <span>→ untuk <strong class="text-indigo-600">{{ $msg->recipient }}</strong></span>
                        @endif
                    </div>
                    <span class="text-xs text-gray-400">{{ $msg->created_at->diffForHumans() }}</span>
                </div>
                <p class="mt-3 text-gray-800 whitespace-pre-line">{{ $msg->content }}</p>

                <div class="mt-3 flex items-center gap-4 text-xs">
                    @auth
                    <form action="{{ route('menfess.like', $msg) }}" method="POST">
                        @csrf
                        <button class="{{ in_array($msg->id, $likedIds) ? 'text-pink-600 font-bold' : 'text-gray-500' }}">♥ {{ $msg->likes_count }}</button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="text-gray-500">♥ {{ $msg->likes_count }}</a>
                    @endauth
                    @auth
                    @if ($msg->user_id !== Auth::id())
                    @if (in_array($msg->id, $reportedIds))
                    <span class="text-gray-400">Sudah kamu laporkan</span>
                    @else
                    <form action="{{ route('menfess.report', $msg) }}" method="POST" onsubmit="return confirm('Laporkan pesan ini karena melanggar aturan?')">
                        @csrf
                        <button type="submit" class="text-amber-600 hover:underline">Laporkan</button>
                    </form>
                    @endif
                    @endif

                    @if (Auth::user()->isAdmin())
<form action="{{ route('admin.menfess.destroy', $msg) }}" method="POST" onsubmit="return confirm('Hapus menfess ini?')">                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus (Admin)</button>
                    </form>
                    @endif
                    @endauth
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-sm">Belum ada menfess. Jadilah yang pertama mengirim!</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $menfessList->links() }}</div>
    </div>
</x-public-layout>
