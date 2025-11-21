@extends('layouts.main')

@section('content')

<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-8">

    <h1 class="text-3xl font-bold mb-6">Izmeni oglas</h1>

    <form action="{{ route('ads.update', $ad->id) }}" method="POST" onsubmit="return confirm('Da li ste sigurni da želite da sačuvate izmene?');">
        @csrf
        @method('PUT')

        {{-- NASLOV --}}
        <div class="mb-5">
            <label class="block font-semibold mb-1">Naslov</label>
            <input type="text" 
                   name="title" 
                   value="{{ old('title', $ad->title) }}"
                   class="w-full border border-gray-300 p-3 rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
        </div>

        {{-- OPIS --}}
        <div class="mb-5">
            <label class="block font-semibold mb-1">Opis</label>
            <textarea name="description"
                      class="w-full border border-gray-300 p-3 rounded-lg h-32 focus:ring focus:ring-blue-300 focus:outline-none">{{ old('description', $ad->description) }}</textarea>
        </div>

        {{-- CENA --}}
        <div class="mb-5">
            <label class="block font-semibold mb-1">Cena (RSD)</label>
            <input type="number"
                   name="price"
                   value="{{ old('price', $ad->price) }}"
                   class="w-full border border-gray-300 p-3 rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
        </div>

        {{-- STANJE --}}
        <div class="mb-5">
            <label class="block font-semibold mb-1">Stanje</label>
            <select name="condition"
                    class="w-full border border-gray-300 p-3 rounded-lg bg-white focus:ring focus:ring-blue-300 focus:outline-none">
                <option value="novo" {{ $ad->condition == 'novo' ? 'selected' : '' }}>Novo</option>
                <option value="polovno" {{ $ad->condition == 'polovno' ? 'selected' : '' }}>Polovno</option>
            </select>
        </div>

        {{-- LOKACIJA --}}
        <div class="mb-5">
            <label class="block font-semibold mb-1">Lokacija</label>
            <input type="text"
                   name="location"
                   value="{{ old('location', $ad->location) }}"
                   class="w-full border border-gray-300 p-3 rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
        </div>

        {{-- TELEFON --}}
        <div class="mb-5">
            <label class="block font-semibold mb-1">Kontakt telefon</label>
            <input type="text"
                   name="phone"
                   value="{{ old('phone', $ad->phone) }}"
                   class="w-full border border-gray-300 p-3 rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
        </div>

        {{-- KATEGORIJA --}}
        <div class="mb-6">
            <label class="block font-semibold mb-1">Kategorija</label>
            <select name="category_id"
                    class="w-full border border-gray-300 p-3 rounded-lg bg-white focus:ring focus:ring-blue-300 focus:outline-none">
                <option value="">-- Bez kategorije --</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ $ad->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- DUGME --}}
        <div class="text-right">
            <button class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                Sačuvaj izmene
            </button>
        </div>

    </form>

</div>

@endsection