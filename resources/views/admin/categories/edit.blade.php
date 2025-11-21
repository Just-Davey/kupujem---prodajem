@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">Izmena kategorije</h1>

<form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- ID (readonly) --}}
    <div class="mb-4">
        <label class="block font-semibold">ID kategorije</label>
        <input type="text" name="id" value="{{ $category->id }}" class="w-full border p-2 rounded bg-gray-100" readonly>
    </div>

    {{-- Name --}}
    <div class="mb-4">
        <label class="block font-semibold">Naziv kategorije</label>
        <input type="text" name="name" value="{{ $category->name }}" class="w-full border p-2 rounded">
    </div>

    {{-- Parent ID --}}
    <div class="mb-4">
        <label class="block font-semibold">Parent ID</label>
        <input type="text" name="parent_id" value="{{ $category->parent_id }}" class="w-full border p-2 rounded">
    </div>

    <button onclick="return confirm('Da li ste sigurni da želite da sačuvate ove izmene?')"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Sačuvaj izmene
    </button>
</form>

{{-- DELETE --}}
<form action="{{ route('admin.categories.destroy', $category->id) }}" 
      method="POST" 
      class="mt-4"
      onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovu kategoriju?')">
    @csrf
    @method('DELETE')
    <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
        Obriši kategoriju
    </button>
</form>

@endsection