<div class="w-64 bg-white shadow p-4 rounded self-start sticky top-24">

    <h3 class="font-bold text-xl mb-4">Filtriranje</h3>

    {{-- FORM --}} 
    <form action="{{ url()->current() }}" method="GET" class="space-y-5">

        {{-- SORTIRANJE --}}
        <div>
            <label class="font-semibold block mb-1">Sortiraj po</label>
            <select name="sort"
                    class="w-full border px-3 py-2 rounded">
                <option value="">Najnoviji</option>
                <option value="oldest"     {{ request('sort')=='oldest' ? 'selected' : '' }}>Najstariji</option>
                <option value="price_asc"  {{ request('sort')=='price_asc' ? 'selected' : '' }}>Cena (najniža → najviša)</option>
                <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected' : '' }}>Cena (najviša → najniža)</option>
                <option value="az"         {{ request('sort')=='az' ? 'selected' : '' }}>Naziv A → Z</option>
                <option value="za"         {{ request('sort')=='za' ? 'selected' : '' }}>Naziv Z → A</option>
            </select>
        </div>

        {{-- STANJE --}}
        <div>
            <label class="font-semibold block mb-1">Stanje</label>
            <select name="condition"
                    class="w-full border px-3 py-2 rounded">
                <option value="all">Sve</option>
                <option value="novo"    {{ request('condition')=='novo' ? 'selected' : '' }}>Novo</option>
                <option value="polovno" {{ request('condition')=='polovno' ? 'selected' : '' }}>Polovno</option>
            </select>
        </div>

        {{-- CENA --}}
        <div>
            <label class="font-semibold block mb-1">Cena (RSD)</label>

            <div class="flex gap-2">
                <input type="number" name="min_price" 
                    value="{{ request('min_price') }}"
                    placeholder="Min"
                    class="w-1/2 border px-3 py-2 rounded">

                <input type="number" name="max_price"
                    value="{{ request('max_price') }}"
                    placeholder="Max"
                    class="w-1/2 border px-3 py-2 rounded">
            </div>
        </div>

        {{-- CHECKBOX: SAMO PARENT --}}
        <div class="flex items-center gap-2">
            <input type="checkbox"
                   name="only_parent"
                   value="1"
                   {{ request('only_parent') ? 'checked' : '' }}
                   class="w-4 h-4">
            <label class="text-sm">Prikaži samo parent kategoriju</label>
        </div>

        {{-- DUGMAD --}}
        <div class="pt-4 flex flex-col gap-2">

            {{-- PRIMENI --}}
            <button type="submit"
                class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Primeni filtere
            </button>

            {{-- RESET --}}
            <a href="{{ url()->current() }}"
                class="w-full block text-center bg-gray-300 text-gray-900 px-4 py-2 rounded hover:bg-gray-400">
                Resetuj filtere
            </a>

        </div>

    </form>

</div>