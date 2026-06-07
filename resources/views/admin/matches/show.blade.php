<x-admin.admin-layout title="Match #{{ $match->id }}">
    <div class="mb-6">
        <a href="{{ route('admin.matches.index') }}" class="text-sm text-green-600 hover:text-green-500">← Retour aux matchs</a>
    </div>

    <div class="overflow-hidden bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">
                    {{ $match->equipeDomicile->nom_equipe }} vs {{ $match->equipeExterieur->nom_equipe }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">{{ $match->date_match->format('d/m/Y à H:i') }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.matches.edit', $match) }}" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Éditer
                </a>
                @if($match->statut !== 'disputed')
                    <form method="POST" action="{{ route('admin.disputes.mark-as-disputed', $match) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-md bg-yellow-600 px-3 py-2 text-sm font-medium text-white hover:bg-yellow-700">
                            Marquer en litige
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.disputes.force-validate', $match) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-medium text-white hover:bg-green-700">
                            Forcer validation
                        </button>
                    </form>
                @endif
                <form method="POST" action="{{ route('admin.matches.destroy', $match) }}" onsubmit="return confirm('Supprimer ce match ?')">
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
                    <dt class="text-sm font-medium text-gray-500">Équipe domicile</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        <a href="{{ route('admin.teams.show', $match->equipeDomicile) }}" class="text-green-600 hover:text-green-500">
                            {{ $match->equipeDomicile->nom_equipe }}
                        </a>
                        <span class="text-gray-400 ml-2">(Capitaine: {{ $match->equipeDomicile->capitaine->name }})</span>
                    </dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Équipe extérieur</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        <a href="{{ route('admin.teams.show', $match->equipeExterieur) }}" class="text-green-600 hover:text-green-500">
                            {{ $match->equipeExterieur->nom_equipe }}
                        </a>
                        <span class="text-gray-400 ml-2">(Capitaine: {{ $match->equipeExterieur->capitaine->name }})</span>
                    </dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Arbitre</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        {{ $match->arbitre->name ?? 'Non assigné' }}
                    </dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Score</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        @if($match->score_domicile !== null)
                            <span class="text-2xl font-bold">{{ $match->score_domicile }} - {{ $match->score_exterieur }}</span>
                        @else
                            <span class="text-gray-400">Score non saisi</span>
                        @endif
                    </dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Statut</dt>
                    <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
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
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusClasses }}">
                            {{ $statusLabels[$match->statut] ?? $match->statut }}
                        </span>
                    </dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Validations</dt>
                    <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full {{ $match->valide_arbitre ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                                <span class="{{ $match->valide_arbitre ? 'text-green-700' : 'text-gray-500' }}">Arbitre</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full {{ $match->valide_capitaine_domicile ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                                <span class="{{ $match->valide_capitaine_domicile ? 'text-green-700' : 'text-gray-500' }}">Capitaine {{ $match->equipeDomicile->nom_equipe }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full {{ $match->valide_capitaine_exterieur ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                                <span class="{{ $match->valide_capitaine_exterieur ? 'text-green-700' : 'text-gray-500' }}">Capitaine {{ $match->equipeExterieur->nom_equipe }}</span>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-400">{{ $match->validation_count }}/3 validations</p>
                    </dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Rapports d'arbitrage</dt>
                    <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
                        @if($match->rapport_arbitrage_complet)
                            <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                ✓ Complet
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">
                                {{ $match->matchReports->count() }}/2 rapports soumis
                            </span>
                        @endif
                        @if($match->matchReports->isNotEmpty())
                            <div class="mt-2 space-y-1">
                                @foreach($match->matchReports as $report)
                                    <a href="{{ route('admin.reports.show', $report) }}" class="block text-sm text-green-600 hover:text-green-500">
                                        → Voir rapport {{ $report->team->nom_equipe }} ({{ number_format($report->note_moyenne, 2) }}/5)
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</x-admin.admin-layout>
