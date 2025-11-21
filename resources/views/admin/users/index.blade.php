@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">Korisnici</h1>

<table class="w-full border-collapse">
    <thead>
        <tr>
            <th class="border px-3 py-2 text-center">ID</th>
            <th class="border px-3 py-2 text-center">Ime</th>
            <th class="border px-3 py-2 text-center">Email</th>
            <th class="border px-3 py-2 text-center">Uloga</th>
            <th class="border px-3 py-2 text-center">Akcije</th>
        </tr>
    </thead>

    <tbody>
        @foreach($users as $user)
        <tr>
            <td class="border px-3 py-2 text-center">{{ $user->id }}</td>
            <td class="border px-3 py-2 text-center">{{ $user->name }}</td>
            <td class="border px-3 py-2 text-center">{{ $user->email }}</td>
            <td class="border px-3 py-2 text-center">{{ $user->role }}</td>

            <td class="border px-3 py-2 text-center space-x-4">

                {{-- PREVIEW --}}
                <a href="{{ route('admin.users.show', $user->id) }}"
                    class="text-blue-600 hover:underline">
                    Pregled
                </a>

                {{-- EDIT --}}
                <a href="{{ route('admin.users.edit', $user->id) }}"
                    class="text-green-600 hover:underline">
                    Izmeni
                </a>

                {{-- DELETE --}}
                <form class="inline-block"
                      method="POST"
                      action="{{ route('admin.users.destroy', $user->id) }}"
                      onsubmit="return confirm('Da li ste sigurni da želite da obrišete korisnika?');">

                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 hover:underline">
                        Obriši
                    </button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- DODAJ NOVOG KORISNIKA --}}
<div class="mt-6">
    <a href="{{ route('admin.users.create') }}"
       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        + Dodaj korisnika
    </a>
</div>

@endsection