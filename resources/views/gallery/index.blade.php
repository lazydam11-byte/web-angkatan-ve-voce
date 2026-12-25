<x-public-layout title="Gallery — vê você">
    <h1>Gallery</h1>
    <form action="{{ route('gallery.index') }}" class="center">
        <input type="hidden" name="filter" value="1">
        <div class="chips">
            <label><input type="checkbox" id="check-all" @checked(count($selected) === $categories->count())>Semua</label>
            @foreach ($categories as $category)
                <label><input type="checkbox" name="kategori[]" value="{{ $category->slug }}" @checked(in_array($category->slug, $selected))>{{ $category->name }}</label>
            @endforeach
        </div>
        <button class="btn">Tampilkan</button>
    </form>
    <br>
    <div class="grid">
        @forelse ($mediaItems as $item)
            <x-media-card :item="$item" />
        @empty
            <p class="muted">Tidak ada media untuk pilihan ini.</p>
        @endforelse
    </div>
    <div class="pager">{{ $mediaItems->links('pager') }}</div>
</x-public-layout>
