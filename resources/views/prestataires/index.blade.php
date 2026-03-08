@extends('layouts.app')
@section('title','Prestataires')

@section('content')
<div class="page-content">
    <div class="flex items-start justify-between mb-10">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Prestataires</h2>
            <p class="text-sm text-slate-500 mt-2 font-medium">
                {{ $prestataires->total() }} expert(s) disponibles pour vos projets.
            </p>
        </div>
        <a href="{{ route('prestataires.create') }}" class="btn btn-primary shadow-lg shadow-orange-100">
            <svg class="w-5 h-5 font-bold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M12 5v14M5 12h14"/></svg>
            Nouveau prestataire
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card p-5 mb-8 bg-white/50 backdrop-blur-sm border-dashed">
        <form method="GET" class="flex flex-wrap items-center gap-4">
            <div class="relative flex-grow max-w-xs">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <input class="w-full h-11 pl-10 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 transition-all font-medium" name="search" placeholder="Nom, spécialité..." value="{{ request('search') }}">
            </div>
            
            <select name="availability" class="h-11 px-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold text-slate-600 focus:ring-2 focus:ring-indigo-500 transition-all cursor-pointer">
                <option value="">Toutes disponibilités</option>
                <option value="available"   {{ request('availability')=='available'   ?'selected':'' }}>🟢 Disponible</option>
                <option value="busy"        {{ request('availability')=='busy'        ?'selected':'' }}>🟡 Occupé</option>
                <option value="unavailable" {{ request('availability')=='unavailable' ?'selected':'' }}>🔴 Indisponible</option>
            </select>

            <select name="sort" class="h-11 px-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold text-slate-600 focus:ring-2 focus:ring-indigo-500 transition-all cursor-pointer">
                <option value="">Trier par</option>
                <option value="rate_asc"  {{ request('sort')=='rate_asc'  ?'selected':'' }}>💰 Tarif croissant</option>
                <option value="rate_desc" {{ request('sort')=='rate_desc' ?'selected':'' }}>💰 Tarif décroissant</option>
                <option value="missions"  {{ request('sort')=='missions'  ?'selected':'' }}>📋 Nb. missions</option>
            </select>
            
            <button type="submit" class="btn btn-outline h-11 px-6">
                Appliquer
            </button>
            
            @if(request()->anyFilled(['search','availability','sort']))
            <a href="{{ route('prestataires.index') }}" class="btn btn-ghost h-11 text-red-500 hover:bg-red-50">
                Effacer
            </a>
            @endif
        </form>
    </div>

    @if($prestataires->count())
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-10">
        @foreach($prestataires as $p)
        <div class="card group">
            <div class="p-8">
                <div class="flex items-start justify-between mb-8">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-800 flex items-center justify-center text-white font-black text-xl shadow-lg shadow-indigo-100 group-hover:scale-105 transition-transform duration-300">
                            {{ strtoupper(substr($p->user->name ?? '?', 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $p->user->name ?? 'Expert Sans Nom' }}</h3>
                            <div class="mt-1.5 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-widest bg-indigo-50 text-indigo-700 border border-indigo-100">
                                {{ $p->specialty }}
                            </div>
                        </div>
                    </div>
                    <span class="badge {{ $p->availability_badge }}">{{ ucfirst($p->availability) }}</span>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100 group-hover:bg-white group-hover:border-indigo-100 transition-colors">
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 flex items-center gap-1.5">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Tarif / h
                        </div>
                        <div class="text-xl font-black text-indigo-950">{{ number_format($p->hourly_rate, 0, ',', ' ') }} €</div>
                    </div>
                    <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100 group-hover:bg-white group-hover:border-indigo-100 transition-colors">
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 flex items-center gap-1.5">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Missions
                        </div>
                        <div class="text-xl font-black text-indigo-950">{{ $p->services_count }}</div>
                    </div>
                </div>

                <div class="flex items-center gap-3 text-xs font-bold text-slate-400 mb-8 overflow-hidden">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span class="truncate">{{ $p->user->email ?? 'N/A' }}</span>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('prestataires.show',$p) }}" class="btn btn-outline flex-grow justify-center py-3">
                        Voir profil
                    </a>
                    <a href="{{ route('services.create') }}?prestataire_id={{ $p->id }}" class="btn btn-primary flex-grow justify-center py-3 shadow-lg shadow-orange-100">
                        Mission
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($prestataires->hasPages())
    <div class="flex items-center justify-between py-6">
        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Expert {{ $prestataires->firstItem() }} à {{ $prestataires->lastItem() }} sur {{ $prestataires->total() }}</span>
        <div class="pagination">
            @if($prestataires->onFirstPage())<span class="page-link disabled opacity-50">‹</span>
            @else<a href="{{ $prestataires->previousPageUrl() }}" class="page-link shadow-sm">‹</a>@endif
            
            @foreach($prestataires->getUrlRange(max(1, $prestataires->currentPage()-2), min($prestataires->lastPage(), $prestataires->currentPage()+2)) as $pg=>$url)
            <a href="{{ $url }}" class="page-link {{ $pg==$prestataires->currentPage()?'active !bg-indigo-600 !border-indigo-600 shadow-lg shadow-indigo-100':'' }}">{{ $pg }}</a>
            @endforeach
            
            @if($prestataires->hasMorePages())<a href="{{ $prestataires->nextPageUrl() }}" class="page-link shadow-sm">›</a>
            @else<span class="page-link disabled opacity-50">›</span>@endif
        </div>
    </div>
    @endif

    @else
    <div class="card bg-white/50 border-dashed py-24 text-center">
        <div class="w-24 h-24 rounded-full bg-white flex items-center justify-center mx-auto mb-6 shadow-sm">
            <svg class="w-12 h-12 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
        </div>
        <h3 class="text-2xl font-black text-gray-900 mb-2">Aucun prestataire</h3>
        <p class="text-slate-500 max-w-xs mx-auto text-sm">{{ request()->anyFilled(['search','availability']) ? 'Désolé, aucun expert ne correspond à vos filtres.' : 'Votre base de données d\'experts est vide pour le moment.' }}</p>
        <div class="mt-8">
            <a href="{{ route('prestataires.create') }}" class="btn btn-primary px-8">Ajouter un expert</a>
        </div>
    </div>
    @endif
</div>
@endsection
