@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-center mt-8">

        <ul class="inline-flex items-center gap-1">

            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li>
                    <span class="px-3 py-2 text-gray-400 bg-gray-100 rounded cursor-not-allowed">
                        ←
                    </span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}"
                       class="px-3 py-2 bg-white border rounded hover:bg-blue-100 hover:text-blue-600 transition">
                        ←
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)

                {{-- Three dots --}}
                @if (is_string($element))
                    <li>
                        <span class="px-3 py-2 text-gray-500">{{ $element }}</span>
                    </li>
                @endif

                {{-- Page numbers --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())
                            <li>
                                <span class="px-3 py-2 bg-blue-600 text-white rounded shadow">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}"
                                   class="px-3 py-2 bg-white border rounded hover:bg-blue-100 hover:text-blue-600 transition">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif

                    @endforeach
                @endif

            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}"
                       class="px-3 py-2 bg-white border rounded hover:bg-blue-100 hover:text-blue-600 transition">
                        →
                    </a>
                </li>
            @else
                <li>
                    <span class="px-3 py-2 text-gray-400 bg-gray-100 rounded cursor-not-allowed">
                        →
                    </span>
                </li>
            @endif

        </ul>

    </nav>
@endif