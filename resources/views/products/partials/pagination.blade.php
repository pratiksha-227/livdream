<ul class="pagination justify-content-end mt-3">
    {{-- Previous Button --}}
    @if ($products->onFirstPage())
    <li class="page-item disabled">
        <span class="page-link">Previous</span>
    </li>
    @else
    <li class="page-item">
        <a class="page-link" href="{{ $products->previousPageUrl() }}">Previous</a>
    </li>
    @endif

    {{-- Page Numbers --}}
    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
    <li class="page-item {{ $page == $products->currentPage() ? 'active' : '' }}">
        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
    </li>
    @endforeach

    {{-- Next Button --}}
    @if ($products->hasMorePages())
    <li class="page-item">
        <a class="page-link" href="{{ $products->nextPageUrl() }}">Next</a>
    </li>
    @else
    <li class="page-item disabled">
        <span class="page-link">Next</span>
    </li>
    @endif
</ul> 