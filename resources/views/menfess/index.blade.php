<x-public-layout title="Menfess — vê você">
    <h1>Menfess</h1>
    <details @if ($errors->any()) open @endif>
        <summary class="btn">Mau kirim menfess? Klik di sini!</summary>
        <div class="card box">
            @auth
                <form action="{{ route('menfess.store') }}" method="POST">
                    @csrf
                    @foreach ($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach
                    <label>Nama (opsional)<input name="sender_alias" value="{{ old('sender_alias') }}" placeholder="Anonim" maxlength="50"></label>
                    <label>Kepada<input name="recipient" value="{{ old('recipient') }}" required maxlength="50"></label>
                    <label>Isi pesan<textarea name="content" rows="3" required maxlength="500">{{ old('content') }}</textarea></label>
                    <p class="muted">Nama bisa disamarkan di publik, tapi admin tetap bisa melihat akunmu.</p>
                    <button class="btn">Kirim</button>
                </form>
            @else
                <p class="center"><a class="btn" href="{{ route('login') }}">Login dulu untuk mengirim</a></p>
            @endauth
        </div>
    </details>

    <div class="masonry">
        @foreach ($menfessList as $msg)
            <article class="card">
                <p class="muted">Untuk</p>
                <h3>{{ $msg->recipient ?: 'Semua' }}</h3>
                <p class="text">{{ $msg->content }}</p>
                <p class="muted">dari {{ $msg->sender_alias ?: 'Anonim' }} · {{ $msg->created_at->diffForHumans() }}</p>
                <div class="row">
                    @auth
                        <form action="{{ route('menfess.like', $msg) }}" method="POST">
                            @csrf
                            <button class="link {{ in_array($msg->id, $likedIds) ? 'liked' : '' }}">♥ {{ $msg->likes_count }}</button>
                        </form>
                        @if ($msg->user_id !== Auth::id())
                            @if (in_array($msg->id, $reportedIds))
                                <span class="muted">Sudah dilaporkan</span>
                            @else
                                <form action="{{ route('menfess.report', $msg) }}" method="POST" onsubmit="return confirm('Laporkan pesan ini?')">
                                    @csrf
                                    <button class="link muted">Laporkan</button>
                                </form>
                            @endif
                        @endif
                        @if (Auth::user()->isAdmin())
                            <form action="{{ route('admin.menfess.destroy', $msg) }}" method="POST" onsubmit="return confirm('Hapus menfess ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="link muted">Hapus</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}">♥ {{ $msg->likes_count }}</a>
                    @endauth
                </div>
            </article>
        @endforeach
    </div>
    @if ($menfessList->isEmpty())<p class="muted center">Belum ada menfess.</p>@endif
    <div class="pager">{{ $menfessList->links('pager') }}</div>
</x-public-layout>
