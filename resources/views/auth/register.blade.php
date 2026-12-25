<x-public-layout title="Register — vê você">
    <h1>Bergabung</h1>
    <form action="{{ route('register') }}" method="POST" class="card box">
        @csrf
        @foreach ($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach
        <label>Nama<input name="name" value="{{ old('name') }}" required autofocus></label>
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Password<input type="password" name="password" required></label>
        <label>Ulangi password<input type="password" name="password_confirmation" required></label>
        <div class="row"><button class="btn">Daftar</button><a class="muted" href="{{ route('login') }}">Sudah punya akun? Login</a></div>
    </form>
</x-public-layout>
