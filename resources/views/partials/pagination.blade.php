@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
        <p class="text-xs text-slate-500">
            Menampilkan
            <span class="font-semibold text-[#14283f]">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-[#14283f]">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-[#14283f]">{{ $paginator->total() }}</span>
            jadwal
        </p>

        <div class="inline-flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="px-2.5 py-1.5 text-xs font-medium text-slate-400 bg-white border border-[#e6e1d6] rounded-lg cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-2.5 py-1.5 text-xs font-medium text-[#14283f] bg-white border border-[#e6e1d6] rounded-lg hover:bg-[#faf8f4] transition">
                    Sebelumnya
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-1.5 text-xs text-slate-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="px-3 py-1.5 text-xs font-semibold text-white bg-[#14283f] border border-[#14283f] rounded-lg">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-1.5 text-xs font-medium text-[#14283f] bg-white border border-[#e6e1d6] rounded-lg hover:bg-[#faf8f4] transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-2.5 py-1.5 text-xs font-medium text-[#14283f] bg-white border border-[#e6e1d6] rounded-lg hover:bg-[#faf8f4] transition">
                    Berikutnya
                </a>
            @else
                <span class="px-2.5 py-1.5 text-xs font-medium text-slate-400 bg-white border border-[#e6e1d6] rounded-lg cursor-not-allowed">
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
