<x-admin.admin-layout title="Litiges">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-semibold text-gray-900">Litiges</h1>
            <p class="mt-2 text-sm text-gray-700">Matchs nécessitant une intervention administrative</p>
        </div>
    </div>

    <div class="mt-6 bg-white shadow sm:rounded-lg">
        <div class="mt-4 flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead>
                            <tr>
                                <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">#</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Match</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Date</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Score</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Arbitre</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Validations</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Dernière MAJ</th>
                                <th class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($disputedMatches as $match)
                                <tr class="bg-red-50">
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-900 sm:pl-0">
                                        #{{ $match->id }}
                                    </td>
                                    <td class="py-4 px-3 text-sm">
                                        <div class="font-medium text-gray-900">{{ $match->equipeDomicile->nom_equipe }}</div>
                                        <div class="text-gray-500">vs {{ $match->equipeExterieur->nom_equipe }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $match->date_match->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-gray-900">
                                        @if($match->score_domicile !== null)
                                            {{ $match->score_domicile }} - {{ $match->score_exterieur }}
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $match->arbitre->name ?? 'Non assigné' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <div class="flex items-center gap-1">
                                            <span class="font-medium text-yellow-600">{{ $match->validation_count }}/3</span>
                                            <div class="flex gap-0.5">
                                                <span class="h-2 w-2 rounded-full {{ $match->valide_arbitre ? 'bg-green-500' : 'bg-gray-300' }}" title="Arbitre"></span>
                                                <span class="h-2 w-2 rounded-full {{ $match->valide_capitaine_domicile ? 'bg-green-500' : 'bg-gray-300' }}" title="Cap. domicile"></span>
                                                <span class="h-2 w-2 rounded-full {{ $match->valide_capitaine_exterieur ? 'bg-green-500' : 'bg-gray-300' }}" title="Cap. extérieur"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $match->updated_at->diffForHumans() }}
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.disputes.show', $match) }}" class="text-green-600 hover:text-green-900">Détails</a>
                                            <form method="POST" action="{{ route('admin.disputes.force-validate', $match) }}">
                                                @csrf
                                                <button type="submit" class="text-blue-600 hover:text-blue-900">Forcer validation</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.disputes.cancel', $match) }}" onsubmit="return confirm('Annuler ce match ?')">
                                                @csrf
                                                <button type="submit" class="text-red-600 hover:text-red-900">Annuler</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-3 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun litige</h3>
                                        <p class="mt-1 text-sm text-gray-500">Tous les matchs sont en ordre.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="px-4 py-3 sm:px-6">
            {{ $disputedMatches->links() }}
        </div>
    </div>
</x-admin.admin-layout>
