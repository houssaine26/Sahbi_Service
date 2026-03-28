@extends('layouts.app')
@section('title', 'Mon Profil')
@section('page-title', 'Paramètres du compte')

@section('content')
<div style="max-width:960px;margin:0 auto;padding-bottom:120px;">
    
    <div style="margin-bottom:40px;">
        <h1 style="font-family:'Outfit',sans-serif;font-weight:900;font-size:42px;letter-spacing:-0.03em;color:var(--ink);margin-bottom:12px;">
            <a href="{{ url()->current() }}" style="text-decoration:none; color:inherit; transition:color 0.2s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='inherit'">Mon Profil</a>
        </h1>
        <p style="font-size:18px;color:#64748b;font-weight:500;">Gérez vos informations personnelles et paramètres de sécurité.</p>
    </div>

    <div style="display:grid;gap:32px;">
        <div class="nexus-card" style="margin-bottom:0;">
            @include('profile.partials.update-profile-information-form')
        </div>

        @if(Auth::user()->role === 'client' || Auth::user()->role === 'prestataire')
        <div class="nexus-card" style="margin-bottom:0;">
            @include('profile.partials.update-professional-info-form')
        </div>
        @endif

        <div class="nexus-card" style="margin-bottom:0;">
            @include('profile.partials.update-password-form')
        </div>

        <div class="nexus-card" style="margin-bottom:0;border-color:#fecaca;">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
