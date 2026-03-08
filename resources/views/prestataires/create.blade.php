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

<div style="max-width:760px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Ajouter un prestataire</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('prestataires.store') }}">
                @csrf
                @include('prestataires._form')
                <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:8px;border-top:1px solid #e2ddd7;">
                    <a href="{{ route('prestataires.index') }}" class="btn btn-outline">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
                        CrÃ©er le prestataire
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

