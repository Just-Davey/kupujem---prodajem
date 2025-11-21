@extends('layouts.main')

@section('content')

<h1 class="text-3xl font-bold mb-4">Moj profil</h1>

<p>Ulogovan si kao <strong>{{ $user->name }}</strong> ({{ $user->role }})</p>

<div class="mt-6 mb-6">
    <a href="{{ route('ads.create') }}" 
       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
       + Dodaj oglas
    </a>
</div>

<h2 class="text-2xl font-semibold mb-3">Moji oglasi</h2>

@if($ads->isEmpty())
    <p>Još uvek nemaš nijedan oglas.</p>
@else
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

    @foreach($ads as $ad)

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">

            {{-- Klikabilna slika --}}
            <a href="{{ route('ads.show', $ad->id) }}">
                @if($ad->images->count())
                    <img src="{{ asset('storage/' . $ad->images->first()->path) }}"
                        class="w-full h-48 object-cover hover:opacity-90 transition">
                @else
                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">
                        Nema slike
                    </div>
                @endif
            </a>

            <div class="p-4">

                {{-- Naslov (klikabilan) --}}
                <a href="{{ route('ads.show', $ad->id) }}"
                    class="text-lg font-semibold text-gray-800 leading-tight hover:text-blue-600">
                    {{ $ad->title }}
                </a>

                <p class="text-xl font-bold text-green-600 mt-2">
                    {{ number_format($ad->price, 0) }} RSD
                </p>

                <p class="text-sm text-gray-500">
                    {{ $ad->location }}
                </p>

                <p class="text-xs text-gray-400 mt-1">
                    Objavljeno: {{ $ad->created_at->format('d.m.Y') }}
                </p>

                <div class="flex gap-3 mt-4">

                    {{-- Izmeni --}}
                    <a href="{{ route('ads.edit', $ad->id) }}"
                        class="text-blue-600 hover:underline text-sm">
                        Izmeni
                    </a>

                    {{-- Obriši --}}
                    <form action="{{ route('ads.destroy', $ad->id) }}" method="POST"
                          onsubmit="return confirm('Da li si siguran da želiš da obrišeš oglas?')">
                        @csrf
                        @method('DELETE')

                        <button class="text-red-600 hover:underline text-sm">
                            Obriši
                        </button>
                    </form>

                </div>

            </div>

        </div>

    @endforeach

</div>
@endif

@endsection