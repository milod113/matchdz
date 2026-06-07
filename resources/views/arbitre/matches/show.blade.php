<x-arbitre.layout title="Match #{{ $match->id }}">
    <div class="mb-6">
        <a href="{{ route('arbitre.matches.index') }}" class="text-sm text-purple-600 hover:text-purple-500">← Retour aux matchs</a>
    </div>

    <div class="overflow-hidden bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-lg font-medium leading-6 text-gray-900">
                        {{ $match->equipeDomicile->nom_equipe }} vs {{ $match->equipeExterieur->nom_equipe }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">{{ $match->date_match->format('d/m/Y à H:i') }}</p>
                </div>
                <div class="flex gap-2">
                    @if($match->score_domicile === null && in_array($match->statut, ['pending', 'played']))
                        <a href="{{ route('arbitre.matches.submit-score-form', $match) }}" class="inline-flex items-center rounded-md bg-purple-600 px-3 py-2 text-sm font-medium text-white hover:bg-purple-700">
                            Saisir le score
                        </a>
                    @endif
                    @if($match->score_domicile !== null && !$match->valide_arbitre && in_array($match->statut, ['played', 'validated']))
                        <form method="POST" action="{{ route('arbitre.matches.validate', $match) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-medium text-white hover:bg-green-700">
                                Valider le match
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        <div class="border-t border-gray-200">
            <dl>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Équipe domicile</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        {{ $match->equipeDomicile->nom_equipe }}
                        <span class="text-gray-400 ml-2">(Capitaine: {{ $match->equipeDomicile->capitaine->name }})</span>
                    </dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Équipe extérieur</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        {{ $match->equipeExterieur->nom_equipe }}
                        <span class="text-gray-400 ml-2">(Capitaine: {{ $match->equipeExterieur->capitaine->name }})</span>
                    </dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Score</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        @if($match->score_domicile !== null)
                            <span class="text-2xl font-bold">{{ $match->score_domicile }} - {{ $match->score_exterieur }}</span>
                        @else
                            <span class="text-gray-400">Score non saisi</span>
                        @endif
                    </dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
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
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Validations</dt>
                    <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full {{ $match->valide_arbitre ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                                <span class="{{ $match->valide_arbitre ? 'text-green-700' : 'text-gray-500' }}">Arbitre (vous)</span>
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
            </dl>
        </div>
    </div>

    <div class="mt-8">
        <h4 class="text-lg font-medium text-gray-900 mb-4">Rapports d'arbitrage</h4>
        
        @if($match->rapport_arbitrage_complet)
            <div class="rounded-md bg-green-50 p-4 border-l-4 border-green-400">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">
                            Les deux rapports d'arbitrage ont été soumis.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach([$match->equipeDomicile, $match->equipeExterieur] as $team)
                @php
                    $report = $match->matchReports->firstWhere('team_id', $team->id);
                    $isDomicile = $team->id === $match->equipe_domicile_id;
                @endphp
                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h5 class="text-sm font-medium text-gray-900">
                                    {{ $isDomicile ? '🏠' : '✈️' }} {{ $team->nom_equipe }}
                                </h5>
                                <p class="mt-1 text-xs text-gray-500">{{ $isDomicile ? 'Domicile' : 'Extérieur' }}</p>
                            </div>
                            @if($report)
                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                    ✓ Soumis
                                </span>
                            @elseif(in_array($match->statut, ['played', 'validated', 'completed']))
                                <a href="{{ route('arbitre.matches.report-form', [$match, $team]) }}" class="inline-flex items-center rounded-md bg-purple-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-purple-700">
                                    Évaluer
                                </a>
                            @else
                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                                    En attente
                                </span>
                            @endif
                        </div>
                        @if($report)
                            <div class="mt-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-500">Note moyenne</span>
                                    <span class="text-lg font-bold
                                        @if($report->note_moyenne >= 4.5) text-green-600
                                        @elseif($report->note_moyenne >= 3.5) text-blue-600
                                        @elseif($report->note_moyenne >= 2.5) text-yellow-600
                                        @else text-red-600
                                        @endif">
                                        {{ number_format($report->note_moyenne, 2) }}/5
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Fair-play:</span>
                                        <span class="font-medium">{{ $report->fair_play }}/5</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Horaires:</span>
                                        <span class="font-medium">{{ $report->respect_horaires }}/5</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Langage:</span>
                                        <span class="font-medium">{{ $report->langage }}/5</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Agressivité:</span>
                                        <span class="font-medium">{{ $report->absence_agressivite }}/5</span>
                                    </div>
                                </div>
                                @if($report->commentaire)
                                    <div class="mt-2 text-xs text-gray-500 italic">
                                        "{{ $report->commentaire }}"
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-arbitre.layout>
