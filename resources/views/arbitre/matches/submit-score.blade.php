<x-arbitre.layout title="Saisir le score">
    <div class="mb-6">
        <a href="{{ route('arbitre.matches.show', $match) }}" class="text-sm text-purple-600 hover:text-purple-500">← Retour au match</a>
    </div>

    <div class="max-w-md mx-auto">
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">
                    Saisie du score
                </h3>
                <p class="text-sm text-gray-500 mb-6">
                    {{ $match->equipeDomicile->nom_equipe }} vs {{ $match->equipeExterieur->nom_equipe }}
                </p>

                <form method="POST" action="{{ route('arbitre.matches.submit-score', $match) }}">
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <label for="score_domicile" class="block text-sm font-medium text-gray-700">
                                Score {{ $match->equipeDomicile->nom_equipe }} (Domicile)
                            </label>
                            <input type="number" name="score_domicile" id="score_domicile" min="0" value="{{ old('score_domicile', 0) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm text-center text-2xl font-bold"
                                   required>
                            @error('score_domicile')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="text-center text-2xl font-bold text-gray-400">-</div>

                        <div>
                            <label for="score_exterieur" class="block text-sm font-medium text-gray-700">
                                Score {{ $match->equipeExterieur->nom_equipe }} (Extérieur)
                            </label>
                            <input type="number" name="score_exterieur" id="score_exterieur" min="0" value="{{ old('score_exterieur', 0) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm text-center text-2xl font-bold"
                                   required>
                            @error('score_exterieur')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <a href="{{ route('arbitre.matches.show', $match) }}" class="rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm border border-gray-300 hover:bg-gray-50">
                            Annuler
                        </a>
                        <button type="submit" class="rounded-md bg-purple-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-purple-700">
                            Soumettre le score
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-arbitre.layout>
