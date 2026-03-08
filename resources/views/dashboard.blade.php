<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Tableau de bord') }}
            </h2>
            <div class="text-sm text-gray-500 font-medium bg-gray-100 px-4 py-1.5 rounded-full border border-gray-200">
                {{ now()->format('d F Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Welcome Section -->
            <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-3xl p-8 text-white shadow-premium">
                <div class="relative z-10">
                    <h1 class="text-3xl font-extrabold mb-2">Ravi de vous revoir, {{ Auth::user()->name }} !</h1>
                    <p class="text-indigo-100 opacity-90 max-w-xl">
                        @if(Auth::user()->role === 'admin')
                            Supervision complète du système. Gérez les utilisateurs, les missions et le marketplace.
                        @elseif(Auth::user()->role === 'client')
                            Trouvez les meilleurs prestataires pour vos projets. Gérez vos demandes en un clic.
                        @else
                            Boostez votre activité. Parcourez les missions disponibles et gérez vos contrats.
                        @endif
                    </p>
                </div>
                <!-- Abstract Background SVG Decor -->
                <svg class="absolute right-0 top-0 h-full opacity-10" viewBox="0 0 400 400" fill="none">
                    <circle cx="300" cy="100" r="150" stroke="white" stroke-width="40"/>
                    <circle cx="350" cy="300" r="100" stroke="white" stroke-width="20"/>
                </svg>
            </div>

            <!-- Insight Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Stat 1 -->
                <div class="card p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-orange-100 text-orange-600 rounded-2xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-orange-500 bg-orange-50 px-2 py-1 rounded-lg">Missions</span>
                    </div>
                    <div>
                        <div class="text-slate-500 text-sm font-medium mb-1">Missions Actives</div>
                        <div class="text-3xl font-extrabold text-indigo-950">{{ $contractsCount ?? 0 }}</div>
                    </div>
                </div>

                <!-- Stat 2 -->
                <div class="card p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-blue-100 text-blue-600 rounded-2xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-blue-500 bg-blue-50 px-2 py-1 rounded-lg">Marketplace</span>
                    </div>
                    <div>
                        <div class="text-slate-500 text-sm font-medium mb-1">Offres / Besoins</div>
                        <div class="text-3xl font-extrabold text-indigo-950">
                            {{ $offersCount ?? 0 }} <span class="text-sm font-bold text-slate-300 mx-1">/</span> {{ $requestsCount ?? 0 }}
                        </div>
                    </div>
                </div>

                <!-- Stat 3 -->
                <div class="card p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-purple-100 text-purple-600 rounded-2xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-purple-500 bg-purple-50 px-2 py-1 rounded-lg">Utilisateurs</span>
                    </div>
                    <div>
                        <div class="text-slate-500 text-sm font-medium mb-1">Membres Inscrits</div>
                        <div class="text-3xl font-extrabold text-indigo-950">{{ $usersCount ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <!-- Role-Specific Action Triggers -->
            @if(Auth::user()->role === 'admin')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('clients.index') }}" class="card p-6 group hover:border-orange-200">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900 leading-tight">Gérer les Clients</div>
                            <div class="text-xs text-gray-500 mt-1">Gérer les entreprises et facturation.</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('prestataires.index') }}" class="card p-6 group hover:border-blue-200">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900 leading-tight">Gérer les Prestataires</div>
                            <div class="text-xs text-gray-500 mt-1">Vérifier les compétences et disponibilités.</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('services.index') }}" class="card p-6 group hover:border-purple-200">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900 leading-tight">Missions & Contrats</div>
                            <div class="text-xs text-gray-500 mt-1">Suivi de l'avancement des projets.</div>
                        </div>
                    </div>
                </a>
            </div>
            @endif

            <!-- Marketplace Preview or Promotion -->
            <div class="flex flex-col md:flex-row gap-6">
                <!-- Main Activity / Recent Feed -->
                <div class="flex-grow">
                    <div class="card bg-white h-full">
                        <div class="card-header">
                            <h3 class="card-title flex items-center gap-3">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Activité Récente
                            </h3>
                            <button class="text-indigo-600 text-xs font-bold hover:underline">Tout voir</button>
                        </div>
                        <div class="card-body">
                            <div class="space-y-6">
                                @forelse($recentMissions ?? [] as $mission)
                                <div class="flex items-center gap-4 border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-indigo-600 font-bold flex-shrink-0">
                                        {{ substr($mission->title, 0, 1) }}
                                    </div>
                                    <div class="flex-grow">
                                        <div class="text-sm font-bold text-gray-900">{{ $mission->title }}</div>
                                        <div class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter mt-1">
                                            @if($mission->client) {{ $mission->client->user->name ?? 'Client' }} @endif
                                            @if($mission->client && $mission->prestataire) • @endif
                                            @if($mission->prestataire) {{ $mission->prestataire->user->name ?? 'Expert' }} @endif
                                        </div>
                                    </div>
                                    <span class="badge {{ $mission->status_badge_class }}">{{ ucfirst($mission->status) }}</span>
                                </div>
                                @empty
                                <div class="text-center py-10 opacity-50">
                                    <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    <p class="text-sm">Pas d'activité récente disponible.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Secondary Column / Marketplace Link -->
                <div class="w-full md:w-80 flex-shrink-0">
                    <div class="card bg-indigo-900 text-white p-6 border-0 shadow-premium flex flex-col justify-between">
                        <div>
                            <div class="inline-block p-3 bg-white/10 rounded-2xl mb-4">
                                <svg class="w-6 h-6 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Marketplace</h3>
                            <p class="text-indigo-200 text-sm leading-relaxed mb-6">Explorez les nouvelles offres et demandes de services publiées aujourd'hui.</p>
                        </div>
                        <div class="space-y-4">
                            <a href="{{ route('marketplace.offers') }}" class="btn bg-white text-indigo-900 w-full justify-center hover:bg-indigo-50">Parcourir les Offres</a>
                            <a href="{{ route('marketplace.requests') }}" class="btn border-white/20 text-white w-full justify-center hover:bg-white/10">Voir les Demandes</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
