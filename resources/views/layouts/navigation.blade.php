<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-white/70 backdrop-blur-xl border-b border-slate-100 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center gap-10">
                <!-- Logo -->
                <div class="shrink-0 flex items-center transition-transform hover:scale-105 duration-300">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200">
                            <x-application-logo class="w-6 h-6 fill-current text-white" />
                        </div>
                        <span class="syne text-xl font-black text-slate-900 tracking-tighter hidden md:block">ServiceHub</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:flex h-full items-center">
                    <a href="{{ route('dashboard') }}" 
                       class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ request()->routeIs('dashboard') ? 'text-indigo-600 bg-indigo-50/50' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
                        Dashboard
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('clients.index') }}" 
                           class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ request()->routeIs('clients.*') ? 'text-indigo-600 bg-indigo-50/50' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
                            Clients
                        </a>
                        <a href="{{ route('prestataires.index') }}" 
                           class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ request()->routeIs('prestataires.*') ? 'text-indigo-600 bg-indigo-50/50' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
                            Experts
                        </a>
                        <a href="{{ route('services.index') }}" 
                           class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ request()->routeIs('services.*') ? 'text-indigo-600 bg-indigo-50/50' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
                            Missions
                        </a>
                    @endif

                    <div class="w-px h-6 bg-slate-100 mx-2"></div>

                    <a href="{{ route('marketplace.offers') }}" 
                       class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ request()->routeIs('marketplace.offers') ? 'text-indigo-600 bg-indigo-50/50' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
                        Offres
                    </a>
                    <a href="{{ route('marketplace.requests') }}" 
                       class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ request()->routeIs('marketplace.requests') ? 'text-indigo-600 bg-indigo-50/50' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
                        Besoins
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="flex items-center gap-4">
                    <!-- Quick Search / Action Placeholder -->
                    <div class="hidden lg:flex items-center bg-slate-50 border border-slate-100 rounded-xl px-3 py-1.5 focus-within:ring-2 focus-within:ring-indigo-100 transition-all">
                        <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" placeholder="Rechercher..." class="bg-transparent border-none text-xs font-bold focus:ring-0 placeholder:text-slate-300 w-32">
                    </div>

                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-3 px-3 py-2 rounded-2xl border border-transparent hover:bg-slate-50 transition-all">
                                <div class="w-9 h-9 bg-slate-100 rounded-xl flex items-center justify-center border border-slate-200 overflow-hidden">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <div class="text-left hidden lg:block leading-tight">
                                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ Auth::user()->role }}</p>
                                    <p class="text-xs font-black text-slate-700 tracking-tighter">{{ Auth::user()->name }}</p>
                                </div>
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 9l-7 7-7-7"/></svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-slate-50">
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-0.5">Connecté en tant que</p>
                                <p class="text-xs font-black text-slate-900 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2 text-xs font-bold text-slate-600 px-4 py-3 hover:bg-indigo-50/50 transition-colors">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                {{ __('Mon Profil') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="flex items-center gap-2 text-xs font-bold text-red-500 px-4 py-3 hover:bg-red-50 transition-colors font-black">
                                    <svg class="w-4 h-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    {{ __('Déconnexion') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-3 rounded-2xl text-slate-400 hover:text-slate-600 hover:bg-slate-50 transition-all focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/95 backdrop-blur-xl border-t border-slate-50">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="rounded-xl border-none font-black uppercase text-[10px] tracking-widest">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            @if(Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('clients.index')" :active="request()->routeIs('clients.*')" class="rounded-xl border-none font-black uppercase text-[10px] tracking-widest">
                    {{ __('Clients') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('prestataires.index')" :active="request()->routeIs('prestataires.*')" class="rounded-xl border-none font-black uppercase text-[10px] tracking-widest">
                    {{ __('Experts') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('services.index')" :active="request()->routeIs('services.*')" class="rounded-xl border-none font-black uppercase text-[10px] tracking-widest">
                    {{ __('Missions') }}
                </x-responsive-nav-link>
            @endif

            <div class="w-full h-px bg-slate-50 my-2"></div>

            <x-responsive-nav-link :href="route('marketplace.offers')" :active="request()->routeIs('marketplace.offers')" class="rounded-xl border-none font-black uppercase text-[10px] tracking-widest">
                {{ __('Offres') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('marketplace.requests')" :active="request()->routeIs('marketplace.requests')" class="rounded-xl border-none font-black uppercase text-[10px] tracking-widest">
                {{ __('Besoins') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-slate-50">
            <div class="px-6 flex items-center gap-3">
                <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center border border-slate-200">
                    <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <div class="font-black text-xs text-slate-800 tracking-widest uppercase">{{ Auth::user()->name }}</div>
                    <div class="font-bold text-[10px] text-slate-400 tracking-tight">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-4 space-y-1 px-4 mb-4">
                <x-responsive-nav-link :href="route('profile.edit')" class="rounded-xl border-none font-black uppercase text-[10px] tracking-widest">
                    {{ __('Profil') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="rounded-xl border-none font-black uppercase text-[10px] tracking-widest text-red-500 hover:bg-red-50 transition-colors">
                        {{ __('Déconnexion') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
