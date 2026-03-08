@extends('layouts.app')
@section('title', 'Nouvelle mission')

@section('content')
<div class="page-content">
    <nav class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest mb-10">
        <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition-colors">Dashboard</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('services.index') }}" class="hover:text-indigo-600 transition-colors">Missions</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></svg>
        <span class="text-slate-600">Nouvelle mission</span>
    </nav>

    <div class="max-w-4xl">
        <div class="mb-8">
            <h2 class="text-3xl font-black text-gray-900 tracking-tight">Ouvrir un nouveau projet</h2>
            <p class="text-sm text-slate-500 mt-2 font-medium">Définissez les termes du contrat entre votre client et l'expert sélectionné.</p>
        </div>

        <div class="card overflow-hidden">
            <div class="p-10">
                <form method="POST" action="{{ route('services.store') }}">
                    @csrf
                    @include('services._form')
                    
                    <div class="flex items-center justify-end gap-4 pt-8 border-t border-gray-100">
                        <a href="{{ route('services.index') }}" class="btn btn-ghost">Annuler</a>
                        <button type="submit" class="btn btn-primary px-10 py-4 shadow-xl shadow-indigo-100">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg>
                            Enregistrer le contrat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
