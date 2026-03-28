@extends('layouts.app')
@section('title', 'Clients')
@section('page-title', 'Clients')

@section('content')

<x-page-header
    title="Tous les clients"
    :actionRoute="route('clients.create')"
    actionLabel="Nouveau client"
/>

<form method="GET" class="filter-bar">
    <div class="search-wrap">
        <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input class="search-input" name="search" placeholder="Nom, email, entreprise…" value="{{ request('search') }}">
    </div>
    <button type="submit" class="btn btn-outline">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        Rechercher
    </button>
    @if(request('search'))
    <a href="{{ route('clients.index') }}" class="btn btn-ghost">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        Effacer
    </a>
    @endif
</form>

<div style="font-size:13px;color:#64748b;margin-bottom:12px;">{{ $clients->total() }} client(s) enregistré(s)</div>

<div class="card">
    @if($clients->count())
    <table class="data-table">
        <thead><tr>
            <th>Client</th><th>Contact</th><th>Entreprise</th><th>Missions</th><th>Inscrit le</th><th>Actions</th>
        </tr></thead>
        <tbody>
            @foreach($clients as $client)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:14px;">
                        <div style="width:44px;height:44px;border-radius:14px;background:linear-gradient(135deg,#8b5cf6,#6366f1);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Outfit',sans-serif;font-weight:800;font-size:16px;flex-shrink:0;box-shadow:0 6px 16px rgba(99,102,241,0.2);">
                            {{ strtoupper(substr($client->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:700;color:var(--ink);font-size:15px;">{{ $client->name }}</div>
                            @if($client->address)<div style="font-size:13px;color:#64748b;margin-top:2px;font-weight:500;">{{ Str::limit($client->address, 32) }}</div>@endif
                        </div>
                    </div>
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:6px;font-size:13px;">
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="#94a3b8" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        {{ $client->email }}
                    </div>
                    @if($client->phone)
                    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#64748b;margin-top:3px;">
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#94a3b8" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 1.62 4.35 2 2 0 0 1 3.59 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.06 6.06l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        {{ $client->phone }}
                    </div>
                    @endif
                </td>
                <td>
                    @if($client->company)
                    <span style="background:#eff6ff;color:#1d4ed8;padding:4px 10px;border-radius:6px;font-size:12px;font-weight:600;">{{ $client->company }}</span>
                    @else<span style="color:#94a3b8;font-size:13px;">—</span>@endif
                </td>
                <td>
                    <span style="font-family:'Outfit',sans-serif;font-weight:800;font-size:18px;">{{ $client->services_count }}</span>
                    <span style="font-size:12px;color:#64748b;margin-left:2px;">missions</span>
                </td>
                <td style="font-size:13px;color:#64748b;">{{ $client->created_at->format('d/m/Y') }}</td>
                <td style="white-space:nowrap;">
                    <a href="{{ route('clients.show', $client) }}" class="btn btn-ghost btn-sm" title="Voir le profil">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        Voir
                    </a>
                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-ghost btn-sm" title="Modifier">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </a>
                    <a href="{{ route('services.create') }}?client_id={{ $client->id }}" class="btn btn-ghost btn-sm" title="Créer une mission" style="color:var(--accent);">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/></svg>
                    </a>
                    <form method="POST" action="{{ route('clients.destroy', $client) }}" style="display:inline;" onsubmit="return confirm('Supprimer ce client ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-ghost btn-sm" title="Supprimer" style="color:#dc2626;">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($clients->hasPages())
    <div style="padding:16px 20px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:13px;color:#64748b;">{{ $clients->firstItem() }}–{{ $clients->lastItem() }} sur {{ $clients->total() }}</span>
        <div class="pagination">
            @if($clients->onFirstPage())<span class="page-link disabled">‹</span>
            @else<a href="{{ $clients->previousPageUrl() }}" class="page-link">‹</a>@endif
            @foreach($clients->getUrlRange(1, $clients->lastPage()) as $pg => $url)
            <a href="{{ $url }}" class="page-link {{ $pg == $clients->currentPage() ? 'active' : '' }}">{{ $pg }}</a>
            @endforeach
            @if($clients->hasMorePages())<a href="{{ $clients->nextPageUrl() }}" class="page-link">›</a>
            @else<span class="page-link disabled">›</span>@endif
        </div>
    </div>
    @endif

    @else
    <div class="empty-state">
        <svg class="empty-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        <h3>Aucun client trouvé</h3>
        <p>{{ request('search') ? 'Aucun résultat pour "' . request('search') . '"' : 'Ajoutez votre premier client.' }}</p>
        <div style="margin-top:20px;"><a href="{{ route('clients.create') }}" class="btn btn-primary">Créer un client</a></div>
    </div>
    @endif
</div>

@endsection
