@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">Dodaj korisnika</h1>

{{-- Prikaz validacionih grešaka --}}
@if ($errors->any())
    <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
        <ul class="list-disc ml-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4 max-w-lg">
    @csrf

    <div>
        <label class="block font-semibold mb-1">Ime i prezime</label>
        <input type="text" name="name" 
               class="w-full border p-2 rounded"
               value="{{ old('name') }}">
    </div>

    <div>
        <label class="block font-semibold mb-1">Email</label>
        <input type="email" name="email"
               class="w-full border p-2 rounded"
               value="{{ old('email') }}">
    </div>

    <div>
        <label class="block font-semibold mb-1">Potvrdi email</label>
        <input type="email" name="email_confirmation"
               class="w-full border p-2 rounded"
               value="{{ old('email_confirmation') }}">
    </div>

    <div>
        <label class="block font-semibold mb-1">Lozinka</label>
        <input type="password" name="password"
               class="w-full border p-2 rounded">
    </div>

    <div>
        <label class="block font-semibold mb-1">Potvrdi lozinku</label>
        <input type="password" name="password_confirmation"
               class="w-full border p-2 rounded">
    </div>

    <div>
        <label class="block font-semibold mb-1">Uloga korisnika</label>
        <select name="role" class="w-full border p-2 rounded">
            <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>
                Customer
            </option>
            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                Admin
            </option>
        </select>
    </div>

    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Kreiraj korisnika
    </button>
</form>

@endsection