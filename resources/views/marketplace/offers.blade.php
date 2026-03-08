<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Offres de Services') }}
            </h2>
            <div class="flex items-center gap-3">
                <span class="text-sm text-slate-500 font-medium">{{ $offers->count() }} offres disponibles</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($offers as $offer)
                    <div class="card group">
                        <div class="p-8 flex flex-col h-full">
                            <div class="mb-6 flex items-start justify-between">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <span class="badge status-ongoing">Disponible</span>
                            </div>

                            <div class="flex-grow">
                                <h3 class="text-xl font-bold text-gray-950 mb-2 group-hover:text-indigo-600 transition-colors truncate">{{ $offer->title }}</h3>
                                <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    {{ $offer->user->name }}
                                </div>
                                <p class="text-slate-600 text-sm leading-relaxed line-clamp-3 mb-6">
                                    {{ $offer->description }}
                                </p>
                            </div>

                            <div class="pt-6 border-t border-gray-100 flex items-center justify-between mt-auto">
                                <div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Tarif Fixe</div>
                                    <div class="text-2xl font-black text-indigo-950">{{ number_format($offer->price, 0, ',', ' ') }} €</div>
                                </div>
                                
                                @if(Auth::user()->role === 'client')
                                    <form method="POST" action="{{ route('marketplace.acceptOffer', $offer) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary group/btn">
                                            Réserver
                                            <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-ghost text-xs" disabled>Connecté en prestataire</button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full card p-20 text-center opacity-60">
                        <svg class="w-20 h-20 mx-auto text-slate-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Aucune offre pour le moment</h3>
                        <p class="text-slate-500">Revenez plus tard pour découvrir de nouvelles opportunités.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
