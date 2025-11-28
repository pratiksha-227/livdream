<nav aria-label="Page navigation example">
    <ul class="pagination justify-content-end mt-3">
        {{-- Previous Button --}}
        @if ($companies->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link">Previous</span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link" href="{{ $companies->previousPageUrl() }}">Previous</a>
            </li>
        @endif
        {{-- Page Numbers --}}
        @foreach ($companies->getUrlRange(1, $companies->lastPage()) as $page => $url)
            <li class="page-item {{ $page == $companies->currentPage() ? 'active' : '' }}">
                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
            </li>
        @endforeach
        {{-- Next Button --}}
        @if ($companies->hasMorePages())
            <li class="page-item">
                <a class="page-link" href="{{ $companies->nextPageUrl() }}">Next</a>
            </li>
        @else
            <li class="page-item disabled">
                <span class="page-link">Next</span>
            </li>
        @endif
    </ul>
</nav> 