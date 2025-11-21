@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">Izmena korisnika</h1>

<form method="POST"
      action="{{ route('admin.users.update', $user->id) }}"
      onsubmit="return confirm('Da li ste sigurni da su podaci tačni?');">

    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="font-semibold">Ime</label>
        <input type="text" name="name" value="{{ $user->name }}"
               class="w-full border p-2 rounded">
    </div>

    <div class="mb-4">
        <label class="font-semibold">Email</label>
        <input type="email" name="email" value="{{ $user->email }}"
               class="w-full border p-2 rounded">
    </div>

    <div class="mb-4">
        <label class="font-semibold">Uloga</label>
        <select name="role" class="w-full border p-2 rounded">
            <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>
                Customer
            </option>
            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>
                Admin
            </option>
        </select>
    </div>

    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Sačuvaj izmene
    </button>
</form>

{{-- OBRISATI KORISNIKA --}}
<div class="mt-8 border-t pt-6">
    <h2 class="text-xl font-semibold mb-3 text-red-600">Opasna zona</h2>

    <form action="{{ route('admin.users.destroy', $user->id) }}" 
          method="POST"
          onsubmit="return confirm('Da li ste sigurni da želite da obrišete korisnika {{ $user->name }}? Ova radnja je trajna.');">
        @csrf
        @method('DELETE')

        <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
            Obriši korisnika
        </button>
    </form>
</div>

@endsection