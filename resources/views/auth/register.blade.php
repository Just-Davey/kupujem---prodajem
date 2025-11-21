@extends('layouts.main')

@section('content')

<div class="max-w-md mx-auto bg-white shadow p-6 rounded mt-10">

    <h1 class="text-2xl font-bold mb-6 text-center">Registracija</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Ime --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Ime</label>
            <input type="text" name="name"
                   class="w-full border rounded px-3 py-2"
                   value="{{ old('name') }}" required>
        </div>

        {{-- Email --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Email</label>
            <input type="email" name="email"
                   class="w-full border rounded px-3 py-2"
                   value="{{ old('email') }}" required>
        </div>

        {{-- Password --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Lozinka</label>
            <input type="password" name="password"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        {{-- Confirm --}}
        <div class="mb-6">
            <label class="block font-semibold mb-1">Ponovi lozinku</label>
            <input type="password" name="password_confirmation"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        {{-- Submit --}}
        <button class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
            Registruj se
        </button>

        {{-- Login link --}}
        <p class="text-center text-sm text-gray-600 mt-4">
            Već imaš nalog?
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
                Prijavi se
            </a>
        </p>

    </form>

</div>

@endsection
