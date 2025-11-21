@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">Pregled oglasa</h1>

<div class="bg-white shadow rounded p-6">

    {{-- Naslov --}}
    <h2 class="text-2xl font-semibold mb-4">{{ $ad->title }}</h2>

    {{-- GALERIJA SLIKA --}}
    @if($ad->images->count())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

            @foreach($ad->images as $img)
                <div class="w-full h-48 bg-gray-100 rounded flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('storage/'.$img->path) }}"
                         class="object-contain max-h-full">
                </div>
            @endforeach

        </div>
    @endif

    {{-- INFO O OGLASU --}}
    <div class="space-y-2 mb-6">
        <p><strong>Cena:</strong> {{ number_format($ad->price, 2) }} RSD</p>
        <p><strong>Stanje:</strong> {{ ucfirst($ad->condition) }}</p>
        <p><strong>Lokacija:</strong> {{ $ad->location }}</p>
        <p><strong>Kontakt telefon:</strong> {{ $ad->phone }}</p>
        <p><strong>Opis:</strong></p>
        <p class="text-gray-700">{{ $ad->description }}</p>
    </div>

    {{-- USER INFO --}}
    <div class="mt-6">
        <h3 class="text-xl font-semibold mb-2">Postavio korisnik:</h3>

        <div class="p-4 bg-gray-100 rounded">
            <p><strong>Ime:</strong> {{ $ad->user->name }}</p>
            <p><strong>Email:</strong> {{ $ad->user->email }}</p>
            <a href="{{ route('admin.users.show', $ad->user->id) }}"
               class="text-blue-600 hover:underline">
                Pogledaj korisnika
            </a>
        </div>
    </div>

    {{-- AKCIJE --}}
    <div class="mt-8 flex gap-4">

        <a href="{{ route('admin.ads.edit', $ad->id) }}"
           class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Izmeni
        </a>

        <form action="{{ route('admin.ads.destroy', $ad->id) }}"
              method="POST"
              onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovaj oglas?');">
            @csrf
            @method('DELETE')

            <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Obriši
            </button>
        </form>

        <a href="{{ route('admin.ads.index') }}"
           class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
            Nazad
        </a>

    </div>

</div>

@endsection