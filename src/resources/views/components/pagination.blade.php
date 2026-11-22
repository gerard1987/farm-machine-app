@props(['paginator'])

@php
    $pageWindow = \Illuminate\Pagination\UrlWindow::make($paginator->onEachSide(1));
    $pageGroups = array_filter([
        $pageWindow['first'],
        is_array($pageWindow['slider']) ? '…' : null,
        $pageWindow['slider'],
        is_array($pageWindow['last']) ? '…' : null,
        $pageWindow['last'],
    ]);
    $linkClasses = 'rounded-md border border-accent px-3 py-1 hover:border-foreground-dark hover:text-foreground-dark';
    $disabledClasses = 'rounded-md border border-accent px-3 py-1 text-text/40';
@endphp

@if ($paginator->hasPages())
    <nav {{ $attributes->class('flex flex-wrap items-center justify-between gap-4 text-sm') }} aria-label="Paginering">
        <p class="text-xs text-text/60">
            Item {{ $paginator->firstItem() }} tot {{ $paginator->lastItem() }} van {{ $paginator->total() }}
        </p>

        <ul class="flex flex-wrap items-center gap-1">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="{{ $disabledClasses }}">Vorige</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $linkClasses }}">Vorige</a>
                @endif
            </li>

            @foreach ($pageGroups as $pageGroup)
                @if (is_string($pageGroup))
                    <li><span class="px-2 text-text/60">{{ $pageGroup }}</span></li>
                @else
                    @foreach ($pageGroup as $page => $url)
                        <li>
                            @if ($page === $paginator->currentPage())
                                <span aria-current="page" class="rounded-md border border-foreground-dark bg-foreground-dark px-3 py-1 text-background-light">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $linkClasses }}" aria-label="Pagina {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $linkClasses }}">Volgende</a>
                @else
                    <span class="{{ $disabledClasses }}">Volgende</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
