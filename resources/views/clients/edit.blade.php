@extends('layouts.app')
@section('title', 'Modifier ' . $client->name)
@section('page-title', 'Modifier un client')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="breadcrumb-sep">âDHº</span>
    <a href="{{ route('clients.index') }}">Clients</a>
    <span class="breadcrumb-sep">âDHº</span>
    <a href="{{ route('clients.show', $client) }}">{{ $client->name }}</a>
    <span class="breadcrumb-sep">âDHº</span>
    <span>Modifier</span>
</div>

<div style="max-width:760px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Modifier Â« {{ $client->name }} Â»</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('clients.update', $client) }}">
                @csrf
                @method('PUT')
                @include('clients._form')
                <div style="display:flex;gap:12px;justify-content:space-between;padding-top:8px;border-top:1px solid #e2ddd7;">
                    <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Supprimer dÃ©finitivement ce client et toutes ses missions ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn" style="background:#fef2f2;color:#dc2626;border:1px solid #fecaca;">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                            Supprimer
                        </button>
                    </form>
                    <div style="display:flex;gap:12px;">
                        <a href="{{ route('clients.show', $client) }}" class="btn btn-outline">Annuler</a>
                        <button type="submit" class="btn btn-primary">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
                            Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

