<x-app-layout>

    <div class="max-w-7xl mx-auto py-10 px-6">

        <h1 class="text-3xl font-bold mb-8">
            Mes réservations
        </h1>

        @if(session('success'))

            <div class="bg-green-100 text-green-700 p-4 mb-6 rounded">
                {{ session('success') }}
            </div>

        @endif

        <div class="space-y-6">

            @forelse($reservations as $reservation)

                <div class="bg-white p-6 rounded-lg shadow">

                    <h2 class="text-xl font-bold">
                        {{ $reservation->room->name }}
                    </h2>

                    <p>
                        Chambre :
                        {{ $reservation->room->number }}
                    </p>

                    <p>
                        Arrivée :
                        {{ $reservation->check_in->format('d/m/Y') }}
                    </p>

                    <p>
                        Départ :
                        {{ $reservation->check_out->format('d/m/Y') }}
                    </p>

                    <p>
                        Nombre de nuits :
                        {{ $reservation->nights }}
                    </p>

                    <p>
                        Prix total :
                        {{ number_format($reservation->total_price, 0, ',', ' ') }}
                        FCFA
                    </p>

                    <p>
                        Statut :
                        {{ $reservation->status }}
                    </p>

                    @if(
                        $reservation->check_in->isFuture() &&
                        in_array($reservation->status, ['pending', 'confirmed'])
                    )

                        <form
                            method="POST"
                            action="{{ route('reservations.cancel', $reservation) }}"
                            class="mt-4"
                        >

                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="bg-red-600 text-white px-4 py-2 rounded"
                            >
                                Annuler
                            </button>

                        </form>

                    @endif

                </div>

            @empty

                <p>
                    Vous n'avez aucune réservation.
                </p>

            @endforelse

        </div>

        <div class="mt-8">
            {{ $reservations->links() }}
        </div>

    </div>

</x-app-layout>