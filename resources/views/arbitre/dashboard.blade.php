<x-arbitre.layout title="Dashboard Arbitre">
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                Bienvenue, {{ auth()->user()->name }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Voici un aperçu de vos activités d'arbitrage
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <dt class="truncate text-sm font-medium text-gray-500">Matchs à venir</dt>
                    <dd class="mt-1 text-3xl font-semibold tracking-tight text-purple-600">{{ $stats['upcoming'] }}</dd>
                </div>
            </div>
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <dt class="truncate text-sm font-medium text-gray-500">Rapports en attente</dt>
                    <dd class="mt-1 text-3xl font-semibold tracking-tight text-yellow-600">{{ $stats['pending_reports'] }}</dd>
                </div>
            </div>
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <dt class="truncate text-sm font-medium text-gray-500">Total matchs arbitrés</dt>
                    <dd class="mt-1 text-3xl font-semibold tracking-tight text-green-600">{{ $stats['total_arbitres'] }}</dd>
                </div>
            </div>
        </div>

        @if($stats['pending_reports'] > 0)
            <div class="rounded-md bg-yellow-50 p-4 border-l-4 border-yellow-400">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-yellow-800">
                            Vous avez {{ $stats['pending_reports'] }} rapport(s) d'arbitrage à soumettre.
                        </p>
                        <a href="{{ route('arbitre.matches.index', ['statut' => 'played']) }}" class="mt-2 text-sm font-medium text-yellow-700 hover:text-yellow-600">
                            Voir les matchs →
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Matchs à venir</h3>
                        <p class="mt-1 text-sm text-gray-500">Vos prochains matchs à arbitrer</p>
                    </div>
                    <a href="{{ route('arbitre.matches.index') }}" class="text-sm font-medium text-purple-600 hover:text-purple-500">
                        Voir tout →
                    </a>
                </div>
                <div class="border-t border-gray-200">
                    <ul role="list" class="divide-y divide-gray-200">
                        @forelse($upcomingMatches as $match)
                            <li class="px-4 py-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1 min-w-0">
                                        <p class="truncate text-sm font-medium text-gray-900">
                                            {{ $match->equipeDomicile->nom_equipe }} 
                                            <span class="text-gray-500">vs</span> 
                                            {{ $match->equipeExterieur->nom_equipe }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $match->date_match->format('d/m/Y à H:i') }}
                                        </p>
                                    </div>
                                    <div class="ml-4">
                                        <a href="{{ route('arbitre.matches.show', $match) }}" class="inline-flex items-center rounded-md bg-purple-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-purple-700">
                                            Détails
                                        </a>
                                    </div>
                                </div>
                                @if($match->score_domicile !== null)
                                    <div class="mt-2 text-sm text-gray-600">
                                        Score: <span class="font-bold">{{ $match->score_domicile }} - {{ $match->score_exterieur }}</span>
                                    </div>
                                @endif
                            </li>
                        @empty
                            <li class="px-4 py-8 text-center text-sm text-gray-500">
                                Aucun match à venir.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Matchs récents</h3>
                        <p class="mt-1 text-sm text-gray-500">Vos derniers matchs arbitrés</p>
                    </div>
                    <a href="{{ route('arbitre.history') }}" class="text-sm font-medium text-purple-600 hover:text-purple-500">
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
                                            {{ $match->date_match->format('d/m/Y à H:i') }}
                                        </p>
                                    </div>
                                    <div class="ml-4">
                                        @php
                                            $statusClasses = match($match->statut) {
                                                'validated' => 'bg-green-100 text-green-800',
                                                'completed' => 'bg-indigo-100 text-indigo-800',
                                                default => 'bg-gray-100 text-gray-800',
                                            };
                                            $statusLabels = ['validated' => 'Validé', 'completed' => 'Terminé'];
                                        @endphp
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusClasses }}">
                                            {{ $statusLabels[$match->statut] ?? $match->statut }}
                                        </span>
                                    </div>
                                </div>
                                @if($match->score_domicile !== null)
                                    <div class="mt-2 text-sm text-gray-600">
                                        Score: <span class="font-bold">{{ $match->score_domicile }} - {{ $match->score_exterieur }}</span>
                                    </div>
                                @endif
                            </li>
                        @empty
                            <li class="px-4 py-8 text-center text-sm text-gray-500">
                                Aucun match récent.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-arbitre.layout>
