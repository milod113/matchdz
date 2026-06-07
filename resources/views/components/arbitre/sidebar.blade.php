<nav id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 transform -translate-x-full bg-purple-900 transition-transform duration-300 ease-in-out lg:translate-x-0">
    <div class="flex h-16 items-center justify-between px-6 border-b border-purple-700">
        <a href="{{ route('arbitre.dashboard') }}" class="flex items-center space-x-2">
            <svg class="h-8 w-8 text-purple-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
            </svg>
            <span class="text-xl font-bold text-white">MatchDZ</span>
        </a>
        <button type="button" class="lg:hidden text-purple-300 hover:text-white" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="flex flex-col h-full">
        <div class="flex-1 overflow-y-auto py-6 px-4">
            <nav class="space-y-1">
                <a href="{{ route('arbitre.dashboard') }}" 
                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('arbitre.dashboard') ? 'bg-purple-800 text-white' : 'text-purple-200 hover:bg-purple-800 hover:text-white' }}">
                    <svg class="mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('arbitre.matches.index') }}" 
                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('arbitre.matches.*') ? 'bg-purple-800 text-white' : 'text-purple-200 hover:bg-purple-800 hover:text-white' }}">
                    <svg class="mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                    Mes matchs
                    @php
                        $pendingCount = \App\Models\Matche::where('arbitre_id', auth()->id())
                            ->whereIn('statut', ['pending', 'played'])
                            ->count();
                    @endphp
                    @if($pendingCount > 0)
                        <span class="ml-auto inline-flex items-center rounded-full bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-700">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('arbitre.history') }}" 
                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('arbitre.history') ? 'bg-purple-800 text-white' : 'text-purple-200 hover:bg-purple-800 hover:text-white' }}">
                    <svg class="mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Historique
                </a>

                <a href="{{ route('arbitre.profile') }}" 
                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('arbitre.profile') ? 'bg-purple-800 text-white' : 'text-purple-200 hover:bg-purple-800 hover:text-white' }}">
                    <svg class="mr-3 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    Mon profil
                </a>
            </nav>
        </div>

        <div class="border-t border-purple-700 p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    @if(auth()->user()->photo)
                        <img src="{{ auth()->user()->photo_url }}" alt="Photo de profil" class="h-8 w-8 rounded-full object-cover">
                    @else
                        <div class="h-8 w-8 rounded-full bg-purple-600 flex items-center justify-center">
                            <span class="text-sm font-medium text-white">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                    @endif
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-purple-300">Arbitre</p>
                </div>
            </div>
        </div>
    </div>
</nav>

<div id="sidebar-overlay" class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 hidden lg:hidden" onclick="document.getElementById('sidebar').classList.add('-translate-x-full'); this.classList.add('hidden');"></div>
