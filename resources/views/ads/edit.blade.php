@extends('layouts.main')

@section('content')

<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-8">

    <h1 class="text-3xl font-bold mb-6">Izmeni oglas</h1>

    <form action="{{ route('ads.update', $ad->id) }}" 
          method="POST" 
          enctype="multipart/form-data"
          onsubmit="return confirm('Da li ste sigurni da želite da sačuvate izmene?');">

        @csrf
        @method('PUT')

        <div class="mb-5">
            <label class="block font-semibold mb-1">Naslov</label>
            <input type="text" 
                   name="title" 
                   value="{{ old('title', $ad->title) }}"
                   class="w-full border p-3 rounded-lg">
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-1">Opis</label>
            <textarea name="description"
                      class="w-full border p-3 rounded-lg h-32">{{ old('description', $ad->description) }}</textarea>
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-1">Cena (RSD)</label>
            <input type="number"
                   name="price"
                   value="{{ old('price', $ad->price) }}"
                   class="w-full border p-3 rounded-lg">
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-1">Stanje</label>
            <select name="condition" class="w-full border p-3 rounded-lg bg-white">
                <option value="novo" {{ $ad->condition=='novo' ? 'selected' : '' }}>Novo</option>
                <option value="polovno" {{ $ad->condition=='polovno' ? 'selected' : '' }}>Polovno</option>
            </select>
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-1">Lokacija</label>
            <input type="text"
                   name="location"
                   value="{{ old('location', $ad->location) }}"
                   class="w-full border p-3 rounded-lg">
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-1">Kontakt telefon</label>
            <input type="text"
                   name="phone"
                   value="{{ old('phone', $ad->phone) }}"
                   class="w-full border p-3 rounded-lg">
        </div>

        <div class="mb-6">
            <label class="block font-semibold mb-1">Kategorija</label>
            <select name="category_id" class="w-full border p-3 rounded-lg bg-white">
                <option value="">-- Bez kategorije --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" 
                        {{ $ad->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        @if($ad->images->count())
            <div class="mb-6">
                <label class="block font-semibold mb-2">Postojeće slike</label>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($ad->images as $image)
                        <div class="relative group">

                            <img src="{{ asset('storage/' . $image->path) }}"
                                 class="w-full h-32 object-cover rounded shadow">

                            <button type="button"
                                    onclick="document.getElementById('del-{{ $image->id }}').submit()"
                                    class="absolute top-1 right-1 bg-red-600 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition">
                                Obriši
                            </button>

                        </div>
                    @endforeach
                </div>
            </div>
        @endif


        <div class="mb-6">
            <label class="block font-semibold mb-2">Dodaj nove slike</label>
            <input type="file" name="images[]" multiple class="w-full border p-3 rounded-lg bg-white">
        </div>

        <div class="text-right">
            <button class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                Sačuvaj izmene
            </button>
        </div>

    </form>

    @foreach($ad->images as $image)
        <form id="del-{{ $image->id }}" 
              action="{{ route('ads.images.delete', $image->id) }}"
              method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

</div>

@endsection
