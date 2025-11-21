@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">Oglasi</h1>

<table class="w-full border-collapse">
    <thead>
        <tr>
            <th class="border px-3 py-2 text-center">ID</th>
            <th class="border px-3 py-2 text-center">Naslov</th>
            <th class="border px-3 py-2 text-center">Korisnik</th>
            <th class="border px-3 py-2 text-center">Kategorija</th>
            <th class="border px-3 py-2 text-center">Akcije</th>
        </tr>
    </thead>

    <tbody>
        @foreach($ads as $ad)
            <tr>
                <td class="border px-3 py-2 text-center">{{ $ad->id }}</td>
                <td class="border px-3 py-2">{{ $ad->title }}</td>
                <td class="border px-3 py-2">{{ $ad->user->name }}</td>
                <td class="border px-3 py-2">{{ $ad->category->name ?? '—' }}</td>

                <td class="border px-3 py-2 text-center space-x-3">
                    {{-- SHOW --}}
                    <a href="{{ route('admin.ads.show', $ad->id) }}"
                        class="text-blue-600 hover:underline">
                        Pregled
                    </a>

                    {{-- EDIT --}}
                    <a href="{{ route('admin.ads.edit', $ad->id) }}"
                        class="text-green-600 hover:underline">
                        Izmeni
                    </a>

                    {{-- DELETE --}}
                    <form 
                        action="{{ route('admin.ads.destroy', $ad->id) }}" 
                        method="POST" 
                        class="inline-block"
                        onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovaj oglas?');">
                        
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

{{-- PAGINACIJA --}}
<div class="mt-6 flex justify-center">
    {{ $ads->links() }}
</div>

{{-- Dugme za dodavanje novog oglasa --}}
<div class="mt-6">
    <a href="{{ route('admin.ads.create') }}"
       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
       + Dodaj novi oglas
    </a>
</div>

@endsection
