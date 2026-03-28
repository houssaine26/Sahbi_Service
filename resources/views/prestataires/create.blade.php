@extends('layouts.app')
@section('title', 'Nouveau prestataire')
@section('page-title', 'Nouveau prestataire')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="breadcrumb-sep">âDHº</span>
    <a href="{{ route('prestataires.index') }}">Prestataires</a>
    <span class="breadcrumb-sep">âDHº</span>
    <span>Nouveau</span>
</div>

<div style="max-width:960px;margin:0 auto;padding-bottom:120px;">
    
    <div style="margin-bottom:40px;">
        <h1 style="font-family:'Outfit',sans-serif;font-weight:900;font-size:42px;letter-spacing:-0.03em;color:var(--ink);margin-bottom:12px;">Enregistrer un prestataire</h1>
        <p style="font-size:18px;color:#64748b;font-weight:500;">Ajoutez un nouveau professionnel pour lui assigner des missions.</p>
    </div>

    <form method="POST" action="{{ route('prestataires.store') }}">
        @csrf
        @include('prestataires._form')
        
        {{-- Floating Action Bar --}}
        <div style="position:fixed;bottom:24px;left:50%;transform:translateX(-50%);width:90%;max-width:860px;z-index:50;">
            <div style="background:rgba(255,255,255,0.85);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border:1px solid rgba(255,255,255,0.4);border-radius:24px;box-shadow:0 20px 40px rgba(0,0,0,0.08);padding:20px 32px;display:flex;align-items:center;justify-content:space-between;">
                <div class="hide-mobile">
                    <p style="font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:0.3em;color:#94a3b8;margin-bottom:4px;">Action rapide</p>
                    <p style="font-size:15px;font-weight:700;color:var(--ink);">Création de prestataire</p>
                </div>
                <div style="display:flex;gap:16px;">
                    <a href="{{ route('prestataires.index') }}" class="btn btn-ghost" style="padding:16px 32px;border-radius:16px;font-weight:700;font-size:15px;">Annuler</a>
                    <button type="submit" style="padding:16px 40px;border-radius:16px;font-weight:800;font-size:14px;text-transform:uppercase;letter-spacing:0.1em;background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;border:none;box-shadow:0 8px 20px rgba(99,102,241,0.3);cursor:pointer;transition:all 0.2s;">
                        Créer ce prestataire
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

