@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">Kreiraj oglas (Admin)</h1>

<form action="{{ route('admin.ads.store') }}" 
      method="POST" 
      enctype="multipart/form-data"
      class="bg-white p-6 shadow rounded w-full max-w-xl">
    @csrf

    {{-- Naslov --}}
    <div class="mb-4">
        <label class="font-semibold">Naslov</label>
        <input type="text" name="title" class="w-full border p-2 rounded" required>
    </div>

    {{-- Opis --}}
    <div class="mb-4">
        <label class="font-semibold">Opis</label>
        <textarea name="description" class="w-full border p-2 rounded" required></textarea>
    </div>

    {{-- Cena --}}
    <div class="mb-4">
        <label class="font-semibold">Cena (RSD)</label>
        <input type="number" name="price" step="0.01" class="w-full border p-2 rounded" required>
    </div>

    {{-- Stanje --}}
    <div class="mb-4">
        <label class="font-semibold">Stanje</label>
        <select name="condition" class="w-full border p-2 rounded" required>
            <option value="novo">Novo</option>
            <option value="polovno">Polovno</option>
        </select>
    </div>

    {{-- Lokacija --}}
    <div class="mb-4">
        <label class="font-semibold">Lokacija</label>
        <input type="text" name="location" class="w-full border p-2 rounded" required>
    </div>

    {{-- Telefon --}}
    <div class="mb-4">
        <label class="font-semibold">Telefon</label>
        <input type="text" name="phone" class="w-full border p-2 rounded" required>
    </div>

    {{-- Kategorija --}}
    <div class="mb-4">
        <label class="font-semibold">Kategorija</label>
        <select name="category_id" class="w-full border p-2 rounded">
            <option value="">Bez kategorije</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- Korisnik (admin bira vlasnika oglasa) --}}
    <div class="mb-4">
        <label class="font-semibold">Korisnik</label>
        <select name="user_id" class="w-full border p-2 rounded" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }} ({{ $user->email }})
                </option>
            @endforeach
        </select>
    </div>

    {{-- Slike --}}
    <div class="mb-4">
        <label class="font-semibold">Slike (može više)</label>
        <input type="file" name="images[]" multiple class="w-full border p-2 rounded">
    </div>

    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Kreiraj oglas
    </button>

</form>

@endsection