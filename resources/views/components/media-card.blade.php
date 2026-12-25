@props(['item'])
<div class="card media">
    @if ($item->type === 'photo')
        <img src="{{ asset('storage/' . $item->source) }}" alt="{{ $item->title }}" loading="lazy">
    @else
        <iframe src="{{ $item->youtubeEmbedUrl() }}" title="{{ $item->title }}" allowfullscreen loading="lazy"></iframe>
    @endif
    <div><h3>{{ $item->title }}</h3><p class="muted">{{ $item->caption }}</p></div>
</div>
