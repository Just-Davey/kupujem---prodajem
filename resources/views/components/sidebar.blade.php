<div class="w-64 bg-white shadow p-4 rounded">
    <h3 class="font-bold text-xl mb-4">Kategorije</h3>

    <ul class="space-y-2">
        @foreach ($sidebarCategories as $category)
            @include('components.category-item', ['category' => $category])
        @endforeach
    </ul>
</div>