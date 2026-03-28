@extends('layouts.app')
@section('title', 'Missions')
@section('page-title', 'Missions')

@section('content')

@php $role = Auth::user()->role; @endphp
<x-page-header
    title="Toutes les missions"
    @if($role === 'client' || $role === 'admin')
    :actionRoute="route('services.create')"
    actionLabel="Nouvelle mission"
    @endif
/>

{{-- Filter bar --}}
<form method="GET" class="filter-bar">
    <div class="search-wrap">
        <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input class="search-input" name="search" placeholder="Titre, client, prestataire…" value="{{ request('search') }}">
    </div>

    <select name="status" class="filter-select">
        <option value="">Tous les statuts</option>
        @foreach($statuses as $key => $label)
        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>

    <button type="submit" class="btn btn-outline">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
        Filtrer
    </button>
    @if(request()->anyFilled(['search','status']))
    <a href="{{ route('services.index') }}" class="btn btn-ghost">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        Effacer
    </a>
    @endif
</form>

{{-- Active filter chips --}}
@if(request()->anyFilled(['status']))
<div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
    <span style="font-size:12px;color:#64748b;font-weight:600;">Filtres actifs :</span>
    @if(request('status'))
        <span class="filter-chip on">Statut : {{ $statuses[request('status')] ?? request('status') }}</span>
    @endif
</div>
@endif

<div style="font-size:13px;color:#64748b;margin-bottom:12px;">{{ $services->total() }} mission(s) trouvée(s)</div>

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
                    <div style="font-weight:700;color:var(--ink);font-size:14px;display:flex;align-items:center;gap:6px;">
                        {{ $s->title }}
                        @if($s->image_path)
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="#64748b" stroke-width="2" title="Photo jointe"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        @endif
                    </div>
                    @if($s->description)<div style="font-size:12px;color:#64748b;margin-top:4px;font-weight:500;">{{ Str::limit($s->description, 45) }}</div>@endif
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:38px;height:38px;border-radius:12px;background:linear-gradient(135deg,#8b5cf6,#6366f1);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Outfit',sans-serif;font-weight:800;font-size:15px;flex-shrink:0;box-shadow:0 4px 12px rgba(99,102,241,0.2);">
                            {{ strtoupper(substr($s->client->name, 0, 1)) }}
                        </div>
                        <div>
                            @if($role === 'admin')
                            <a href="{{ route('clients.show', $s->client) }}" style="font-weight:700;color:var(--ink);">{{ $s->client->name }}</a>
                            @else
                            <span style="font-weight:700;color:var(--ink);">{{ $s->client->name }}</span>
                            @endif
                            <div style="font-size:12px;color:#64748b;font-weight:500;margin-top:2px;">{{ $s->client->company ?: 'Particulier' }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                        @if($s->prestataire)
                            <div style="width:38px;height:38px;border-radius:12px;background:#fff;border:1px solid rgba(0,0,0,0.05);display:flex;align-items:center;justify-content:center;color:#475569;flex-shrink:0;box-shadow:0 2px 10px rgba(0,0,0,0.05);">
                                <x-prestataire-icon :specialty="$s->prestataire->specialty" />
                            </div>
                            <div>
                                <a href="{{ route('catalogue.show', $s->prestataire) }}" style="font-weight:700;color:var(--ink);">{{ $s->prestataire->name }}</a>
                                <div style="font-size:12px;color:#64748b;font-weight:500;margin-top:2px;">{{ $s->prestataire->specialty }}</div>
                            </div>
                        @else
                            <div style="width:38px;height:38px;border-radius:12px;background:#f8fafc;border:1px dashed #cbd5e1;display:flex;align-items:center;justify-content:center;color:#94a3b8;flex-shrink:0;">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                            </div>
                            <div>
                                <span style="font-weight:700;color:#64748b;font-style:italic;">En attente d'attribution</span>
                                <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-top:2px;">Mission ouverte</div>
                            </div>
                        @endif
                    </div>
                </td>
                <td style="font-size:13px;white-space:nowrap;">
                    <div style="display:flex;align-items:center;gap:6px;">
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="#94a3b8" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        {{ $s->start_date->format('d/m/Y') }}
                    </div>
                    @if($s->end_date)<div style="color:#64748b;font-size:12px;margin-top:2px;">→ {{ $s->end_date->format('d/m/Y') }}</div>
                    @else<div style="color:#94a3b8;font-size:12px;margin-top:2px;">En cours…</div>@endif
                </td>
                <td><span class="amount">{{ number_format($s->amount, 0, ',', ' ') }} DH</span></td>
                <td><x-status-badge :status="$s->status" /></td>
                <td style="white-space:nowrap;">
                    <a href="{{ route('services.show', $s) }}" class="btn btn-ghost btn-sm" title="Voir">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>
                    @if($role === 'admin' || $role === 'client')
                    <a href="{{ route('services.edit', $s) }}" class="btn btn-ghost btn-sm" title="Modifier">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </a>
                    @endif
                    @if($role === 'admin')
                    <form method="POST" action="{{ route('services.destroy', $s) }}" style="display:inline;" onsubmit="return confirm('Supprimer cette mission ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-ghost btn-sm" title="Supprimer" style="color:#dc2626;">
                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                        </button>
                    </form>
                    @endif
                    @if($role === 'prestataire' && $s->prestataire_id === null)
                    <form method="POST" action="{{ route('services.accept', $s) }}" style="display:inline;">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-primary btn-sm" title="Accepter la mission" style="padding:6px 14px;font-size:12px;box-shadow:0 4px 10px rgba(99,102,241,0.2);">
                            Accepter
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($services->hasPages())
    <div style="padding:16px 20px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:13px;color:#64748b;">{{ $services->firstItem() }}–{{ $services->lastItem() }} sur {{ $services->total() }}</span>
        <div class="pagination">
            @if($services->onFirstPage())<span class="page-link disabled">‹</span>
            @else<a href="{{ $services->previousPageUrl() }}" class="page-link">‹</a>@endif
            @foreach($services->getUrlRange(1, $services->lastPage()) as $pg => $url)
            <a href="{{ $url }}" class="page-link {{ $pg == $services->currentPage() ? 'active' : '' }}">{{ $pg }}</a>
            @endforeach
            @if($services->hasMorePages())<a href="{{ $services->nextPageUrl() }}" class="page-link">›</a>
            @else<span class="page-link disabled">›</span>@endif
        </div>
    </div>
    @endif

    @else
    <div class="empty-state">
        <svg class="empty-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <h3>Aucune mission trouvée</h3>
        <p>{{ request()->anyFilled(['search','status','prestataire_id','client_id']) ? "Essayez d'autres critères de recherche." : 'Créez votre première mission.' }}</p>
        <div style="margin-top:20px;"><a href="{{ route('services.create') }}" class="btn btn-primary">Créer une mission</a></div>
    </div>
    @endif
</div>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<style>
/* Custom styling for TomSelect inside the filter bar */
.ts-wrapper.filter-select { min-width:200px; font-family:'Outfit',sans-serif; }
.ts-wrapper.filter-select .ts-control { border:1px solid #e2e8f0; border-radius:12px; padding:12px 16px; background:#fff; font-weight:600; color:#334155; font-size:14px; box-shadow:0 2px 8px rgba(0,0,0,0.02); }
.ts-wrapper.filter-select .ts-control.focus { border-color:var(--accent); box-shadow:0 4px 12px rgba(99,102,241,0.15); }
.ts-wrapper.filter-select .ts-control input { font-family:'Outfit',sans-serif; font-weight:600; font-size:14px; }
.ts-wrapper.filter-select .ts-dropdown { border-radius:16px; border:1px solid #e2e8f0; box-shadow:0 12px 40px rgba(0,0,0,0.1); overflow:hidden; padding:8px; margin-top:8px; }
.ts-wrapper.filter-select .ts-dropdown .option { padding:10px 14px; border-radius:8px; font-weight:600; font-size:14px; color:var(--slate); margin-bottom:2px; cursor:pointer; }
.ts-wrapper.filter-select .ts-dropdown .option.active { background:#f1f5f9; color:var(--ink); }
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.filter-select').forEach(function(el) {
        new TomSelect(el, {
            create: false,
            maxOptions: 50,
            placeholder: el.options[0].text
        });
    });
});
</script>

@endsection
