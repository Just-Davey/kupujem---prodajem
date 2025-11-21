@extends('layouts.main')

@section('content')

<h1 class="text-4xl font-bold mb-8">Admin panel</h1>

<p class="text-gray-600 mb-8">
    Dobro došao, <strong>{{ auth()->user()->name }}</strong>.  
    Ovde možeš upravljati celim sajtom.
</p>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

    {{-- Kategorije --}}
    <a href="{{ route('admin.categories.index') }}"
       class="bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl hover:-translate-y-1 transition block">
        <h2 class="text-2xl font-semibold mb-2">Kategorije</h2>
        <p class="text-gray-600">Upravljanje svim kategorijama i podkategorijama.</p>
    </a>

    {{-- Korisnici --}}
    <a href="{{ route('admin.users.index') }}"
       class="bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl hover:-translate-y-1 transition block">
        <h2 class="text-2xl font-semibold mb-2">Korisnici</h2>
        <p class="text-gray-600">Pregled i kontrola korisnika na sajtu.</p>
    </a>

    {{-- Oglasi --}}
    <a href="{{ route('admin.ads.index') }}"
       class="bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl hover:-translate-y-1 transition block">
        <h2 class="text-2xl font-semibold mb-2">Oglasi</h2>
        <p class="text-gray-600">Pregled, izmena i brisanje svih oglasa.</p>
    </a>

</div>

@endsection