<x-admin.admin-layout title="Litige Match #{{ $match->id }}">
    <div class="mb-6">
        <a href="{{ route('admin.disputes.index') }}" class="text-sm text-green-600 hover:text-green-500">← Retour aux litiges</a>
    </div>

    <div class="rounded-md bg-red-50 border border-red-200 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.168 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 6a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 6zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">Ce match est en litige</h3>
                <p class="mt-1 text-sm text-red-700">
                    Les validations ne sont pas complètes ({{ $match->validation_count }}/3). Vous devez intervenir manuellement.
                </p>
            </div>
        </div>
    </div>

    <div class="overflow-hidden bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg font-medium leading-6 text-gray-900">
                {{ $match->equipeDomicile->nom_equipe }} vs {{ $match->equipeExterieur->nom_equipe }}
            </h3>
            <p class="mt-1 text-sm text-gray-500">{{ $match->date_match->format('d/m/Y à H:i') }}</p>
        </div>
        <div class="border-t border-gray-200">
            <dl>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Score annoncé</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        <span class="text-2xl font-bold">
                            {{ $match->score_domicile ?? '?' }} - {{ $match->score_exterieur ?? '?' }}
                        </span>
                    </dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Arbitre</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        {{ $match->arbitre->name ?? 'Non assigné' }}
                        @if($match->arbitre)
                            <span class="ml-2 {{ $match->valide_arbitre ? 'text-green-600' : 'text-red-600' }}">
                                {{ $match->valide_arbitre ? '✓ A validé' : '✗ N\'a pas validé' }}
                            </span>
                        @endif
                    </dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Capitaine {{ $match->equipeDomicile->nom_equipe }}</dt>
                    <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
                        {{ $match->equipeDomicile->capitaine->name }}
                        <span class="ml-2 {{ $match->valide_capitaine_domicile ? 'text-green-600' : 'text-red-600' }}">
                            {{ $match->valide_capitaine_domicile ? '✓ A validé' : '✗ N\'a pas validé' }}
                        </span>
                    </dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Capitaine {{ $match->equipeExterieur->nom_equipe }}</dt>
                    <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
                        {{ $match->equipeExterieur->capitaine->name }}
                        <span class="ml-2 {{ $match->valide_capitaine_exterieur ? 'text-green-600' : 'text-red-600' }}">
                            {{ $match->valide_capitaine_exterieur ? '✓ A validé' : '✗ N\'a pas validé' }}
                        </span>
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <form method="POST" action="{{ route('admin.disputes.force-validate', $match) }}">
            @csrf
            <button type="submit" class="inline-flex items-center rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 shadow-sm">
                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Forcer la validation
            </button>
        </form>
        <form method="POST" action="{{ route('admin.disputes.cancel', $match) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler ce match ? Les scores seront réinitialisés.')">
            @csrf
            <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 shadow-sm">
                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Annuler le match
            </button>
        </form>
        <a href="{{ route('admin.matches.show', $match) }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm border border-gray-300 hover:bg-gray-50">
            Voir le match
        </a>
    </div>
</x-admin.admin-layout>
