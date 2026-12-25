@props(['item'])
<div class="bg-white rounded-lg shadow overflow-hidden">
    @if ($item->type === 'photo')
        <img src="{{ asset('storage/' . $item->source) }}" alt="{{ $item->title }}" loading="lazy" class="w-full h-56 object-cover">
    @else
        <iframe class="w-full h-56" src="{{ $item->youtubeEmbedUrl() }}" allowfullscreen loading="lazy"></iframe>
    @endif
    <div class="p-4">
        <h2 class="font-bold">{{ $item->title }}</h2>
        <p class="text-sm text-gray-600">{{ $item->caption }}</p>
    </div>
</div>
