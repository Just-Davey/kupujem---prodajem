@extends('layouts.main')

@section('sidebar')
    @include('components.sidebar')  
@endsection

@section('content')

<div class="bg-white shadow p-6 rounded">

    {{-- Naslov --}}
    <h1 class="text-3xl font-bold mb-4">{{ $ad->title }}</h1>

    {{-- Galerija slika --}}
@if($ad->images->count())

    <div class="swiper mySwiper mb-6 max-w-xl mx-auto h-72">

        <div class="swiper-wrapper">
            @foreach($ad->images as $img)
                <div class="swiper-slide">
                    <div class="flex justify-center items-center bg-gray-100 h-72 rounded">
                        <img src="{{ asset('storage/' . $img->path) }}"
                             class="max-h-64 object-contain">
                    </div>
                </div>
            @endforeach
        </div>

        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>

    </div>

@endif


    {{-- Informacije o oglasu --}}
    <div class="mt-6">
        <p class="text-xl font-semibold">{{ number_format($ad->price, 2) }} RSD</p>
        <p class="mt-2">Stanje: <strong>{{ ucfirst($ad->condition) }}</strong></p>
        <p class="mt-2">Objavio: <strong>{{ $ad->user->name }}</strong></p>
        <p>Lokacija: <strong>{{ $ad->location }}</strong></p>
        <p>Kontakt: <strong>{{ $ad->phone }}</strong></p>
        <p class="mt-4 text-gray-700">{{ $ad->description }}</p>
        {{-- EDIT LINK ZA AUTORA ILI ADMINA --}}
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.ads.edit', $ad->id) }}"
                class="inline-block px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded">
                    ✏️ Izmeni (admin)
                </a>
            @elseif(auth()->id() === $ad->user_id)
                <a href="{{ route('ads.edit', $ad->id) }}"
                class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
                    ✏️ Izmeni oglas
                </a>
            @endif
        @endauth
    </div>

</div>

{{-- SLICNI PROIZVODI --}}
@if($similarAds->count())
    <div class="mt-10">
        <h2 class="text-2xl font-bold mb-4">Slični proizvodi</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($similarAds as $sim)
                <a href="{{ route('ads.show', $sim->id) }}"
                   class="block bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg hover:-translate-y-1 transition">
                    @if($sim->images->count())
                        <img src="{{ asset('storage/' . $sim->images->first()->path) }}"
                             class="w-full h-40 object-cover">
                    @else
                        <div class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400">
                            Nema slike
                        </div>
                    @endif

                    <div class="p-4">
                        <h3 class="font-semibold text-lg">{{ $sim->title }}</h3>
                        <p class="text-green-600 font-bold">{{ number_format($sim->price, 0) }} RSD</p>
                        <p class="text-gray-500 text-sm">{{ $sim->location }}</p>
                    </div>

                </a>
            @endforeach

        </div>
    </div>
@endif

@endsection

@section('scripts')
<script>
    new Swiper(".mySwiper", {
        loop: true,
        spaceBetween: 10,
        centeredSlides: true,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        autoHeight: true,
    });
</script>
@endsection
