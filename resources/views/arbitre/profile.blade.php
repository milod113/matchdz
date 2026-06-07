<x-arbitre.layout title="Mon Profil">
    <div class="max-w-3xl mx-auto">
        <div class="overflow-hidden bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h4 class="text-lg font-medium text-gray-900">Informations personnelles</h4>
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                <div class="flex items-center gap-6 mb-6">
                    <div class="relative group">
                        @if(auth()->user()->photo)
                            <img src="{{ auth()->user()->photo_url }}" alt="Photo de profil" class="h-24 w-24 rounded-full object-cover ring-4 ring-purple-100">
                        @else
                            <div class="h-24 w-24 rounded-full bg-purple-600 flex items-center justify-center ring-4 ring-purple-100">
                                <span class="text-3xl font-bold text-white">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('arbitre.profile.update') }}" enctype="multipart/form-data" id="photo-form">
                            @csrf
                            @method('PUT')
                            <label for="photo" class="absolute inset-0 flex items-center justify-center rounded-full bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 cursor-pointer transition-opacity">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
                                </svg>
                            </label>
                            <input type="file" name="photo" id="photo" class="hidden" accept="image/jpeg,image/png,image/jpg,image/gif" onchange="document.getElementById('photo-form').submit()">
                        </form>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">{{ auth()->user()->name }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ auth()->user()->email }}</p>
                        <span class="mt-2 inline-flex items-center rounded-full bg-purple-100 px-2.5 py-0.5 text-xs font-medium text-purple-800">
                            Arbitre
                        </span>
                        @if(auth()->user()->photo)
                            <form method="POST" action="{{ route('arbitre.profile.delete-photo') }}" class="mt-2 inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:text-red-800" onclick="return confirm('Supprimer la photo ?')">
                                    Supprimer la photo
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <form method="POST" action="{{ route('arbitre.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nom complet</label>
                            <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', auth()->user()->phone) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="rounded-md bg-purple-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-purple-700">
                                Enregistrer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($refereeProfile)
            <div class="mt-8 overflow-hidden bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h4 class="text-lg font-medium text-gray-900">Profil d'arbitre</h4>
                </div>
                <div class="border-t border-gray-200">
                    <dl>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Numéro de licence</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                {{ $refereeProfile->numero_licence ?? 'Non renseigné' }}
                            </dd>
                        </div>
                        <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Niveau</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                {{ $refereeProfile->niveau ?? 'Non renseigné' }}
                            </dd>
                        </div>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Disponibilité</dt>
                            <dd class="mt-1 text-sm sm:col-span-2 sm:mt-0">
                                @if($refereeProfile->disponible)
                                    <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                        Disponible
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                                        Indisponible
                                    </span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        @endif

        <div class="mt-8">
            <h4 class="text-lg font-medium text-gray-900 mb-4">Statistiques</h4>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <dt class="truncate text-sm font-medium text-gray-500">Total matchs arbitrés</dt>
                        <dd class="mt-1 text-3xl font-semibold tracking-tight text-purple-600">{{ $stats['total_matches'] }}</dd>
                    </div>
                </div>
                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <dt class="truncate text-sm font-medium text-gray-500">Matchs terminés</dt>
                        <dd class="mt-1 text-3xl font-semibold tracking-tight text-green-600">{{ $stats['completed_matches'] }}</dd>
                    </div>
                </div>
                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <dt class="truncate text-sm font-medium text-gray-500">Matchs en cours</dt>
                        <dd class="mt-1 text-3xl font-semibold tracking-tight text-yellow-600">{{ $stats['pending_matches'] }}</dd>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-arbitre.layout>
