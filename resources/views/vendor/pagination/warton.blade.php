<nav role="navigation" aria-label="Navigasi Halaman" class="flex items-center gap-1.5">
    {{-- Tombol Sebelumnya --}}
    @if ($paginator->onFirstPage())
        <span aria-disabled="true" aria-label="Sebelumnya"
              class="h-8 w-8 rounded-lg border border-[#EADBCC] bg-[#FAF5EE]/60 text-[#B89F96] flex items-center justify-center cursor-not-allowed">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya"
           class="h-8 w-8 rounded-lg border border-[#EADBCC] bg-white text-[#5B3732] hover:bg-[#F7EDE2] hover:border-[#D9C3B0] flex items-center justify-center transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
    @endif

    {{-- Angka Halaman --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <span class="px-1.5 text-xs font-semibold text-[#9C8279]">{{ $element }}</span>
        @endif

        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span aria-current="page"
                          class="h-8 min-w-[32px] px-2 rounded-lg bg-[#8D4B55] text-white text-xs font-bold flex items-center justify-center shadow-sm">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}"
                       class="h-8 min-w-[32px] px-2 rounded-lg border border-[#EADBCC] bg-white text-[#5B3732] hover:bg-[#F7EDE2] hover:border-[#D9C3B0] text-xs font-semibold flex items-center justify-center transition">
                        {{ $page }}
                    </a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Tombol Berikutnya --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya"
           class="h-8 w-8 rounded-lg border border-[#EADBCC] bg-white text-[#5B3732] hover:bg-[#F7EDE2] hover:border-[#D9C3B0] flex items-center justify-center transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    @else
        <span aria-disabled="true" aria-label="Berikutnya"
              class="h-8 w-8 rounded-lg border border-[#EADBCC] bg-[#FAF5EE]/60 text-[#B89F96] flex items-center justify-center cursor-not-allowed">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </span>
    @endif
</nav>