<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menfess Angkatan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-4xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('home') }}" class="font-bold text-lg text-indigo-600">← Kembali ke Galeri</a>
            <a href="{{ route('feedback.create') }}" class="text-sm font-medium hover:text-indigo-600">Kotak Saran</a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-2">Menfess Angkatan</h1>
        <p class="text-gray-600 text-sm mb-6">Kirim pesan untuk teman angkatan (bisa anonim). Pesan tampil untuk publik.</p>

        @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">{{ session('success') }}</div>
        @endif

        @if (session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">{{ session('error') }}</div>
        @endif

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
                    <form action="{{ route('menfess.destroy', $msg) }}" method="POST" onsubmit="return confirm('Hapus menfess ini?')">
                        @csrf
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
    </main>
</body>

</html>