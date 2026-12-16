@if ($paginator->hasPages())
    <nav class="ub-pagination" role="navigation" aria-label="Navigasi halaman">
        <div class="ub-page-mobile">
            @if ($paginator->onFirstPage())
                <span class="ub-page-btn is-disabled" aria-disabled="true">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
                    Sebelumnya
                </span>
            @else
                <a class="ub-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
                    Sebelumnya
                </a>
            @endif

            <span class="ub-page-status">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a class="ub-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">
                    Berikutnya
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                </a>
            @else
                <span class="ub-page-btn is-disabled" aria-disabled="true">
                    Berikutnya
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                </span>
            @endif
        </div>

        <div class="ub-page-desktop">
            @if ($paginator->onFirstPage())
                <span class="ub-page-btn is-disabled" aria-disabled="true">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
                    Sebelumnya
                </span>
            @else
                <a class="ub-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
                    Sebelumnya
                </a>
            @endif

            <div class="ub-page-numbers">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="ub-page-dots" aria-hidden="true">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="ub-page-num is-active" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="ub-page-num" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            @if ($paginator->hasMorePages())
                <a class="ub-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">
                    Berikutnya
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                </a>
            @else
                <span class="ub-page-btn is-disabled" aria-disabled="true">
                    Berikutnya
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
