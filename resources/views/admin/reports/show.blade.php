<x-admin.admin-layout title="Rapport #{{ $report->id }}">
    <div class="mb-6">
        <a href="{{ route('admin.reports.index') }}" class="text-sm text-green-600 hover:text-green-500">← Retour aux rapports</a>
    </div>

    <div class="overflow-hidden bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">
                    Rapport pour {{ $report->team->nom_equipe }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Match: {{ $report->match->equipeDomicile->nom_equipe ?? '?' }} vs {{ $report->match->equipeExterieur->nom_equipe ?? '?' }}
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.matches.show', $report->match) }}" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Voir le match
                </a>
                <a href="{{ route('admin.teams.show', $report->team) }}" class="inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-medium text-white hover:bg-green-700">
                    Voir l'équipe
                </a>
            </div>
        </div>
        <div class="border-t border-gray-200">
            <dl>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Note moyenne</dt>
                    <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-lg font-bold
                            @if($report->note_moyenne >= 4.5) bg-green-100 text-green-800
                            @elseif($report->note_moyenne >= 3.5) bg-blue-100 text-blue-800
                            @elseif($report->note_moyenne >= 2.5) bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ number_format($report->note_moyenne, 2) }}/5 - {{ $report->rating_level }}
                        </span>
                    </dd>
                </div>

                <div class="bg-white px-4 py-5 sm:px-6">
                    <dt class="text-sm font-medium text-gray-900 mb-4">Détail des notes</dt>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-500">Fair-play</span>
                                <span class="text-2xl font-bold text-gray-900">{{ $report->fair_play }}/5</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ ($report->fair_play / 5) * 100 }}%"></div>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-500">Respect des horaires</span>
                                <span class="text-2xl font-bold text-gray-900">{{ $report->respect_horaires }}/5</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($report->respect_horaires / 5) * 100 }}%"></div>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-500">Langage</span>
                                <span class="text-2xl font-bold text-gray-900">{{ $report->langage }}/5</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-purple-600 h-2 rounded-full" style="width: {{ ($report->langage / 5) * 100 }}%"></div>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-500">Absence d'agressivité</span>
                                <span class="text-2xl font-bold text-gray-900">{{ $report->absence_agressivite }}/5</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-orange-600 h-2 rounded-full" style="width: {{ ($report->absence_agressivite / 5) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Arbitre</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        {{ $report->referee->name }}
                        <span class="text-gray-400 ml-2">({{ $report->referee->email }})</span>
                    </dd>
                </div>

                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Date du rapport</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        {{ $report->created_at->format('d/m/Y à H:i') }}
                    </dd>
                </div>

                @if($report->commentaire)
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Commentaire</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                            {{ $report->commentaire }}
                        </dd>
                    </div>
                @endif

                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Réputation actuelle de l'équipe</dt>
                    <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium
                            @if($report->team->reputation_score >= 4.5) bg-green-100 text-green-800
                            @elseif($report->team->reputation_score >= 3.5) bg-blue-100 text-blue-800
                            @elseif($report->team->reputation_score >= 2.5) bg-yellow-100 text-yellow-800
                            @elseif($report->team->reputation_score > 0) bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ number_format($report->team->reputation_score, 2) }}/5 ({{ $report->team->reputation_count }} rapports)
                        </span>
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</x-admin.admin-layout>
