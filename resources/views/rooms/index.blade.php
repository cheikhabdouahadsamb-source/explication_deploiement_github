<x-app-layout>

    <div class="max-w-7xl mx-auto py-10 px-6">

        <h1 class="text-3xl font-bold mb-8">
            Nos chambres
        </h1>

        <form method="GET"
              action="{{ route('rooms.index') }}"
              class="bg-white p-6 rounded-lg shadow mb-8">

            <div class="grid md:grid-cols-4 gap-4">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Rechercher..."
                    class="border rounded p-2"
                >

                <select name="category" class="border rounded p-2">

                    <option value="">
                        Toutes les catégories
                    </option>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            @selected(request('category') == $category->id)
                        >
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

                <input
                    type="number"
                    name="max_price"
                    value="{{ request('max_price') }}"
                    placeholder="Prix maximum"
                    class="border rounded p-2"
                >

                <input
                    type="number"
                    name="capacity"
                    value="{{ request('capacity') }}"
                    placeholder="Nombre de personnes"
                    class="border rounded p-2"
                >

            </div>

            <button
                type="submit"
                class="mt-4 bg-blue-600 text-white px-5 py-2 rounded"
            >
                Rechercher
            </button>

        </form>

        <div class="grid md:grid-cols-3 gap-6">

            @forelse($rooms as $room)

                <div class="bg-white rounded-lg shadow overflow-hidden">

                    @if($room->image)

                        <img
                            src="{{ asset('storage/' . $room->image) }}"
                            class="w-full h-52 object-cover"
                        >

                    @endif

                    <div class="p-5">

                        <h2 class="text-xl font-bold">
                            {{ $room->name }}
                        </h2>

                        <p>
                            Chambre {{ $room->number }}
                        </p>

                        <p>
                            {{ $room->category->name }}
                        </p>

                        <p>
                            {{ number_format($room->price, 0, ',', ' ') }} FCFA / nuit
                        </p>

                        <p>
                            {{ $room->capacity }} personnes
                        </p>

                        <a
                            href="{{ route('rooms.show', $room) }}"
                            class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded"
                        >
                            Voir la chambre
                        </a>

                    </div>

                </div>

            @empty

                <p>Aucune chambre disponible.</p>

            @endforelse

        </div>

        <div class="mt-8">
            {{ $rooms->links() }}
        </div>

    </div>

</x-app-layout>