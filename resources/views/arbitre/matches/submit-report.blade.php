<x-arbitre.layout title="Rapport d'arbitrage">
    <div class="mb-6">
        <a href="{{ route('arbitre.matches.show', $match) }}" class="text-sm text-purple-600 hover:text-purple-500">← Retour au match</a>
    </div>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-2">
                    Rapport d'évaluation
                </h3>
                <p class="text-sm text-gray-500 mb-6">
                    Évaluation de l'équipe <strong>{{ $team->nom_equipe }}</strong> pour le match 
                    {{ $match->equipeDomicile->nom_equipe }} vs {{ $match->equipeExterieur->nom_equipe }}
                </p>

                <form method="POST" action="{{ route('arbitre.matches.submit-report', $match) }}">
                    @csrf
                    <input type="hidden" name="team_id" value="{{ $team->id }}">

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Fair-play <span class="text-red-500">*</span>
                            </label>
                            <p class="text-xs text-gray-500 mb-2">Respect des règles, esprit sportif</p>
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="fair_play" value="{{ $i }}" class="peer sr-only" {{ old('fair_play') == $i ? 'checked' : '' }} required>
                                        <div class="flex items-center justify-center rounded-md border-2 border-gray-300 py-3 px-2 peer-checked:border-purple-600 peer-checked:bg-purple-50 hover:bg-gray-50">
                                            <span class="text-lg font-bold">{{ $i }}</span>
                                        </div>
                                    </label>
                                @endfor
                            </div>
                            @error('fair_play')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Respect des horaires <span class="text-red-500">*</span>
                            </label>
                            <p class="text-xs text-gray-500 mb-2">Ponctualité, respect du temps de jeu</p>
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="respect_horaires" value="{{ $i }}" class="peer sr-only" {{ old('respect_horaires') == $i ? 'checked' : '' }} required>
                                        <div class="flex items-center justify-center rounded-md border-2 border-gray-300 py-3 px-2 peer-checked:border-purple-600 peer-checked:bg-purple-50 hover:bg-gray-50">
                                            <span class="text-lg font-bold">{{ $i }}</span>
                                        </div>
                                    </label>
                                @endfor
                            </div>
                            @error('respect_horaires')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Langage <span class="text-red-500">*</span>
                            </label>
                            <p class="text-xs text-gray-500 mb-2">Langage utilisé sur le terrain</p>
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="langage" value="{{ $i }}" class="peer sr-only" {{ old('langage') == $i ? 'checked' : '' }} required>
                                        <div class="flex items-center justify-center rounded-md border-2 border-gray-300 py-3 px-2 peer-checked:border-purple-600 peer-checked:bg-purple-50 hover:bg-gray-50">
                                            <span class="text-lg font-bold">{{ $i }}</span>
                                        </div>
                                    </label>
                                @endfor
                            </div>
                            @error('langage')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Absence d'agressivité <span class="text-red-500">*</span>
                            </label>
                            <p class="text-xs text-gray-500 mb-2">Comportement non agressif envers les autres joueurs et l'arbitre</p>
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="absence_agressivite" value="{{ $i }}" class="peer sr-only" {{ old('absence_agressivite') == $i ? 'checked' : '' }} required>
                                        <div class="flex items-center justify-center rounded-md border-2 border-gray-300 py-3 px-2 peer-checked:border-purple-600 peer-checked:bg-purple-50 hover:bg-gray-50">
                                            <span class="text-lg font-bold">{{ $i }}</span>
                                        </div>
                                    </label>
                                @endfor
                            </div>
                            @error('absence_agressivite')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="commentaire" class="block text-sm font-medium text-gray-700">
                                Commentaire (optionnel)
                            </label>
                            <textarea name="commentaire" id="commentaire" rows="4" 
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
                                      placeholder="Observations supplémentaires...">{{ old('commentaire') }}</textarea>
                            @error('commentaire')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <a href="{{ route('arbitre.matches.show', $match) }}" class="rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm border border-gray-300 hover:bg-gray-50">
                            Annuler
                        </a>
                        <button type="submit" class="rounded-md bg-purple-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-purple-700">
                            Soumettre le rapport
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-arbitre.layout>
