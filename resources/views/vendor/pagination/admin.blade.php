@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-gray-500">
            @if ($paginator->firstItem())
                Menampilkan
                <span class="font-medium text-gray-700">{{ $paginator->firstItem() }}</span>
                –
                <span class="font-medium text-gray-700">{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-medium text-gray-700">{{ $paginator->total() }}</span>
            @else
                {{ $paginator->count() }} hasil
            @endif
        </p>

        <div class="inline-flex flex-wrap items-center gap-1">
            {{-- Previous: hanya tampil jika bukan halaman pertama --}}
            @unless ($paginator->onFirstPage())
                <a href="{{ $paginator->previousPageUrl() }}"
                   rel="prev"
                   class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm font-medium text-gray-600 transition hover:border-brand-300 hover:text-brand-600"
                   aria-label="Halaman sebelumnya">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                    Sebelumnya
                </a>
            @endunless

            {{-- Nomor halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex min-w-9 items-center justify-center px-2 py-1.5 text-sm text-gray-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="inline-flex min-w-9 items-center justify-center rounded-lg bg-brand-500 px-3 py-1.5 text-sm font-semibold text-white">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="inline-flex min-w-9 items-center justify-center rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm font-medium text-gray-600 transition hover:border-brand-300 hover:text-brand-600"
                               aria-label="Ke halaman {{ $page }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next: hanya tampil jika masih ada halaman berikutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   rel="next"
                   class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm font-medium text-gray-600 transition hover:border-brand-300 hover:text-brand-600"
                   aria-label="Halaman berikutnya">
                    Berikutnya
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </a>
            @endif
        </div>
    </nav>
@endif
