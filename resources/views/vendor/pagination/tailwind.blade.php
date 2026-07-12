@if ($paginator->hasPages())
    <nav class="flex items-center justify-center mt-6">

        <div class="flex items-center space-x-1 rtl:space-x-reverse">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="px-3 py-2 rounded-md bg-zinc-800 text-zinc-500 border border-zinc-700 cursor-not-allowed">
                    &laquo;
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="px-3 py-2 rounded-md bg-black border border-zinc-700 text-white hover:bg-zinc-800 transition">
                    &laquo;
                </a>
            @endif

            {{-- Pages --}}
            @foreach ($elements as $element)

                @if (is_string($element))
                    <span class="px-3 py-2 text-zinc-400">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())

                            <span class="px-4 py-2 rounded-md bg-indigo-600 text-white border border-indigo-600">
                                {{ $page }}
                            </span>

                        @else

                            <a href="{{ $url }}"
                               class="px-4 py-2 rounded-md bg-black border border-zinc-700 text-white hover:bg-zinc-800 transition">
                                {{ $page }}
                            </a>

                        @endif

                    @endforeach
                @endif

            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="px-3 py-2 rounded-md bg-black border border-zinc-700 text-white hover:bg-zinc-800 transition">
                    &raquo;
                </a>
            @else
                <span class="px-3 py-2 rounded-md bg-zinc-800 text-zinc-500 border border-zinc-700 cursor-not-allowed">
                    &raquo;
                </span>
            @endif

        </div>

    </nav>
@endif
