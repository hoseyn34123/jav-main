@if ($paginator->lastPage() > 1)
<div class="custom-pagination">
    @if ($paginator->onFirstPage())
        <span class="disabled">&laquo; قبلی</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}">&laquo; قبلی</a>
    @endif

    @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
        @if ($page == $paginator->currentPage())
            <span class="current">{{ $page }}</span>
        @else
            <a href="{{ $url }}">{{ $page }}</a>
        @endif
    @endforeach

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}">بعدی &raquo;</a>
    @else
        <span class="disabled">بعدی &raquo;</span>
    @endif
</div>
@endif
