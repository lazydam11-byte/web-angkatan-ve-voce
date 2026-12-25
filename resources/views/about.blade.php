<x-public-layout title="About Us — vê você">
    <h1>vê você</h1>
    @if ($about?->banner)
        <img class="banner" src="{{ asset('storage/' . $about->banner) }}" alt="Foto Angkatan 41">
    @endif
    <p class="lead">{{ $about?->description ?: 'Angkatan 41, SMA Negeri 1 Puruk Cahu.' }}</p>

    <h2>Kelas Kami</h2>
    <div class="grid">
        <a class="card center" href="https://instagram.com/mipa1gen41" target="_blank" rel="noopener"><h3>MIPA 1</h3><span class="muted">@mipa1gen41</span></a>
        <a class="card center" href="https://instagram.com/mipa2gen41" target="_blank" rel="noopener"><h3>MIPA 2</h3><span class="muted">@mipa2gen41</span></a>
        <a class="card center" href="https://instagram.com/mipa3gen41" target="_blank" rel="noopener"><h3>MIPA 3</h3><span class="muted">@mipa3gen41</span></a>
        <a class="card center" href="https://instagram.com/mipa4gen41" target="_blank" rel="noopener"><h3>MIPA 4</h3><span class="muted">@mipa4gen41</span></a>
        <a class="card center" href="https://instagram.com/ips1gen41" target="_blank" rel="noopener"><h3>IPS 1</h3><span class="muted">@ips1gen41</span></a>
        <a class="card center" href="https://instagram.com/ips2gen41" target="_blank" rel="noopener"><h3>IPS 2</h3><span class="muted">@ips2gen41</span></a>
        <a class="card center" href="https://instagram.com/ips3gen41" target="_blank" rel="noopener"><h3>IPS 3</h3><span class="muted">@ips3gen41</span></a>
        <a class="card center" href="https://instagram.com/bahasagen41" target="_blank" rel="noopener"><h3>BAHASA</h3><span class="muted">@bahasagen41</span></a>
    </div>

    <h2>Pencapaian</h2>
    <div class="box">
        @forelse (array_filter(array_map('trim', explode("\n", $about?->achievements ?? ''))) as $line)
            <p class="card">{{ $line }}</p>
        @empty
            <p class="muted center">Belum ada pencapaian.</p>
        @endforelse
    </div>
</x-public-layout>
