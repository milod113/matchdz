<x-admin.admin-layout title="Modifier - {{ $team->nom_equipe }}">
    <div class="mb-6">
        <a href="{{ route('admin.teams.show', $team) }}" class="text-sm text-green-600 hover:text-green-500">← Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white shadow sm:rounded-lg">
            <form method="POST" action="{{ route('admin.teams.update', $team) }}" class="px-4 py-5 sm:p-6">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="nom_equipe" class="block text-sm font-medium text-gray-700">Nom de l'équipe</label>
                        <input type="text" name="nom_equipe" id="nom_equipe" value="{{ old('nom_equipe', $team->nom_equipe) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                        @error('nom_equipe')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="ville" class="block text-sm font-medium text-gray-700">Ville</label>
                        <input type="text" name="ville" id="ville" value="{{ old('ville', $team->ville) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                        @error('ville')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="adresse" class="block text-sm font-medium text-gray-700">Adresse</label>
                        <textarea name="adresse" id="adresse" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">{{ old('adresse', $team->adresse) }}</textarea>
                        @error('adresse')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="nombre_victoires" class="block text-sm font-medium text-gray-700">Nombre de victoires</label>
                            <input type="number" name="nombre_victoires" id="nombre_victoires" min="0" value="{{ old('nombre_victoires', $team->nombre_victoires) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                            @error('nombre_victoires')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="nombre_defaites" class="block text-sm font-medium text-gray-700">Nombre de défaites</label>
                            <input type="number" name="nombre_defaites" id="nombre_defaites" min="0" value="{{ old('nombre_defaites', $team->nombre_defaites) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                            @error('nombre_defaites')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('admin.teams.show', $team) }}" class="rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm border border-gray-300 hover:bg-gray-50">
                        Annuler
                    </a>
                    <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin.admin-layout>
