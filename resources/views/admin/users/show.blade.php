@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">Korisnik: {{ $user->name }}</h1>

<p><strong>Email:</strong> {{ $user->email }}</p>
<p><strong>Uloga:</strong> {{ $user->role }}</p>

<h2 class="text-2xl font-bold mt-6 mb-3">Oglasi korisnika</h2>

@if($ads->isEmpty())
    <p class="text-gray-600">Korisnik nema nijedan oglas.</p>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

        @foreach($ads as $ad)
            <div class="bg-white shadow p-4 rounded">
                <h3 class="text-xl font-semibold">{{ $ad->title }}</h3>
                <p class="text-gray-600 mb-2">{{ $ad->description }}</p>

                @if($ad->images->count())
                    <img src="{{ asset('storage/' . $ad->images->first()->path) }}"
                         class="w-full h-40 object-cover rounded mb-2">
                @endif

                <p><strong>{{ $ad->price }} RSD</strong></p>

                <a href="{{ route('ads.show', $ad->id) }}"
                   class="text-blue-600 hover:underline">Pogledaj</a>
            </div>
        @endforeach

    </div>
@endif

@endsection