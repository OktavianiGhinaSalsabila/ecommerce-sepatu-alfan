@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-end">
        <div class="flex gap-x-2 justify-end items-center">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="w-10 h-10 flex justify-center items-center bg-primary/20 text-primary text-base font-semibold rounded-full cursor-default">
                    <i class="ti ti-chevron-left"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="w-10 h-10 flex justify-center items-center bg-primary/20 text-primary text-base font-semibold rounded-full hover:bg-primary hover:text-white">
                    <i class="ti ti-chevron-left"></i>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="w-10 h-10 flex justify-center items-center bg-primary text-white text-base font-semibold rounded-full">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="w-10 h-10 flex justify-center items-center bg-primary/20 text-primary text-base font-semibold rounded-full hover:bg-primary hover:text-white">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif

                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="w-10 h-10 flex justify-center items-center bg-primary/20 text-primary text-base font-semibold rounded-full">{{ $element }}</span>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="w-10 h-10 flex justify-center items-center bg-primary/20 text-primary text-base font-semibold rounded-full hover:bg-primary hover:text-white">
                    <i class="ti ti-chevron-right"></i>
                </a>
            @else
                <span class="w-10 h-10 flex justify-center items-center bg-primary/20 text-primary text-base font-semibold rounded-full cursor-default">
                    <i class="ti ti-chevron-right"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
