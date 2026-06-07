<x-admin.admin-layout title="Arbitre - {{ $referee->user->name }}">
    <div class="mb-6">
        <a href="{{ route('admin.referees.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-green-600 hover:text-green-700 transition-colors">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour à la liste des arbitres
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Main Profile Card - Left Column (spans 2) -->
        <div class="lg:col-span-2">
            <div class="overflow-hidden bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl">
                <!-- Header with gradient background -->
                <div class="relative bg-gradient-to-r from-green-700 to-green-800 px-6 py-8 sm:px-8">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                        <div class="flex items-center gap-4">
                            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white/20 backdrop-blur-sm text-white font-bold text-2xl shadow-lg">
                                {{ strtoupper(substr($referee->user->name, 0, 2)) }}
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-white">{{ $referee->user->name }}</h1>
                                <div class="mt-1 flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-white/20 px-2.5 py-0.5 text-xs font-medium text-white backdrop-blur-sm">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $referee->user->email }}
                                    </span>
                                    @if($referee->disponible)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-green-500 px-2.5 py-0.5 text-xs font-medium text-white shadow-sm">
                                            <span class="relative flex h-2 w-2">
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                                                <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                                            </span>
                                            Disponible
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-red-500/80 px-2.5 py-0.5 text-xs font-medium text-white">
                                            <span class="h-2 w-2 rounded-full bg-white"></span>
                                            Indisponible
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('admin.referees.toggle-availability', $referee) }}" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-2 rounded-lg {{ $referee->disponible ? 'bg-orange-500 hover:bg-orange-600' : 'bg-green-500 hover:bg-green-600' }} px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200">
                                    @if($referee->disponible)
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                        </svg>
                                        Marquer indisponible
                                    @else
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Marquer disponible
                                    @endif
                                </button>
                            </form>
                            <a href="{{ route('admin.referees.edit', $referee) }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition-all duration-200">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Éditer
                            </a>
                            <form method="POST" action="{{ route('admin.referees.destroy', $referee) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet arbitre ? Cette action est irréversible.')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition-all duration-200">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Information Grid -->
                <div class="px-6 py-6 sm:px-8">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Licence Info -->
                        <div class="rounded-lg bg-gray-50 p-4">
                            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-4 0h4"/>
                                </svg>
                                Licence
                            </div>
                            <p class="text-lg font-semibold text-gray-900 font-mono">{{ $referee->numero_licence }}</p>
                        </div>

                        <!-- Level Info -->
                        <div class="rounded-lg bg-gray-50 p-4">
                            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                Niveau
                            </div>
                            <p class="text-lg font-semibold text-gray-900">{{ $referee->niveau ?? 'Non renseigné' }}</p>
                        </div>

                        <!-- Phone Info -->
                        <div class="rounded-lg bg-gray-50 p-4">
                            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                Téléphone
                            </div>
                            <p class="text-lg font-semibold text-gray-900">{{ $referee->user->phone ?? 'Non renseigné' }}</p>
                        </div>

                        <!-- Matches Count -->
                        <div class="rounded-lg bg-gradient-to-br from-green-50 to-emerald-50 p-4 border border-green-100">
                            <div class="flex items-center gap-2 text-sm text-green-700 mb-2">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Matchs arbitrés
                            </div>
                            <p class="text-3xl font-bold text-green-700">{{ $referee->nombre_matchs_arbitres }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Stats Card -->
        <div class="space-y-6">
            <!-- Quick Stats -->
            <div class="overflow-hidden bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-900">Statistiques</h3>
                </div>
                <div class="px-6 py-5 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Membre depuis</span>
                        <span class="text-sm font-medium text-gray-900">{{ $referee->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Dernière mise à jour</span>
                        <span class="text-sm font-medium text-gray-900">{{ $referee->updated_at->diffForHumans() }}</span>
                    </div>
                    <div class="pt-3 border-t border-gray-100">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Moyenne de matchs</span>
                            <span class="text-lg font-bold text-green-600">
                                {{ $referee->created_at->diffInDays(now()) > 0 ? round($referee->nombre_matchs_arbitres / max(1, $referee->created_at->diffInMonths(now())), 1) : $referee->nombre_matchs_arbitres }}/mois
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Info Card -->
            <div class="overflow-hidden bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-900">Informations</h3>
                </div>
                <div class="px-6 py-5">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <div class="rounded-full bg-blue-50 p-2">
                                <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600">
                                Cet arbitre a officié lors de <strong class="text-gray-900">{{ $referee->nombre_matchs_arbitres }}</strong> matchs.
                                @if($referee->disponible)
                                    Il est actuellement <span class="text-green-600 font-medium">disponible</span> pour arbitrer de nouveaux matchs.
                                @else
                                    Il est actuellement <span class="text-orange-600 font-medium">indisponible</span>.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Matches Section -->
    <div class="mt-8">
        <div class="sm:flex sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Derniers matchs arbitrés</h2>
                <p class="mt-1 text-sm text-gray-500">Historique des dernières rencontres officiées par cet arbitre</p>
            </div>
            @if($arbitratedMatches->count() > 0)
                <div class="mt-3 sm:mt-0">
                    <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                    </span>
                </div>
            @endif
        </div>

        <div class="mt-4 overflow-hidden bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl">
            <div class="flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Match</th>
                                    <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Date</th>
                                    <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Score</th>
                                    <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Statut</th>
                                    <th class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                        <span class="sr-only">Actions</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse($arbitratedMatches as $match)
                                    <tr class="hover:bg-gray-50/50 transition-colors group">
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-0">
                                            <a href="{{ route('admin.matches.show', $match) }}" class="font-medium text-gray-900 hover:text-green-600 transition-colors">
                                                {{ $match->equipeDomicile->nom_equipe }}
                                                <span class="text-gray-400">vs</span>
                                                {{ $match->equipeExterieur->nom_equipe }}
                                            </a>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            <div class="flex items-center gap-1">
                                                <svg class="h-3.5 w-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                {{ $match->date_match->format('d/m/Y') }}
                                            </div>
                                            <div class="text-xs text-gray-400 mt-0.5">{{ $match->date_match->format('H:i') }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            @if($match->score_domicile !== null)
                                                <span class="inline-flex items-center gap-2 rounded-md bg-gray-100 px-2.5 py-1 text-sm font-semibold text-gray-700">
                                                    {{ $match->score_domicile }} - {{ $match->score_exterieur }}
                                                </span>
                                            @else
                                                <span class="text-gray-400 text-xs">Non renseigné</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            @php
                                                $statusConfig = [
                                                    'pending' => ['bg-yellow-100', 'text-yellow-800', 'En attente', 'M-06'],
                                                    'played' => ['bg-blue-100', 'text-blue-800', 'Joué', 'M-15'],
                                                    'validated' => ['bg-green-100', 'text-green-800', 'Validé', 'M-09'],
                                                    'disputed' => ['bg-red-100', 'text-red-800', 'Litige', 'M-12'],
                                                ];
                                                $config = $statusConfig[$match->statut] ?? ['bg-gray-100', 'text-gray-800', $match->statut, 'M-13'];
                                            @endphp
                                            <span class="inline-flex items-center gap-1.5 rounded-full {{ $config[0] }} px-2.5 py-1 text-xs font-medium {{ $config[1] }}">
                                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $config[3] }}"/>
                                                </svg>
                                                {{ $config[2] }}
                                            </span>
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                            <a href="{{ route('admin.matches.show', $match) }}" class="text-gray-400 hover:text-green-600 transition-colors">
                                                Voir détails
                                                <span class="sr-only">, match</span>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-3 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center gap-3">
                                                <div class="rounded-full bg-gray-100 p-3">
                                                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Aucun match arbitré</p>
                                                    <p class="text-sm text-gray-500 mt-1">Cet arbitre n'a encore officié aucun match</p>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @if(method_exists($arbitratedMatches, 'links') && $arbitratedMatches->hasPages())
                <div class="border-t border-gray-200 bg-gray-50/40 px-4 py-4 sm:px-6">
                    {{ $arbitratedMatches->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin.admin-layout>