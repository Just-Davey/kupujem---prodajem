<li>
    {{-- Link kategorije --}}
    <a href="{{ route('category.show', $category->id) }}"
       class="text-blue-600 hover:underline font-medium">
        {{ $category->name }}
    </a>

    {{-- Ako ima child kategorije, prikaži ih --}}
    @if ($category->children->count())
        <ul class="ml-4 mt-2 space-y-1 border-l pl-3">
            @foreach ($category->children as $child)
                @include('components.category-item', ['category' => $child])
            @endforeach
        </ul>
    @endif
</li>