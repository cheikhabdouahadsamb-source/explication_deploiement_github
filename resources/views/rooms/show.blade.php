<x-app-layout>

    <div class="max-w-5xl mx-auto py-10 px-6">

        <div class="bg-white rounded-lg shadow p-8">

            <h1 class="text-3xl font-bold">
                {{ $room->name }}
            </h1>

            <p class="mt-2">
                Chambre n°{{ $room->number }}
            </p>

            <p class="mt-2">
                Catégorie : {{ $room->category->name }}
            </p>

            <p class="mt-4">
                {{ $room->description }}
            </p>

            <p class="mt-4 text-xl font-bold">
                {{ number_format($room->price, 0, ',', ' ') }}
                FCFA / nuit
            </p>

            <p class="mt-2">
                Capacité : {{ $room->capacity }} personnes
            </p>

            @auth

                <a
                    href="{{ route('reservations.create', $room) }}"
                    class="inline-block mt-6 bg-green-600 text-white px-6 py-3 rounded"
                >
                    Réserver cette chambre
                </a>

            @else

                <a
                    href="{{ route('login') }}"
                    class="inline-block mt-6 bg-blue-600 text-white px-6 py-3 rounded"
                >
                    Connectez-vous pour réserver
                </a>

            @endauth

        </div>

    </div>

</x-app-layout>