@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">Izmena oglasa</h1>

<form method="POST" action="{{ route('admin.ads.update', $ad->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="font-semibold">Naslov</label>
        <input type="text" name="title" value="{{ old('title', $ad->title) }}"
               class="w-full border p-2 rounded">
    </div>

    <div class="mb-4">
        <label class="font-semibold">Opis</label>
        <textarea name="description" class="w-full border p-2 rounded">{{ old('description', $ad->description) }}</textarea>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Cena (RSD)</label>
        <input type="number" name="price" value="{{ old('price', $ad->price) }}"
               class="w-full border p-2 rounded">
    </div>

    <div class="mb-4">
        <label class="font-semibold">Stanje</label>
        <select name="condition" class="w-full border p-2 rounded">
            <option value="novo" {{ $ad->condition === 'novo' ? 'selected' : '' }}>Novo</option>
            <option value="polovno" {{ $ad->condition === 'polovno' ? 'selected' : '' }}>Polovno</option>
        </select>
    </div>

    <div class="mb-4">
        <label class="font-semibold">Lokacija</label>
        <input type="text" name="location" value="{{ old('location', $ad->location) }}"
               class="w-full border p-2 rounded">
    </div>

    <div class="mb-4">
        <label class="font-semibold">Telefon</label>
        <input type="text" name="phone" value="{{ old('phone', $ad->phone) }}"
               class="w-full border p-2 rounded">
    </div>

    <div class="mb-4">
        <label class="font-semibold">Kategorija</label>
        <select name="category_id" class="w-full border p-2 rounded">
            <option value="">Bez kategorije</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ $ad->category_id == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- SAVE --}}
    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Sačuvaj izmene
    </button>

</form>

@endsection
