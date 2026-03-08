@extends('layouts.app')
@section('title', 'Modifier ' . $service->title)

@section('content')
<div class="page-content">
    <nav class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest mb-10">
        <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition-colors">Dashboard</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('services.index') }}" class="hover:text-indigo-600 transition-colors">Missions</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('services.show', $service) }}" class="hover:text-indigo-600 transition-colors text-slate-600">{{ Str::limit($service->title, 20) }}</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></svg>
        <span class="text-slate-600">Modifier</span>
    </nav>

    <div class="max-w-4xl">
        <div class="mb-8 flex items-end justify-between">
            <div>
                <h2 class="text-3xl font-black text-gray-900 tracking-tight">Modifier le contrat</h2>
                <p class="text-sm text-slate-500 mt-2 font-medium">Ajustez les modalités ou l'état d'avancement du projet.</p>
            </div>
            <!-- Delete form outside main form loop -->
            <form method="POST" action="{{ route('services.destroy', $service) }}" class="inline" onsubmit="return confirm('Attention: Supprimer cette mission est irréversible. Continuer ?')">
                @csrf @method('DELETE')
                <button type="submit" class="p-4 text-xs font-black uppercase tracking-widest text-red-500 hover:bg-red-50 rounded-2xl transition-all border border-transparent hover:border-red-100 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Supprimer la mission
                </button>
            </form>
        </div>

        <div class="card overflow-hidden">
            <div class="p-10">
                <form method="POST" action="{{ route('services.update', $service) }}">
                    @csrf
                    @method('PUT')
                    
                    @include('services._form')
                    
                    <div class="flex items-center justify-end gap-4 pt-8 border-t border-gray-100">
                        <a href="{{ route('services.show', $service) }}" class="btn btn-ghost text-slate-400">Annuler</a>
                        <button type="submit" class="btn btn-primary px-10 py-4 shadow-xl shadow-indigo-100">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg>
                            Mettre à jour le contrat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
