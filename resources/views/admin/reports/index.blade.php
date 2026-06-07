<x-admin.admin-layout title="Rapports d'arbitrage">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-900">Rapports d'arbitrage</h2>
        <div class="flex gap-4">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Rechercher une équipe..." 
                       class="rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                <button type="submit" class="inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-medium text-white hover:bg-green-700">
                    Rechercher
                </button>
            </form>
        </div>
    </div>

    <div class="overflow-hidden bg-white shadow sm:rounded-md">
        <ul role="list" class="divide-y divide-gray-200">
            @forelse($reports as $report)
                <li>
                    <a href="{{ route('admin.reports.show', $report) }}" class="block hover:bg-gray-50">
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center">
                                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="truncate text-sm font-medium text-green-600">
                                            {{ $report->team->nom_equipe }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            Match: {{ $report->match->equipeDomicile->nom_equipe ?? '?' }} vs {{ $report->match->equipeExterieur->nom_equipe ?? '?' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="ml-2 flex flex-shrink-0">
                                    <p class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium
                                        @if($report->note_moyenne >= 4.5) bg-green-100 text-green-800
                                        @elseif($report->note_moyenne >= 3.5) bg-blue-100 text-blue-800
                                        @elseif($report->note_moyenne >= 2.5) bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ number_format($report->note_moyenne, 2) }}/5
                                    </p>
                                </div>
                            </div>
                            <div class="mt-2 sm:flex sm:justify-between">
                                <div class="sm:flex sm:gap-6">
                                    <p class="flex items-center text-sm text-gray-500">
                                        <svg class="mr-1.5 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                        </svg>
                                        Arbitre: {{ $report->referee->name }}
                                    </p>
                                    <p class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                        <svg class="mr-1.5 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                        </svg>
                                        {{ $report->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </a>
                </li>
            @empty
                <li class="px-4 py-12 text-center text-gray-500">
                    Aucun rapport d'arbitrage trouvé.
                </li>
            @endforelse
        </ul>
    </div>

    @if($reports->hasPages())
        <div class="mt-6">
            {{ $reports->withQueryString()->links() }}
        </div>
    @endif
</x-admin.admin-layout>
