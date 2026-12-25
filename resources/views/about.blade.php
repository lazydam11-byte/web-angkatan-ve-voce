<x-public-layout title="About Us — vê você">
    <h1>vê você</h1>
    @if ($about?->banner)
        <img class="banner" src="{{ asset('storage/' . $about->banner) }}" alt="Foto Angkatan 41">
    @endif
    <p class="lead">{{ $about?->description ?: 'Angkatan 41, SMA Negeri 1 Puruk Cahu.' }}</p>

<h2>Kelas Kami</h2>
    <div class="grid">
        <a class="card center" href="https://instagram.com/clomipone_stories" target="_blank" rel="noopener">@if ($photos->has('MIPA 1'))<img class="photo-kelas" src="{{ asset('storage/' . $photos['MIPA 1']) }}" alt="Foto MIPA 1" loading="lazy">@endif<h3>MIPA 1</h3><span class="muted">@clomipone_stories</span></a>
        <a class="card center" href="https://instagram.com/elpost.team" target="_blank" rel="noopener">@if ($photos->has('MIPA 2'))<img class="photo-kelas" src="{{ asset('storage/' . $photos['MIPA 2']) }}" alt="Foto MIPA 2" loading="lazy">@endif<h3>MIPA 2</h3><span class="muted">@elpost.team</span></a>
        <a class="card center" href="https://instagram.com/sigmathreee" target="_blank" rel="noopener">@if ($photos->has('MIPA 3'))<img class="photo-kelas" src="{{ asset('storage/' . $photos['MIPA 3']) }}" alt="Foto MIPA 3" loading="lazy">@endif<h3>MIPA 3</h3><span class="muted">@sigmathreee</span></a>
        <a class="card center" href="https://instagram.com/xiimi.pafour" target="_blank" rel="noopener">@if ($photos->has('MIPA 4'))<img class="photo-kelas" src="{{ asset('storage/' . $photos['MIPA 4']) }}" alt="Foto MIPA 4" loading="lazy">@endif<h3>MIPA 4</h3><span class="muted">@xiimi.pafour</span></a>
        <a class="card center" href="https://instagram.com/1st.unesco" target="_blank" rel="noopener">@if ($photos->has('IPS 1'))<img class="photo-kelas" src="{{ asset('storage/' . $photos['IPS 1']) }}" alt="Foto IPS 1" loading="lazy">@endif<h3>IPS 1</h3><span class="muted">@1st.unesco</span></a>
        <a class="card center" href="https://instagram.com/12ips2_smansaa" target="_blank" rel="noopener">@if ($photos->has('IPS 2'))<img class="photo-kelas" src="{{ asset('storage/' . $photos['IPS 2']) }}" alt="Foto IPS 2" loading="lazy">@endif<h3>IPS 2</h3><span class="muted">@12ips2_smansaa</span></a>
        <a class="card center" href="https://instagram.com/xii.iisthreee" target="_blank" rel="noopener">@if ($photos->has('IPS 3'))<img class="photo-kelas" src="{{ asset('storage/' . $photos['IPS 3']) }}" alt="Foto IPS 3" loading="lazy">@endif<h3>IPS 3</h3><span class="muted">@xii.iisthreee</span></a>
        <a class="card center" href="https://instagram.com/bhsxiiofs__" target="_blank" rel="noopener">@if ($photos->has('BAHASA'))<img class="photo-kelas" src="{{ asset('storage/' . $photos['BAHASA']) }}" alt="Foto BAHASA" loading="lazy">@endif<h3>BAHASA</h3><span class="muted">@bhsxiiofs__</span></a>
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
