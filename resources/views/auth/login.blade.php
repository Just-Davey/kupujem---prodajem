@extends('layouts.main')

@section('content')
<div class="max-w-md mx-auto bg-white shadow p-6 rounded">
    
    <h1 class="text-2xl font-bold mb-4">Prijava</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-4">
            <label class="font-semibold block mb-1">Email</label>
            <input type="email" name="email" class="w-full border p-2 rounded" required autofocus>
        </div>

        {{-- Password --}}
        <div class="mb-4">
            <label class="font-semibold block mb-1">Lozinka</label>
            <input type="password" name="password" class="w-full border p-2 rounded" required>
        </div>

        {{-- Remember --}}
        <div class="flex items-center gap-2 mb-4">
            <input type="checkbox" name="remember">
            <label>Zapamti me</label>
        </div>

        <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Prijavi se
        </button>

    </form>
</div>
@endsection
