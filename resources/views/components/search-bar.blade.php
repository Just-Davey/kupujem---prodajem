@props(['action' => route('home')])

<form action="{{ $action }}" method="GET" 
      class="flex items-center gap-2 bg-white p-3 shadow rounded sticky top-0 z-30">

    <input type="text" name="q"
           class="flex-1 border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
           placeholder="Pretraži oglase..."
           value="{{ request('q') }}">

    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Pretraži
    </button>
</form>