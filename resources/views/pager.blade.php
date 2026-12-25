@if ($paginator->hasPages())
    <ul>
        <li>@if ($paginator->onFirstPage())<span class="muted">← Sebelumnya</span>@else<a href="{{ $paginator->previousPageUrl() }}">← Sebelumnya</a>@endif</li>
        <li>@if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">Berikutnya →</a>@else<span class="muted">Berikutnya →</span>@endif</li>
    </ul>
@endif
