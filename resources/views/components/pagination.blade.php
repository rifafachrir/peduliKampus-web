@php
    $baseClasses = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-md border px-3 text-sm font-semibold';
    $linkClasses = 'border-[#d7ddd5] bg-white text-[#00452f] transition-colors hover:border-[#1a4731] hover:bg-emerald-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1a4731]';
    $disabledClasses = 'cursor-not-allowed border-[#d7ddd5] bg-[#f2f4ef] text-stone-500';
@endphp

<nav aria-label="Navigasi halaman" class="mt-8 mb-4 flex flex-col items-center gap-3">
    <div class="flex flex-wrap items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <button type="button" disabled class="{{ $baseClasses }} {{ $disabledClasses }}">
                <span aria-hidden="true">&larr;</span> Previous
            </button>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $baseClasses }} {{ $linkClasses }}">
                <span aria-hidden="true">&larr;</span> Previous
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="inline-flex min-h-11 min-w-8 items-center justify-center text-sm text-stone-600" aria-hidden="true">{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span aria-current="page" aria-label="Halaman {{ $page }}" class="{{ $baseClasses }} min-w-11 border-[#00452f] bg-[#00452f] text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="{{ $baseClasses }} {{ $linkClasses }} min-w-11">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $baseClasses }} {{ $linkClasses }}">
                Next <span aria-hidden="true">&rarr;</span>
            </a>
        @else
            <button type="button" disabled class="{{ $baseClasses }} {{ $disabledClasses }}">
                Next <span aria-hidden="true">&rarr;</span>
            </button>
        @endif
    </div>

    <p class="text-center text-sm text-stone-600">
        @if ($paginator->count())
            Menampilkan {{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        @else
            0 data ditampilkan
        @endif
    </p>
</nav>
