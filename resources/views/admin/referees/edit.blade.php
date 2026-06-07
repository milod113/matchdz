<x-admin.admin-layout title="Modifier Arbitre - {{ $referee->user->name }}">
    <div class="mb-6">
        <a href="{{ route('admin.referees.show', $referee) }}" class="text-sm text-green-600 hover:text-green-500">← Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white shadow sm:rounded-lg">
            <form method="POST" action="{{ route('admin.referees.update', $referee) }}" class="px-4 py-5 sm:p-6">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Informations personnelles</h3>

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nom complet</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $referee->user->name) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $referee->user->email) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $referee->user->phone) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <h3 class="text-lg font-medium text-gray-900 border-b pb-3 pt-4">Informations d'arbitre</h3>

                    <div>
                        <label for="numero_licence" class="block text-sm font-medium text-gray-700">Numéro de licence</label>
                        <input type="text" name="numero_licence" id="numero_licence" value="{{ old('numero_licence', $referee->numero_licence) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                        @error('numero_licence')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="niveau" class="block text-sm font-medium text-gray-700">Niveau</label>
                        <select name="niveau" id="niveau"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                            <option value="">Non renseigné</option>
                            <option value="Régional" {{ old('niveau', $referee->niveau) === 'Régional' ? 'selected' : '' }}>Régional</option>
                            <option value="Amateur" {{ old('niveau', $referee->niveau) === 'Amateur' ? 'selected' : '' }}>Amateur</option>
                            <option value="Fédéral" {{ old('niveau', $referee->niveau) === 'Fédéral' ? 'selected' : '' }}>Fédéral</option>
                        </select>
                        @error('niveau')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <input type="hidden" name="disponible" value="0">
                        <input type="checkbox" name="disponible" id="disponible" value="1" 
                               {{ old('disponible', $referee->disponible) ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-500">
                        <label for="disponible" class="ml-2 block text-sm text-gray-900">Disponible pour arbitrer</label>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('admin.referees.show', $referee) }}" class="rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm border border-gray-300 hover:bg-gray-50">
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
