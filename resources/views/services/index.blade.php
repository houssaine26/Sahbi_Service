@extends('layouts.app')
@section('title','Missions')

@section('content')
<div class="page-content">
    <div class="flex items-start justify-between mb-10">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Missions & Contrats</h2>
            <p class="text-sm text-slate-500 mt-2 font-medium">
                {{ $services->total() }} mission(s) active(s) ou archivée(s) dans le système.
            </p>
        </div>
        <a href="{{ route('services.create') }}" class="btn btn-primary shadow-lg shadow-orange-100">
            <svg class="w-5 h-5 font-bold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M12 5v14M5 12h14"/></svg>
            Nouvelle mission
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="card p-5 mb-8 bg-white/50 backdrop-blur-sm border-dashed">
        <form method="GET" class="flex flex-wrap items-center gap-4">
            <div class="relative flex-grow max-w-xs">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <input class="w-full h-11 pl-10 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 transition-all font-medium" name="search" placeholder="Titre, client..." value="{{ request('search') }}">
            </div>

            <select name="status" class="h-11 px-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold text-slate-600 focus:ring-2 focus:ring-indigo-500 transition-all cursor-pointer">
                <option value="">Tous les statuts</option>
                <option value="pending"   {{ request('status')=='pending'   ?'selected':'' }}>⏳ En attente</option>
                <option value="ongoing"   {{ request('status')=='ongoing'   ?'selected':'' }}>🔵 En cours</option>
                <option value="completed" {{ request('status')=='completed' ?'selected':'' }}>✅ Terminé</option>
                <option value="cancelled" {{ request('status')=='cancelled' ?'selected':'' }}>❌ Annulé</option>
            </select>

            <select name="prestataire_id" class="h-11 px-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold text-slate-600 focus:ring-2 focus:ring-indigo-500 transition-all cursor-pointer">
                <option value="">Tous les prestataires</option>
                @foreach($prestataires as $p)
                <option value="{{ $p->id }}" {{ request('prestataire_id')==$p->id ?'selected':'' }}>{{ $p->user->name ?? 'Expert' }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-outline h-11 px-6">
                Filtrer
            </button>
            
            @if(request()->anyFilled(['search','status','prestataire_id']))
            <a href="{{ route('services.index') }}" class="btn btn-ghost h-11 text-red-500 hover:bg-red-50">
                Effacer
            </a>
            @endif
        </form>
    </div>

    <div class="card overflow-hidden">
        @if($services->count())
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="pl-8 w-16 text-slate-400">#ID</th>
                        <th>Mission & Description</th>
                        <th>Partenaires</th>
                        <th>Planning</th>
                        <th class="text-right">Montant</th>
                        <th class="text-center">Statut</th>
                        <th class="pr-8 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $s)
                    <tr class="group">
                        <td class="pl-8 text-xs font-bold text-slate-300">#{{ str_pad($s->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="max-w-xs">
                                <div class="font-extrabold text-gray-950 group-hover:text-indigo-600 transition-colors">{{ $s->title }}</div>
                                @if($s->description)
                                <div class="text-[11px] font-medium text-slate-400 mt-1 line-clamp-1">{{ $s->description }}</div>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center -space-x-2">
                                <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 border-2 border-white flex items-center justify-center font-black text-[10px] shadow-sm" title="Client: {{ $s->client->user->name ?? '?' }}">
                                    {{ strtoupper(substr($s->client->user->name ?? '?', 0, 1)) }}
                                </div>
                                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 border-2 border-white flex items-center justify-center font-black text-[10px] shadow-sm" title="Prestataire: {{ $s->prestataire->user->name ?? '?' }}">
                                    {{ strtoupper(substr($s->prestataire->user->name ?? '?', 0, 1)) }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="flex flex-col gap-1">
                                <div class="text-xs font-bold text-slate-600 flex items-center gap-1.5">
                                    <svg class="w-3 h-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                    {{ $s->start_date->format('d/m/Y') }}
                                </div>
                                @if($s->end_date)
                                <div class="text-[10px] font-medium text-slate-400 flex items-center gap-1.5">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                                    Echéance {{ $s->end_date->format('d/m/Y') }}
                                </div>
                                @endif
                            </div>
                        </td>
                        <td class="text-right">
                            <span class="text-sm font-black text-indigo-950 leading-none">{{ number_format($s->amount, 0, ',', ' ') }} €</span>
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $s->status_badge_class }}">{{ ucfirst($s->status) }}</span>
                        </td>
                        <td class="pr-8 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('services.show',$s) }}" class="btn btn-ghost btn-sm p-2 hover:text-indigo-600" title="Détails">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('services.edit',$s) }}" class="btn btn-ghost btn-sm p-2 hover:text-orange-600" title="Modifier">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('services.destroy',$s) }}" class="inline" onsubmit="return confirm('Supprimer définitivement cette mission ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm p-2 text-slate-300 hover:text-red-600">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($services->hasPages())
        <div class="px-8 py-5 border-t border-gray-100 bg-gray-50/50 flex items-center justify-between">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Page {{ $services->currentPage() }} sur {{ $services->lastPage() }}</span>
            <div class="pagination">
                @if($services->onFirstPage())<span class="page-link disabled opacity-50">‹</span>
                @else<a href="{{ $services->previousPageUrl() }}" class="page-link shadow-sm">‹</a>@endif
                
                @foreach($services->getUrlRange(max(1, $services->currentPage()-2), min($services->lastPage(), $services->currentPage()+2)) as $pg=>$url)
                <a href="{{ $url }}" class="page-link {{ $pg==$services->currentPage()?'active !bg-indigo-600 !border-indigo-600 shadow-lg shadow-indigo-100':'' }}">{{ $pg }}</a>
                @endforeach
                
                @if($services->hasMorePages())<a href="{{ $services->nextPageUrl() }}" class="page-link shadow-sm">›</a>
                @else<span class="page-link disabled opacity-50">›</span>@endif
            </div>
        </div>
        @endif

        @else
        <div class="empty-state py-24 bg-white/50 border-dashed">
            <div class="w-24 h-24 rounded-3xl bg-white flex items-center justify-center mx-auto mb-6 shadow-sm">
                <svg class="w-12 h-12 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <h3 class="text-2xl font-black text-gray-900 mb-2">Aucun projet</h3>
            <p class="text-slate-500 max-w-xs mx-auto text-sm">{{ request()->anyFilled(['search','status']) ? 'Aucune mission ne correspond à votre sélection.' : 'Lancez votre première mission dès maintenant.' }}</p>
            <div class="mt-8">
                <a href="{{ route('services.create') }}" class="btn btn-primary px-8">Nouvelle mission</a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
