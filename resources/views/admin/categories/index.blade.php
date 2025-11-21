@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">Kategorije</h1>

<a href="{{ route('admin.categories.create') }}" 
   class="mb-4 inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
    + Dodaj novu kategoriju
</a>

<table class="w-full border-collapse">
    <thead>
        <tr>
            <th class="border px-3 py-2">ID</th>
            <th class="border px-3 py-2">Naziv</th>
            <th class="border px-3 py-2">Akcije</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $category)
            <tr>
                <td class="border px-3 py-2">{{ $category->id }}</td>
                <td class="border px-3 py-2">{{ $category->name }}</td>
               <td class="border px-3 py-2 text-center">
                <div class="flex justify-center items-center gap-4">

                    {{-- PREVIEW --}}
                    <a href="{{ route('category.show', $category->id) }}"
                    class="text-blue-600 hover:underline">
                        Pregled
                    </a>

                    {{-- EDIT --}}
                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                    class="text-green-600 hover:underline">
                        Izmeni
                    </a>

                    {{-- DELETE --}}
                    <form action="{{ route('admin.categories.destroy', $category->id) }}"
                        method="POST"
                        onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovu kategoriju?');">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">
                            Obriši
                        </button>
                    </form>

                </div>
            </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- PAGINACIJA --}}
<div class="mt-4">
    {{ $categories->links() }}
</div>


@endsection