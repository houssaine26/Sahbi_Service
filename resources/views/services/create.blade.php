@extends('layouts.app')
@section('title', 'Nouvelle mission')
@section('page-title', 'Nouvelle mission')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="breadcrumb-sep">âDHº</span>
    <a href="{{ route('services.index') }}">Services</a>
    <span class="breadcrumb-sep">âDHº</span>
    <span>Nouvelle mission</span>
</div>

<div style="max-width:860px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">CrÃ©er une nouvelle mission</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('services.store') }}">
                @csrf
                @include('services._form')
                <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:8px;border-top:1px solid #e2ddd7;">
                    <a href="{{ route('services.index') }}" class="btn btn-outline">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
                        CrÃ©er la mission
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

