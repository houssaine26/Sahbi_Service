<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Demandes de Services') }}
            </h2>
            <div class="flex items-center gap-3">
                <span class="text-sm text-slate-500 font-medium">{{ $requests->count() }} demandes actives</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($requests as $request)
                    <div class="card group border-t-4 border-t-orange-500">
                        <div class="p-8 flex flex-col h-full">
                            <div class="mb-6 flex items-start justify-between">
                                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition-all duration-300 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                                </div>
                                <span class="badge status-pending">Ouverte</span>
                            </div>

                            <div class="flex-grow">
                                <h3 class="text-xl font-bold text-gray-950 mb-2 group-hover:text-orange-600 transition-colors truncate">{{ $request->title }}</h3>
                                <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    {{ $request->user->name }}
                                </div>
                                <p class="text-slate-600 text-sm leading-relaxed line-clamp-3 mb-6">
                                    {{ $request->description }}
                                </p>
                            </div>

                            <div class="pt-6 border-t border-gray-100 flex items-center justify-between mt-auto">
                                <div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Budget Estimé</div>
                                    <div class="text-2xl font-black text-indigo-950">{{ number_format($request->price, 0, ',', ' ') }} €</div>
                                </div>
                                
                                @if(Auth::user()->role === 'prestataire')
                                    <form method="POST" action="{{ route('marketplace.acceptRequest', $request) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary group/btn shadow-lg shadow-indigo-200">
                                            Postuler
                                            <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-ghost text-xs" disabled>Connecté en client</button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full card p-20 text-center opacity-60">
                        <svg class="w-20 h-20 mx-auto text-slate-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Aucune demande pour le moment</h3>
                        <p class="text-slate-500">Revenez plus tard pour découvrir de nouveaux besoins.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
