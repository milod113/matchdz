<x-admin.admin-layout title="Arbitres">
    <div class="sm:flex sm:items-center sm:justify-between">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Arbitres</h1>
            <p class="mt-2 text-sm text-gray-600">Gestion des arbitres de la plateforme</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="" class="inline-flex items-center gap-x-2 rounded-md bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-green-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 transition-colors">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nouvel arbitre
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-4">
        <div class="bg-white overflow-hidden rounded-lg shadow-sm border border-gray-100">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg bg-green-50 p-3">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total arbitres</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $referees->total() }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white overflow-hidden rounded-lg shadow-sm border border-gray-100">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg bg-green-50 p-3">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Disponibles</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $referees->where('disponible', true)->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white overflow-hidden rounded-lg shadow-sm border border-gray-100">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg bg-blue-50 p-3">
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Matchs arbitrés</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $referees->sum('nombre_matchs_arbitres') }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white overflow-hidden rounded-lg shadow-sm border border-gray-100">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 rounded-lg bg-purple-50 p-3">
                        <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Niveaux distincts</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $referees->pluck('niveau')->filter()->unique()->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl">
        <!-- Filter Bar - Enhanced -->
        <div class="border-b border-gray-200 bg-gray-50/40 px-4 py-4 sm:px-6">
            <form method="GET" action="{{ route('admin.referees.index') }}" class="flex flex-col gap-4 sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Recherche</label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Nom, email ou numéro de licence..." 
                               class="block w-full rounded-md border-0 py-2.5 pl-10 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-green-600 sm:text-sm sm:leading-6">
                    </div>
                </div>
                <div class="sm:w-56">
                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Disponibilité</label>
                    <select name="disponible" class="block w-full rounded-md border-0 py-2.5 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-green-600 sm:text-sm sm:leading-6">
                        <option value="">Tous les arbitres</option>
                        <option value="1" {{ request('disponible') === '1' ? 'selected' : '' }}>Disponible</option>
                        <option value="0" {{ request('disponible') === '0' ? 'selected' : '' }}>Indisponible</option>
                    </select>
                </div>
                <div class="sm:w-56">
                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Niveau</label>
                    <select name="niveau" class="block w-full rounded-md border-0 py-2.5 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-green-600 sm:text-sm sm:leading-6">
                        <option value="">Tous niveaux</option>
                        <option value="National" {{ request('niveau') === 'National' ? 'selected' : '' }}>National</option>
                        <option value="Régional" {{ request('niveau') === 'Régional' ? 'selected' : '' }}>Régional</option>
                        <option value="Départemental" {{ request('niveau') === 'Départemental' ? 'selected' : '' }}>Départemental</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center rounded-md bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-green-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 transition-colors">
                        Filtrer
                    </button>
                    @if(request()->hasAny(['search', 'disponible', 'niveau']))
                        <a href="{{ route('admin.referees.index') }}" class="inline-flex items-center rounded-md bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition-colors">
                            Réinitialiser
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table - Enhanced with better styling -->
        <div class="flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">
                                    <div class="flex items-center gap-1">
                                        Arbitre
                                        <svg class="h-3 w-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6"/>
                                        </svg>
                                    </div>
                                </th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Contact</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Licence</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Niveau</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Matchs</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Statut</th>
                                <th class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($referees as $referee)
                                <tr class="hover:bg-gray-50/50 transition-colors group">
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 sm:pl-0">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-green-100 to-green-200 text-green-700 font-semibold text-sm">
                                                {{ strtoupper(substr($referee->user->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $referee->user->name }}</div>
                                                <div class="text-xs text-gray-400">ID: {{ $referee->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4">
                                        <div class="text-sm text-gray-600">{{ $referee->user->email }}</div>
                                        @if($referee->user->phone)
                                            <div class="text-xs text-gray-400">{{ $referee->user->phone }}</div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4">
                                        <div class="text-sm font-mono text-gray-600">{{ $referee->numero_licence }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4">
                                        @if($referee->niveau)
                                            <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-600/20">
                                                {{ $referee->niveau }}
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-sm font-semibold text-gray-900">{{ $referee->nombre_matchs_arbitres }}</span>
                                            <span class="text-xs text-gray-400">matchs</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4">
                                        @if($referee->disponible)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                                                Disponible
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                                Indisponible
                                            </span>
                                        @endif
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                        <div class="flex justify-end gap-3">
                                            <a href="{{ route('admin.referees.show', $referee) }}" class="text-gray-500 hover:text-green-600 transition-colors" title="Voir">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('admin.referees.edit', $referee) }}" class="text-gray-500 hover:text-blue-600 transition-colors" title="Éditer">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                            <form method="POST" action="{{ route('admin.referees.destroy', $referee) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet arbitre ? Cette action est irréversible.')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-500 hover:text-red-600 transition-colors" title="Supprimer">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-3 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center gap-3">
                                            <div class="rounded-full bg-gray-100 p-3">
                                                <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">Aucun arbitre trouvé</p>
                                                <p class="text-sm text-gray-500 mt-1">Essayez de modifier vos critères de recherche</p>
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

        <!-- Pagination - Enhanced -->
        <div class="border-t border-gray-200 bg-gray-50/40 px-4 py-4 sm:px-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="text-sm text-gray-500">
                    Affichage de <span class="font-medium text-gray-700">{{ $referees->firstItem() ?? 0 }}</span> à 
                    <span class="font-medium text-gray-700">{{ $referees->lastItem() ?? 0 }}</span> sur 
                    <span class="font-medium text-gray-700">{{ $referees->total() }}</span> arbitres
                </div>
                <div>
                    {{ $referees->links() }}
                </div>
            </div>
        </div>
    </div>
</x-admin.admin-layout>