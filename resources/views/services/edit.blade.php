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

<div style="max-width:960px;margin:0 auto;padding-bottom:120px;">
    
    <div style="margin-bottom:40px;">
        <h1 style="font-family:'Outfit',sans-serif;font-weight:900;font-size:42px;letter-spacing:-0.03em;color:var(--ink);margin-bottom:12px;">Modifier la mission</h1>
        <p style="font-size:18px;color:#64748b;font-weight:500;">Mettez à jour les détails de l'intervention : {{ $service->title }}.</p>
    </div>

    <form method="POST" id="main-form" action="{{ route('services.update', $service) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('services._form')
        
        {{-- Floating Action Bar --}}
        <div style="position:fixed;bottom:24px;left:50%;transform:translateX(-50%);width:90%;max-width:860px;z-index:50;">
            <div style="background:rgba(255,255,255,0.85);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border:1px solid rgba(255,255,255,0.4);border-radius:24px;box-shadow:0 20px 40px rgba(0,0,0,0.08);padding:20px 32px;display:flex;align-items:center;justify-content:space-between;">
                <div class="hide-mobile">
                    <p style="font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:0.3em;color:#94a3b8;margin-bottom:4px;">Statut de la mission</p>
                    <p style="font-size:15px;font-weight:700;color:var(--ink);">Correction en cours</p>
                </div>
                <div style="display:flex;gap:16px;">
                    <button type="button" onclick="if(confirm('Supprimer définitivement cette mission ?')) document.getElementById('delete-form').submit();" style="padding:16px 20px;border-radius:16px;font-weight:700;font-size:15px;color:#ef4444;background:transparent;border:none;cursor:pointer;">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 6l-1 14H6L5 6M10 11v6M14 11v6M9 6V4h6v2M3 6h18"/></svg>
                    </button>
                    <a href="{{ route('services.show', $service) }}" class="btn btn-ghost" style="padding:16px 32px;border-radius:16px;font-weight:700;font-size:15px;">Annuler</a>
                    <button type="submit" form="main-form" style="padding:16px 40px;border-radius:16px;font-weight:800;font-size:14px;text-transform:uppercase;letter-spacing:0.1em;background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;border:none;box-shadow:0 8px 20px rgba(99,102,241,0.3);cursor:pointer;transition:all 0.2s;">
                        Sauvegarder les changements
                    </button>
                </div>
            </div>
        </div>
    </form>
    
    <form id="delete-form" method="POST" action="{{ route('services.destroy', $service) }}" style="display:none;">
        @csrf @method('DELETE')
    </form>
</div>

@endsection

