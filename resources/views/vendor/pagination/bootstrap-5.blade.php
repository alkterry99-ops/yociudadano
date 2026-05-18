@if ($paginator->hasPages())
<nav aria-label="Navegación de páginas">
    <ul class="pagination pagination-sm mb-0 flex-wrap">

        {{-- Anterior --}}
        @if ($paginator->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link px-3">&#8592; Anterior</span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link px-3" href="{{ $paginator->previousPageUrl() }}" rel="prev">&#8592; Anterior</a>
            </li>
        @endif

        {{-- Números --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="page-item active" aria-current="page">
                            <span class="page-link">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Siguiente --}}
        @if ($paginator->hasMorePages())
            <li class="page-item">
                <a class="page-link px-3" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente &#8594;</a>
            </li>
        @else
            <li class="page-item disabled">
                <span class="page-link px-3">Siguiente &#8594;</span>
            </li>
        @endif

    </ul>
</nav>
@endif
