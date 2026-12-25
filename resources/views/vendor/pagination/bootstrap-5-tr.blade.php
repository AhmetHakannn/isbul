@if ($paginator->hasPages())
    <nav class="d-flex justify-items-center justify-content-between align-items-center w-100 flex-wrap gap-3">
        <div class="text-muted small">
            Toplam <strong>{{ $paginator->total() }}</strong> ilandan
            <strong>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong> arası gösteriliyor
        </div>

        <ul class="pagination mb-0">
            {{-- Önceki Sayfa --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link">&lsaquo; Önceki</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Önceki</a>
                </li>
            @endif

            {{-- Sayfa Numaraları --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Sonraki Sayfa --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Sonraki &rsaquo;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link">Sonraki &rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif