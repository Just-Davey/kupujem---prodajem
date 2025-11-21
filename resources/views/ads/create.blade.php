@extends('layouts.main')

@section('content')

<h1 class="text-2xl font-bold mb-4">Kreiraj oglas</h1>

<form action="{{ route('ads.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 shadow rounded w-full max-w-lg">
    @csrf

    <div class="mb-4">
        <label class="font-semibold">Naslov</label>
        <input type="text" name="title" class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Opis</label>
        <textarea name="description" class="w-full border p-2 rounded" required></textarea>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Cena (RSD)</label>
        <input type="number" name="price" step="0.01" class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Stanje</label>
        <select name="condition" class="w-full border p-2 rounded" required>
            <option value="novo">Novo</option>
            <option value="polovno">Polovno</option>
        </select>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Lokacija</label>
        <input type="text" name="location" class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Kontakt telefon</label>
        <input type="text" name="phone" class="w-full border p-2 rounded" required>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Kategorija</label>
        <select name="category_id" class="w-full border p-2 rounded">
            <option value="">Bez kategorije</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Slike (možete izabrati više)</label>
        <input type="file" name="images[]" multiple class="w-full border p-2 rounded">
    </div>

    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Kreiraj oglas
    </button>

</form>

@endsection