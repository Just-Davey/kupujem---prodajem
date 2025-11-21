@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">Dodaj kategoriju</h1>

<form method="POST" action="{{ route('admin.categories.store') }}">
    @csrf

    <label class="block mb-2">Naziv kategorije</label>
    <input type="text" name="name" required class="border p-2 w-full mb-4">

    <label class="block mb-2">Index</label>
    <input type="number" name="index" required class="border p-2 w-full mb-4">

    <label class="block mb-2">Parent kategorija (opciono)</label>
    <select name="parent_id" class="border p-2 w-full mb-4">
        <option value="">Nema parent kategoriju</option>
        @foreach($allCategories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>

    <button class="px-4 py-2 bg-blue-600 text-white rounded">
        Sačuvaj
    </button>
</form>
@endsection
