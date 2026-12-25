<x-public-layout title="Kotak Saran — vê você">
    <h1>Kotak Saran</h1>
    <form action="{{ route('feedback.store') }}" method="POST" class="card box">
        @csrf
        <p class="muted">Pesan ini privat, hanya bisa dibaca admin.</p><br>
        <label>Masukan / saran / request foto<textarea name="content" rows="4" required maxlength="1000">{{ old('content') }}</textarea></label>
        @error('content')<p class="error">{{ $message }}</p>@enderror
        <button class="btn">Kirim ke Admin</button>
    </form>
</x-public-layout>
