<x-admin.admin-layout title="Modifier Match #{{ $match->id }}">
    <div class="mb-6">
        <a href="{{ route('admin.matches.show', $match) }}" class="text-sm text-green-600 hover:text-green-500">← Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white shadow sm:rounded-lg">
            <form method="POST" action="{{ route('admin.matches.update', $match) }}" class="px-4 py-5 sm:p-6">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="equipe_domicile_id" class="block text-sm font-medium text-gray-700">Équipe domicile</label>
                        <select name="equipe_domicile_id" id="equipe_domicile_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" {{ $match->equipe_domicile_id == $team->id ? 'selected' : '' }}>{{ $team->nom_equipe }}</option>
                            @endforeach
                        </select>
                        @error('equipe_domicile_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="equipe_exterieur_id" class="block text-sm font-medium text-gray-700">Équipe extérieur</label>
                        <select name="equipe_exterieur_id" id="equipe_exterieur_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" {{ $match->equipe_exterieur_id == $team->id ? 'selected' : '' }}>{{ $team->nom_equipe }}</option>
                            @endforeach
                        </select>
                        @error('equipe_exterieur_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="arbitre_id" class="block text-sm font-medium text-gray-700">Arbitre</label>
                        <select name="arbitre_id" id="arbitre_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                            <option value="">Non assigné</option>
                            @foreach($arbitres as $arbitre)
                                <option value="{{ $arbitre->id }}" {{ $match->arbitre_id == $arbitre->id ? 'selected' : '' }}>{{ $arbitre->name }}</option>
                            @endforeach
                        </select>
                        @error('arbitre_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_match" class="block text-sm font-medium text-gray-700">Date du match</label>
                        <input type="datetime-local" name="date_match" id="date_match" value="{{ old('date_match', $match->date_match->format('Y-m-d\TH:i')) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                        @error('date_match')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="statut" class="block text-sm font-medium text-gray-700">Statut</label>
                        <select name="statut" id="statut"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                            <option value="pending" {{ $match->statut === 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="played" {{ $match->statut === 'played' ? 'selected' : '' }}>Joué</option>
                            <option value="validated" {{ $match->statut === 'validated' ? 'selected' : '' }}>Validé</option>
                            <option value="completed" {{ $match->statut === 'completed' ? 'selected' : '' }}>Terminé</option>
                            <option value="disputed" {{ $match->statut === 'disputed' ? 'selected' : '' }}>Litige</option>
                        </select>
                        @error('statut')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('admin.matches.show', $match) }}" class="rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm border border-gray-300 hover:bg-gray-50">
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
