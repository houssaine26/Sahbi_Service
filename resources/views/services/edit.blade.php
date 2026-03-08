@extends('layouts.app')
@section('title', 'Modifier ' . $service->title)
@section('page-title', 'Modifier une mission')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="breadcrumb-sep">âDHº</span>
    <a href="{{ route('services.index') }}">Services</a>
    <span class="breadcrumb-sep">âDHº</span>
    <a href="{{ route('services.show', $service) }}">{{ $service->title }}</a>
    <span class="breadcrumb-sep">âDHº</span>
    <span>Modifier</span>
</div>

<div style="max-width:860px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Modifier Â« {{ $service->title }} Â»</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('services.update', $service) }}">
                @csrf
                @method('PUT')
                @include('services._form')
                <div style="display:flex;gap:12px;justify-content:space-between;padding-top:8px;border-top:1px solid #e2ddd7;">
                    <form method="POST" action="{{ route('services.destroy', $service) }}" onsubmit="return confirm('Supprimer dÃ©finitivement cette mission ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn" style="background:#fef2f2;color:#dc2626;border:1px solid #fecaca;">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                            Supprimer
                        </button>
                    </form>
                    <div style="display:flex;gap:12px;">
                        <a href="{{ route('services.show', $service) }}" class="btn btn-outline">Annuler</a>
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

