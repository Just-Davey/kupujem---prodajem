@extends('layouts.main')

@section('search')
    @include('components.search-bar', ['action' => route('search')])
@endsection

@section('sidebar')
    @include('components.sidebar')
@endsection

@section('content')

<div class="flex-1 min-h-[500px]">

    <h1 class="text-3xl font-bold mb-6">Svi oglasi</h1>

    @if($ads->isEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 min-h-[300px]">
            <div class="col-span-full flex justify-center items-center py-20">
                <p class="text-gray-600 text-lg">Nema oglasa koji odgovaraju filterima.</p>
            </div>
        </div>
    @else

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

        <div class="mt-6">
            {{ $ads->links() }}
        </div>

    @endif

</div>

@endsection

@section('rightbar')
    @include('components.filters')
@endsection