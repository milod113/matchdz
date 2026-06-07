<x-admin.admin-layout title="Équipe - {{ $team->nom_equipe }}">
    <div class="mb-6">
        <a href="{{ route('admin.teams.index') }}" class="text-sm text-green-600 hover:text-green-500">← Retour aux équipes</a>
    </div>

    <div class="overflow-hidden bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">{{ $team->nom_equipe }}</h3>
                <p class="mt-1 text-sm text-gray-500">{{ $team->ville }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.teams.edit', $team) }}" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Éditer
                </a>
                <form method="POST" action="{{ route('admin.teams.destroy', $team) }}" onsubmit="return confirm('Supprimer cette équipe ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
        <div class="border-t border-gray-200">
            <dl>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Capitaine</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $team->capitaine->name }}</dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Ville</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $team->ville }}</dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Adresse</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $team->adresse ?? 'Non renseignée' }}</dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Statistiques</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        <span class="text-green-600 font-medium">{{ $team->nombre_victoires }} victoires</span> · 
                        <span class="text-red-600 font-medium">{{ $team->nombre_defaites }} défaites</span> · 
                        <span class="text-gray-600">Win rate: {{ $team->win_rate }}%</span>
                    </dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Réputation</dt>
                    <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
                        @if($team->hasReputation())
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium
                                @if($team->reputation_score >= 4.5) bg-green-100 text-green-800
                                @elseif($team->reputation_score >= 3.5) bg-blue-100 text-blue-800
                                @elseif($team->reputation_score >= 2.5) bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ number_format($team->reputation_score, 2) }}/5 - {{ $team->reputation_level }}
                            </span>
                            <span class="ml-2 text-gray-500">({{ $team->reputation_count }} rapports)</span>
                        @else
                            <span class="text-gray-400">Non évaluée</span>
                        @endif
                    </dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Inscrite le</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $team->created_at->format('d/m/Y à H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="mt-8">
        <h4 class="text-lg font-medium text-gray-900 mb-4">Matchs de l'équipe</h4>
        <div class="bg-white shadow sm:rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-300">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Adversaire</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Date</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Score</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Statut</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Arbitre</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($team->homeMatches->merge($team->awayMatches)->sortByDesc('date_match') as $match)
                        <tr>
                            <td class="px-4 py-3 text-sm">
                                @php
                                    $adversaire = $match->equipe_domicile_id === $team->id 
                                        ? $match->equipeExterieur->nom_equipe 
                                        : $match->equipeDomicile->nom_equipe;
                                    $isDomicile = $match->equipe_domicile_id === $team->id;
                                @endphp
                                <span class="{{ $isDomicile ? 'text-blue-600' : 'text-gray-600' }}">{{ $isDomicile ? '🏠' : '✈️' }}</span>
                                {{ $adversaire }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $match->date_match->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if($match->score_domicile !== null)
                                    {{ $match->score_domicile }} - {{ $match->score_exterieur }}
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @php
                                    $statusClasses = match($match->statut) {
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'played' => 'bg-blue-100 text-blue-800',
                                        'validated' => 'bg-green-100 text-green-800',
                                        'completed' => 'bg-indigo-100 text-indigo-800',
                                        'disputed' => 'bg-red-100 text-red-800',
                                        default => 'bg-gray-100 text-gray-800',
                                    };
                                    $statusLabels = ['pending' => 'En attente', 'played' => 'Joué', 'validated' => 'Validé', 'completed' => 'Terminé', 'disputed' => 'Litige'];
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $statusClasses }}">
                                    {{ $statusLabels[$match->statut] ?? $match->statut }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $match->arbitre->name ?? 'Non assigné' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Aucun match pour cette équipe.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin.admin-layout>
