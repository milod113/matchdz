<x-admin.admin-layout title="Dashboard">
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                Tableau de bord
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Vue d'ensemble de la plateforme MatchDZ
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <x-admin.stat-card 
                title="Total Équipes" 
                :value="$stats['total_teams']" 
                icon="teams" 
                color="blue" 
            />
            <x-admin.stat-card 
                title="Matchs Actifs" 
                :value="$stats['active_matches']" 
                icon="matches" 
                color="green" 
            />
            <x-admin.stat-card 
                title="Matchs Validés" 
                :value="$stats['validated_matches']" 
                icon="validated" 
                color="indigo" 
            />
            <x-admin.stat-card 
                title="Litiges en cours" 
                :value="$stats['disputed_matches']" 
                icon="disputes" 
                color="red" 
            />
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <x-admin.stat-card 
                title="Total Arbitres" 
                :value="$stats['total_referees']" 
                icon="referees" 
                color="purple" 
            />
            <x-admin.stat-card 
                title="Total Utilisateurs" 
                :value="$stats['total_users']" 
                icon="chart-bar" 
                color="yellow" 
            />
            <x-admin.stat-card 
                title="Demandes en attente" 
                :value="$stats['pending_requests']" 
                icon="chart-bar" 
                color="blue" 
            />
            <x-admin.stat-card 
                title="Total Matchs" 
                :value="$stats['total_matches']" 
                icon="matches" 
                color="green" 
            />
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <x-admin.stat-card 
                title="Rapports d'arbitrage" 
                :value="$stats['total_reports']" 
                icon="chart-bar" 
                color="green" 
            />
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Réputation moyenne</h3>
                    <p class="mt-1 text-sm text-gray-500">Note moyenne de toutes les équipes</p>
                    <div class="mt-4">
                        <span class="text-3xl font-bold text-gray-900">{{ $stats['avg_reputation'] }}/5</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Matchs récents</h3>
                        <p class="mt-1 text-sm text-gray-500">Les 10 derniers matchs créés</p>
                    </div>
                    <a href="{{ route('admin.matches.index') }}" class="text-sm font-medium text-green-600 hover:text-green-500">
                        Voir tout →
                    </a>
                </div>
                <div class="border-t border-gray-200">
                    <ul role="list" class="divide-y divide-gray-200">
                        @forelse($recentMatches as $match)
                            <li class="px-4 py-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1 min-w-0">
                                        <p class="truncate text-sm font-medium text-gray-900">
                                            {{ $match->equipeDomicile->nom_equipe }} 
                                            <span class="text-gray-500">vs</span> 
                                            {{ $match->equipeExterieur->nom_equipe }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $match->date_match->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                    <div class="ml-4">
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
                                    </div>
                                </div>
                                @if($match->score_domicile !== null)
                                    <div class="mt-2 text-sm text-gray-600">
                                        Score: {{ $match->score_domicile }} - {{ $match->score_exterieur }}
                                        <span class="text-gray-400 ml-2">
                                            ({{ $match->validation_count }}/3 validations)
                                        </span>
                                    </div>
                                @endif
                            </li>
                        @empty
                            <li class="px-4 py-8 text-center text-sm text-gray-500">
                                Aucun match enregistré.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Équipes récentes</h3>
                        <p class="mt-1 text-sm text-gray-500">Les 5 dernières équipes inscrites</p>
                    </div>
                    <a href="{{ route('admin.teams.index') }}" class="text-sm font-medium text-green-600 hover:text-green-500">
                        Voir tout →
                    </a>
                </div>
                <div class="border-t border-gray-200">
                    <ul role="list" class="divide-y divide-gray-200">
                        @forelse($recentTeams as $team)
                            <li class="px-4 py-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1 min-w-0">
                                        <p class="truncate text-sm font-medium text-gray-900">
                                            {{ $team->nom_equipe }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $team->ville }} · {{ $team->capitaine->name }}
                                        </p>
                                    </div>
                                    <div class="ml-4 text-right">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $team->nombre_victoires }}V - {{ $team->nombre_defaites }}D
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Win rate: {{ $team->win_rate }}%
                                        </p>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="px-4 py-8 text-center text-sm text-gray-500">
                                Aucune équipe enregistrée.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        @if($disputedMatches->isNotEmpty())
            <div class="overflow-hidden bg-white shadow sm:rounded-lg border-l-4 border-red-500">
                <div class="px-4 py-5 sm:px-6 flex items-center justify-between bg-red-50">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-red-800">⚠️ Litiges à résoudre</h3>
                        <p class="mt-1 text-sm text-red-600">Matchs nécessitant une intervention administrative</p>
                    </div>
                    <a href="{{ route('admin.disputes.index') }}" class="text-sm font-medium text-red-700 hover:text-red-600">
                        Gérer les litiges →
                    </a>
                </div>
                <div class="border-t border-red-200">
                    <ul role="list" class="divide-y divide-red-100">
                        @foreach($disputedMatches as $match)
                            <li class="px-4 py-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1 min-w-0">
                                        <p class="truncate text-sm font-medium text-gray-900">
                                            {{ $match->equipeDomicile->nom_equipe }} 
                                            <span class="text-gray-500">vs</span> 
                                            {{ $match->equipeExterieur->nom_equipe }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            Score: {{ $match->score_domicile }} - {{ $match->score_exterieur }}
                                            · Validations: {{ $match->validation_count }}/3
                                        </p>
                                    </div>
                                    <div class="ml-4 flex space-x-2">
                                        <form method="POST" action="{{ route('admin.disputes.force-validate', $match) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center rounded-md bg-green-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-green-700">
                                                Forcer validation
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.disputes.cancel', $match) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700" onclick="return confirm('Êtes-vous sûr de vouloir annuler ce match ?')">
                                                Annuler
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @if($recentReports->isNotEmpty())
            <div class="overflow-hidden bg-white shadow sm:rounded-lg border-l-4 border-green-500">
                <div class="px-4 py-5 sm:px-6 flex items-center justify-between bg-green-50">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-green-800">📋 Derniers rapports d'arbitrage</h3>
                        <p class="mt-1 text-sm text-green-600">Évaluations récentes des équipes</p>
                    </div>
                    <a href="{{ route('admin.reports.index') }}" class="text-sm font-medium text-green-700 hover:text-green-600">
                        Voir tous les rapports →
                    </a>
                </div>
                <div class="border-t border-green-200">
                    <ul role="list" class="divide-y divide-green-100">
                        @foreach($recentReports as $report)
                            <li class="px-4 py-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1 min-w-0">
                                        <p class="truncate text-sm font-medium text-gray-900">
                                            {{ $report->team->nom_equipe }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            Match: {{ $report->match->equipeDomicile->nom_equipe ?? '?' }} vs {{ $report->match->equipeExterieur->nom_equipe ?? '?' }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            Arbitre: {{ $report->referee->name }} · {{ $report->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    <div class="ml-4">
                                        <a href="{{ route('admin.reports.show', $report) }}" class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium
                                            @if($report->note_moyenne >= 4.5) bg-green-100 text-green-800
                                            @elseif($report->note_moyenne >= 3.5) bg-blue-100 text-blue-800
                                            @elseif($report->note_moyenne >= 2.5) bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ number_format($report->note_moyenne, 2) }}/5
                                        </a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
</x-admin.admin-layout>
