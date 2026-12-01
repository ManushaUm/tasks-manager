@if ($paginator->hasPages())
    <nav aria-label="Task pagination" class="flex items-center gap-1">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true"
                  class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant bg-light-surface-container text-label-md font-label text-light-on-surface-variant cursor-not-allowed">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_left</span>
                <span class="font-label text-label-md">Previous</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               rel="prev"
               class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant bg-light-surface text-label-md font-label text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_left</span>
                <span class="font-label text-label-md">Previous</span>
            </a>
        @endif

        <div class="inline-flex items-center gap-1">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="min-w-[32px] h-8 px-2 inline-flex items-center justify-center text-label-md font-label text-light-outline">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span aria-current="page"
                                  class="min-w-[32px] h-8 px-2 inline-flex items-center justify-center rounded text-label-md font-label tabular-nums bg-light-primary text-light-on-primary">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="min-w-[32px] h-8 px-2 inline-flex items-center justify-center rounded text-label-md font-label tabular-nums bg-light-surface text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container transition-colors duration-state-change">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               rel="next"
               class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant bg-light-surface text-label-md font-label text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change">
                <span class="font-label text-label-md">Next</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
            </a>
        @else
            <span aria-disabled="true"
                  class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant bg-light-surface-container text-label-md font-label text-light-on-surface-variant cursor-not-allowed">
                <span class="font-label text-label-md">Next</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
            </span>
        @endif
    </nav>
@endif
