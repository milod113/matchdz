<x-arbitre.layout title="Mes Matchs">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                Mes matchs
            </h2>
            <p class="mt-2 text-sm text-gray-700">Liste de tous les matchs qui vous sont assignés</p>
        </div>
    </div>

    <div class="mt-6">
        <form method="GET" action="{{ route('arbitre.matches.index') }}" class="flex gap-2">
            <select name="statut" class="rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm">
                <option value="">Tous les statuts</option>
                <option value="pending" {{ request('statut') === 'pending' ? 'selected' : '' }}>En attente</option>
                <option value="played" {{ request('statut') === 'played' ? 'selected' : '' }}>Joué</option>
                <option value="validated" {{ request('statut') === 'validated' ? 'selected' : '' }}>Validé</option>
                <option value="completed" {{ request('statut') === 'completed' ? 'selected' : '' }}>Terminé</option>
            </select>
            <button type="submit" class="inline-flex items-center rounded-md bg-purple-600 px-4 py-2 text-sm font-medium text-white hover:bg-purple-700">
                Filtrer
            </button>
            @if(request()->has('statut'))
                <a href="{{ route('arbitre.matches.index') }}" class="inline-flex items-center rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">
                    Réinitialiser
                </a>
            @endif
        </form>
    </div>

    <div class="mt-6 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Match</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Date</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Score</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Validations</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Rapports</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Statut</th>
                                <th class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($matches as $match)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-0">
                                        <div class="font-medium text-gray-900">{{ $match->equipeDomicile->nom_equipe }}</div>
                                        <div class="text-gray-500">vs {{ $match->equipeExterieur->nom_equipe }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $match->date_match->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        @if($match->score_domicile !== null)
                                            <span class="font-bold text-gray-900">{{ $match->score_domicile }} - {{ $match->score_exterieur }}</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <div class="flex items-center gap-1">
                                            <span class="text-gray-500">{{ $match->validation_count }}/3</span>
                                            <div class="flex gap-0.5">
                                                <span class="h-2 w-2 rounded-full {{ $match->valide_arbitre ? 'bg-green-500' : 'bg-gray-300' }}" title="Arbitre"></span>
                                                <span class="h-2 w-2 rounded-full {{ $match->valide_capitaine_domicile ? 'bg-green-500' : 'bg-gray-300' }}" title="Cap. domicile"></span>
                                                <span class="h-2 w-2 rounded-full {{ $match->valide_capitaine_exterieur ? 'bg-green-500' : 'bg-gray-300' }}" title="Cap. extérieur"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        @if($match->rapport_arbitrage_complet)
                                            <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">
                                                ✓ Complet
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-medium text-yellow-800">
                                                {{ $match->matchReports->count() }}/2
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        @php
                                            $statusClasses = match($match->statut) {
                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                'played' => 'bg-blue-100 text-blue-800',
                                                'validated' => 'bg-green-100 text-green-800',
                                                'completed' => 'bg-indigo-100 text-indigo-800',
                                                'disputed' => 'bg-red-100 text-red-800',
                                                default => 'bg-gray-100 text-gray-800',
                                            };
                                            $statusLabels = [
                                                'pending' => 'En attente',
                                                'played' => 'Joué',
                                                'validated' => 'Validé',
                                                'completed' => 'Terminé',
                                                'disputed' => 'Litige',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusClasses }}">
                                            {{ $statusLabels[$match->statut] ?? $match->statut }}
                                        </span>
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                        <a href="{{ route('arbitre.matches.show', $match) }}" class="text-purple-600 hover:text-purple-900">Voir</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-3 py-8 text-center text-sm text-gray-500">
                                        Aucun match trouvé.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if($matches->hasPages())
        <div class="mt-6">
            {{ $matches->withQueryString()->links() }}
        </div>
    @endif
</x-arbitre.layout>
