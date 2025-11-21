@extends('layouts.main')

@section('search')
    {{-- Search bar za kategoriju --}}
    @include('components.search-bar', [
        'action' => route('category.show', $category->id)
    ])
@endsection

@section('sidebar')
    @include('components.sidebar')
@endsection

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Rezultati pretrage u kategoriji: 
    <span class="text-blue-600">{{ $category->name }}</span>
</h1>

@if($ads->isEmpty())
    <p class="text-gray-600">
        Nema oglasa koji odgovaraju pretrazi: <strong>{{ $q }}</strong>
    </p>
@else

    <p class="mb-4 text-gray-700">
        Pronađeno <strong>{{ $ads->total() }}</strong> rezultata za:
        <span class="font-semibold">"{{ $q }}"</span>
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($ads as $ad)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg hover:-translate-y-1 transition relative">

                {{-- Klikabilan overlay link --}}
                <a href="{{ route('ads.show', $ad->id) }}"
                class="absolute inset-0 z-10 block"></a>

                {{-- Slika --}}
                @if($ad->images->count())
                    <img src="{{ asset('storage/' . $ad->images->first()->path) }}"
                        class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">
                        Nema slike
                    </div>
                @endif

                <div class="p-4 pointer-events-none">

                    <h2 class="text-lg font-semibold">{{ $ad->title }}</h2>

                    <p class="text-xl font-bold text-green-600 mt-2">
                        {{ number_format($ad->price, 0) }} RSD
                    </p>

                    <p class="text-sm text-gray-500">{{ $ad->location }}</p>

                </div>
            </div>
        @endforeach
    </div>

    {{-- PAGINACIJA --}}
    <div class="mt-6">
        {{ $ads->links() }}
    </div>

@endif

@endsection

@section('rightbar')
    @include('components.filters')
@endsection
