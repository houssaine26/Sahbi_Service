@extends('layouts.app')
@section('title','Missions')
@section('page-title','Missions')

@section('content')

{{-- Header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h2 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;">Toutes les missions</h2>
        <p style="font-size:14px;color:#64748b;margin-top:3px;">{{ $services->total() }} mission(s) trouvÃ©e(s)</p>
    </div>
    <a href="{{ route('services.create') }}" class="btn btn-primary">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
        Nouvelle mission
    </a>
</div>

{{-- Filter bar --}}
<form method="GET" class="filter-bar">
    <div class="search-wrap">
        <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input class="search-input" name="search" placeholder="Titre, client, prestataireâDH¦" value="{{ request('search') }}">
    </div>

    <select name="status" class="filter-select">
        <option value="">ðŸ“‹ Tous les statuts</option>
        <option value="pending"   {{ request('status')=='pending'   ?'selected':'' }}>â³ En attente</option>
        <option value="ongoing"   {{ request('status')=='ongoing'   ?'selected':'' }}>ðŸ”µ En cours</option>
        <option value="completed" {{ request('status')=='completed' ?'selected':'' }}>âœ… TerminÃ©</option>
        <option value="cancelled" {{ request('status')=='cancelled' ?'selected':'' }}>âŒ AnnulÃ©</option>
    </select>

    <select name="prestataire_id" class="filter-select">
        <option value="">ðŸ‘· Tous les prestataires</option>
        @foreach($prestataires as $p)
        <option value="{{ $p->id }}" {{ request('prestataire_id')==$p->id ?'selected':'' }}>{{ $p->name }}</option>
        @endforeach
    </select>

    <select name="client_id" class="filter-select">
        <option value="">ðŸ¢ Tous les clients</option>
        @foreach($clients as $c)
        <option value="{{ $c->id }}" {{ request('client_id')==$c->id ?'selected':'' }}>{{ $c->name }}</option>
        @endforeach
    </select>

    <button type="submit" class="btn btn-outline">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
        Filtrer
    </button>
    @if(request('search')||request('status')||request('prestataire_id')||request('client_id'))
    <a href="{{ route('services.index') }}" class="btn btn-ghost">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        Effacer
    </a>
    @endif
</form>

{{-- Active filters chips --}}
@if(request('status')||request('prestataire_id')||request('client_id'))
<div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
    <span style="font-size:12px;color:#64748b;font-weight:600;">Filtres actifs :</span>
    @if(request('status'))
    <span class="filter-chip on">
        Statut : {{ ['pending'=>'En attente','ongoing'=>'En cours','completed'=>'TerminÃ©','cancelled'=>'AnnulÃ©'][request('status')] ?? request('status') }}
    </span>
    @endif
    @if(request('prestataire_id'))
    <span class="filter-chip on">
        Prestataire : {{ $prestataires->find(request('prestataire_id'))?->name ?? 'âDH”' }}
    </span>
    @endif
    @if(request('client_id'))
    <span class="filter-chip on">
        Client : {{ $clients->find(request('client_id'))?->name ?? 'âDH”' }}
    </span>
    @endif
</div>
@endif

<div class="card">
    @if($services->count())
    <table class="data-table">
        <thead><tr>
            <th>#</th><th>Mission</th><th>Client</th><th>Prestataire</th><th>Dates</th><th>Montant</th><th>Statut</th><th></th>
        </tr></thead>
        <tbody>
            @foreach($services as $s)
            <tr>
                <td style="color:#94a3b8;font-size:12px;">{{ $s->id }}</td>
                <td>
                    <div style="font-weight:600;">{{ $s->title }}</div>
                    @if($s->description)<div style="font-size:12px;color:#64748b;margin-top:2px;">{{ Str::limit($s->description,45) }}</div>@endif
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#ff6b35,#e55a28);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Syne',sans-serif;font-weight:800;font-size:12px;flex-shrink:0;">{{ strtoupper(substr($s->client->name,0,1)) }}</div>
                        <div><a href="{{ route('clients.show',$s->client) }}" style="font-weight:500;">{{ $s->client->name }}</a>
                            @if($s->client->company)<div style="font-size:12px;color:#64748b;">{{ $s->client->company }}</div>@endif
                        </div>
                    </div>
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:30px;height:30px;border-radius:8px;background:linear-gradient(135deg,#2563eb,#1d4ed8);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Syne',sans-serif;font-weight:800;font-size:12px;flex-shrink:0;">{{ strtoupper(substr($s->prestataire->name,0,1)) }}</div>
                        <div><a href="{{ route('prestataires.show',$s->prestataire) }}" style="font-weight:500;">{{ $s->prestataire->name }}</a>
                            <div style="font-size:12px;color:#64748b;">{{ $s->prestataire->specialty }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:13px;white-space:nowrap;">
                    <div style="display:flex;align-items:center;gap:6px;">
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="#94a3b8" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        {{ $s->start_date->format('d/m/Y') }}
                    </div>
                    @if($s->end_date)<div style="color:#64748b;font-size:12px;margin-top:2px;">â†’ {{ $s->end_date->format('d/m/Y') }}</div>
                    @else<div style="color:#94a3b8;font-size:12px;margin-top:2px;">En coursâDH¦</div>@endif
                </td>
                <td><span class="amount">{{ number_format($s->amount,0,',',' ') }} â‚¬</span></td>
                <td><span class="badge {{ $s->status_badge_class }}">{{ ucfirst($s->status) }}</span></td>
                <td style="white-space:nowrap;">
                    <a href="{{ route('services.show',$s) }}" class="btn btn-ghost btn-sm" title="Voir">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>
                    <a href="{{ route('services.edit',$s) }}" class="btn btn-ghost btn-sm" title="Modifier">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </a>
                    <form method="POST" action="{{ route('services.destroy',$s) }}" style="display:inline;" onsubmit="return confirm('Supprimer cette mission ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-ghost btn-sm" title="Supprimer" style="color:#dc2626;">
                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($services->hasPages())
    <div style="padding:16px 20px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:13px;color:#64748b;">{{ $services->firstItem() }}âDH“{{ $services->lastItem() }} sur {{ $services->total() }}</span>
        <div class="pagination">
            @if($services->onFirstPage())<span class="page-link disabled">âDH¹</span>
            @else<a href="{{ $services->previousPageUrl() }}" class="page-link">âDH¹</a>@endif
            @foreach($services->getUrlRange(1,$services->lastPage()) as $pg => $url)
            <a href="{{ $url }}" class="page-link {{ $pg==$services->currentPage()?'active':'' }}">{{ $pg }}</a>
            @endforeach
            @if($services->hasMorePages())<a href="{{ $services->nextPageUrl() }}" class="page-link">âDHº</a>
            @else<span class="page-link disabled">âDHº</span>@endif
        </div>
    </div>
    @endif

    @else
    <div class="empty-state">
        <svg class="empty-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <h3>Aucune mission trouvÃ©e</h3>
        <p>{{ request()->anyFilled(['search','status','prestataire_id','client_id']) ? 'Essayez d\'autres critÃ¨res de recherche.' : 'CrÃ©ez votre premiÃ¨re mission.' }}</p>
        <div style="margin-top:20px;"><a href="{{ route('services.create') }}" class="btn btn-primary">CrÃ©er une mission</a></div>
    </div>
    @endif
</div>

@endsection

