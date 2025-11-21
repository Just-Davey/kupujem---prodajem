@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">Izmena oglasa</h1>

<div class="bg-white p-6 rounded shadow max-w-3xl">


    <form action="{{ route('admin.ads.update', $ad->id) }}"
          method="POST"
          enctype="multipart/form-data"
          onsubmit="return confirm('Da li želite da sačuvate izmene?');">

        @csrf
        @method('PUT')


        <div class="mb-4">
            <label class="font-semibold">Naslov</label>
            <input type="text" name="title"
                   value="{{ old('title', $ad->title) }}"
                   class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="font-semibold">Opis</label>
            <textarea name="description"
                      class="w-full border p-2 rounded">{{ old('description', $ad->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="font-semibold">Cena (RSD)</label>
            <input type="number" name="price"
                   value="{{ old('price', $ad->price) }}"
                   class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="font-semibold">Stanje</label>
            <select name="condition" class="w-full border p-2 rounded">
                <option value="novo" {{ $ad->condition=='novo' ? 'selected' : '' }}>Novo</option>
                <option value="polovno" {{ $ad->condition=='polovno' ? 'selected' : '' }}>Polovno</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="font-semibold">Lokacija</label>
            <input type="text" name="location"
                   value="{{ old('location', $ad->location) }}"
                   class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="font-semibold">Telefon</label>
            <input type="text" name="phone"
                   value="{{ old('phone', $ad->phone) }}"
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

        @if($ad->images->count())
            <div class="mb-6">
                <label class="font-semibold">Postojeće slike</label>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-2">

                    @foreach($ad->images as $image)
                        <div class="relative group">

                            <img src="{{ asset('storage/' . $image->path) }}"
                                 class="w-full h-32 object-cover rounded shadow">

                            <button type="button"
                                    onclick="document.getElementById('adm-del-{{ $image->id }}').submit()"
                                    class="absolute top-1 right-1 bg-red-600 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition">
                                Obriši
                            </button>

                        </div>
                    @endforeach

                </div>
            </div>
        @endif

        <div class="mb-6">
            <label class="font-semibold mb-2">Dodaj nove slike</label>
            <input type="file" name="images[]" multiple class="w-full border p-2 rounded bg-white">
        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Sačuvaj izmene
        </button>

    </form>

    @foreach($ad->images as $image)
        <form id="adm-del-{{ $image->id }}"
              method="POST"
              action="{{ route('ads.images.delete', $image->id) }}"
              class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

</div>

@endsection
