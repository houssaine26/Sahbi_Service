@extends('layouts.app')
@section('title','Clients')

@section('content')
<div class="page-content">
    <div class="flex items-start justify-between mb-10">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Clients</h2>
            <p class="text-sm text-slate-500 mt-2 font-medium">
                {{ $clients->total() }} partenaire(s) enregistré(s) dans votre réseau.
            </p>
        </div>
        <a href="{{ route('clients.create') }}" class="btn btn-primary shadow-lg shadow-orange-100">
            <svg class="w-5 h-5 font-bold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M12 5v14M5 12h14"/></svg>
            Nouveau client
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card p-4 mb-8 bg-white/50 backdrop-blur-sm border-dashed">
        <form method="GET" class="flex flex-wrap items-center gap-4">
            <div class="relative flex-grow max-w-md">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all" name="search" placeholder="Rechercher un nom, email, entreprise..." value="{{ request('search') }}">
            </div>
            
            <button type="submit" class="btn btn-outline h-12">
                Filtrer
            </button>
            
            @if(request('search'))
            <a href="{{ route('clients.index') }}" class="btn btn-ghost h-12 text-red-500 hover:bg-red-50">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                Réinitialiser
            </a>
            @endif
        </form>
    </div>

    <div class="card overflow-hidden">
        @if($clients->count())
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="pl-8">Client</th>
                        <th>Contact & Localisation</th>
                        <th>Entreprise</th>
                        <th class="text-center">Missions</th>
                        <th>Date d'ajout</th>
                        <th class="pr-8 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                    <tr class="group">
                        <td class="pl-8">
                            <div class="flex items-center gap-4">
                                <div class="w-11 h-11 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg shadow-md group-hover:scale-110 transition-transform">
                                    {{ strtoupper(substr($client->user->name ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-bold text-gray-950">{{ $client->user->name ?? 'Client Sans Nom' }}</div>
                                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-tighter">ID: #{{ str_pad($client->id, 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center gap-2 text-sm text-slate-600">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                    {{ $client->user->email ?? 'N/A' }}
                                </div>
                                @if($client->address)
                                <div class="flex items-center gap-2 text-xs text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    {{ Str::limit($client->address, 28) }}
                                </div>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($client->company)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                {{ $client->company }}
                            </span>
                            @else
                            <span class="text-slate-300 text-xs">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="inline-flex flex-col">
                                <span class="text-lg font-black text-indigo-950 leading-none">{{ $client->services_count }}</span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Projets</span>
                            </div>
                        </td>
                        <td>
                            <div class="text-sm font-medium text-slate-600">{{ $client->created_at->format('d M Y') }}</div>
                        </td>
                        <td class="pr-8 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('clients.show',$client) }}" class="btn btn-ghost btn-sm p-2 hover:text-indigo-600" title="Détails">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('clients.edit',$client) }}" class="btn btn-ghost btn-sm p-2 hover:text-orange-600" title="Modifier">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <a href="{{ route('services.create') }}?client_id={{ $client->id }}" class="btn btn-ghost btn-sm p-2 text-green-600 hover:bg-green-50" title="Nouvelle mission">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($clients->hasPages())
        <div class="px-8 py-5 border-t border-gray-100 bg-gray-50/50 flex items-center justify-between">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Page {{ $clients->currentPage() }} sur {{ $clients->lastPage() }}</span>
            <div class="pagination">
                @if($clients->onFirstPage())<span class="page-link disabled opacity-50 cursor-not-allowed">‹</span>
                @else<a href="{{ $clients->previousPageUrl() }}" class="page-link hover:shadow-md transition-shadow">‹</a>@endif
                
                @foreach($clients->getUrlRange(max(1, $clients->currentPage()-2), min($clients->lastPage(), $clients->currentPage()+2)) as $pg=>$url)
                <a href="{{ $url }}" class="page-link {{ $pg==$clients->currentPage()?'active !bg-indigo-600 !border-indigo-600 !text-white !font-bold shadow-indigo-100 shadow-lg':'' }}">{{ $pg }}</a>
                @endforeach
                
                @if($clients->hasMorePages())<a href="{{ $clients->nextPageUrl() }}" class="page-link hover:shadow-md transition-shadow">›</a>
                @else<span class="page-link disabled opacity-50 cursor-not-allowed">›</span>@endif
            </div>
        </div>
        @endif

        @else
        <div class="empty-state py-24">
            <div class="w-24 h-24 rounded-3xl bg-slate-50 flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            </div>
            <h3 class="text-2xl font-black text-gray-900 mb-2">Aucun client trouvé</h3>
            <p class="text-slate-500 max-w-xs mx-auto text-sm">{{ request('search') ? 'Votre recherche "' .request('search'). '" ne correspond à aucun client.' : 'Commencez par ajouter votre premier client pour gérer ses missions.' }}</p>
            <div class="mt-8">
                <a href="{{ route('clients.create') }}" class="btn btn-primary px-8">Ajouter un client</a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
