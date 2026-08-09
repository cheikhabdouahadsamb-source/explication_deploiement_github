<x-app-layout>

    <div class="max-w-7xl mx-auto py-12 px-6">

        <h1 class="text-3xl font-bold mb-8">
            Mon profil
        </h1>

        @if (session('status') === 'profile-updated')
            <div class="bg-green-100 text-green-700 p-4 mb-6 rounded">
                Profil mis à jour avec succès.
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('profile.update') }}"
            class="bg-white p-6 rounded-lg shadow"
        >

            @csrf
            @method('PATCH')

            <div class="mb-4">

                <label class="block mb-2">
                    Nom
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    class="w-full border rounded p-2"
                    required
                >

            </div>

            <div class="mb-6">

                <label class="block mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    class="w-full border rounded p-2"
                    required
                >

            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded"
            >
                Enregistrer
            </button>

        </form>

    </div>

</x-app-layout>