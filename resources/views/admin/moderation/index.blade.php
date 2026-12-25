<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Moderasi Menfess</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">{{ session('success') }}</div>
        @endif

        <div class="space-y-4">
            @forelse ($messages as $msg)
            <div class="bg-white p-5 rounded-lg shadow border-l-4 {{ $msg->isHidden() ? 'border-red-500' : 'border-amber-400' }}">
                <div class="flex flex-wrap justify-between items-start gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            @if ($msg->isHidden())
                            <span class="px-2 py-0.5 text-xs font-semibold bg-red-100 text-red-700 rounded">Tersembunyi (Auto-Hide)</span>
                            @elseif ($msg->reviewed_at)
                            <span class="px-2 py-0.5 text-xs font-semibold bg-amber-100 text-amber-700 rounded">Dilaporkan Ulang</span>
                            @else
                            <span class="px-2 py-0.5 text-xs font-semibold bg-amber-100 text-amber-700 rounded">Dilaporkan</span>
                            @endif
                            <span class="text-xs text-gray-500">
                                {{ $msg->report_count }} {{ $msg->reviewed_at ? 'laporan baru' : 'laporan' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            Pengirim asli: <strong class="text-gray-800">{{ $msg->user->name }}</strong> ({{ $msg->user->email }})
                            - Alias: <strong>{{ $msg->sender_alias ?: 'Anonim' }}</strong>
                            @if ($msg->recipient)
                            → Untuk: <strong>{{ $msg->recipient }}</strong>
                            @endif
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        @if ($msg->isHidden())
                        <form action="{{ route('admin.moderation.restore', $msg) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1.5 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                                Tampilkan Lagi
                            </button>
                        </form>
                        @endif

                        <form action="{{ route('admin.moderation.destroy', $msg) }}" method="POST" onsubmit="return confirm('Hapus permanen menfess ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                Hapus Permanen
                            </button>
                        </form>
                    </div>
                </div>

                <p class="mt-3 p-3 bg-gray-50 rounded text-gray-800 whitespace-pre-line text-sm">{{ $msg->content }}</p>

                <div class="mt-3">
                    <p class="text-xs font-semibold text-gray-600 mb-1">Pelapor:</p>
                    <ul class="text-xs text-gray-500 list-disc list-inside space-y-0.5">
                        @foreach ($msg->reports as $report)
                        @php
                            $isOldReport = $msg->reviewed_at && $report->created_at->lte($msg->reviewed_at);
                        @endphp
                        <li class="{{ $isOldReport ? 'text-gray-400' : 'text-gray-600' }}">
                            {{ $report->user->name }}
                            @if ($report->reason)
                            — "{{ $report->reason }}"
                            @endif
                            <span class="text-gray-400">
                                ({{ $report->created_at->diffForHumans() }}{{ $isOldReport ? ' · sebelum review' : '' }})
                            </span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @empty
            <div class="bg-white p-6 rounded shadow text-center text-gray-500 text-sm">
                Tidak ada menfess yang perlu dimoderasi saat ini.
            </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $messages->links() }}</div>
    </div>
</x-app-layout>