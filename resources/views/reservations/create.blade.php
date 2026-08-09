<x-app-layout>

    <div class="max-w-7xl mx-auto py-12 px-6">

        <h1 class="text-3xl font-bold mb-6">
            Réserver la chambre
        </h1>

        <div class="bg-white p-6 rounded-lg shadow">

            <h2 class="text-xl font-bold">
                {{ $room->name }}
            </h2>

            <p class="mt-2">
                Prix : {{ $room->price }} FCFA / nuit
            </p>

            <form
                method="POST"
                action="{{ route('reservations.store') }}"
                class="mt-6"
            >

                @csrf

                <input
                    type="hidden"
                    name="room_id"
                    value="{{ $room->id }}"
                >

                <label class="block mb-2">
                    Date d'arrivée
                </label>

                <input
                    type="date"
                    name="check_in"
                    class="border rounded p-2 mb-4"
                    required
                >

                <label class="block mb-2">
                    Date de départ
                </label>

                <input
                    type="date"
                    name="check_out"
                    class="border rounded p-2 mb-4"
                    required
                >

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded"
                >
                    Confirmer la réservation
                </button>

            </form>

        </div>

    </div>

</x-app-layout>