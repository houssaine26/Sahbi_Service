@extends('layouts.app')
@section('title', $service->title)

@section('content')
<div class="page-content">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest mb-10">
        <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition-colors">Dashboard</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></nav>
        <a href="{{ route('services.index') }}" class="hover:text-indigo-600 transition-colors">Missions</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></nav>
        <span class="text-slate-600">{{ Str::limit($service->title, 30) }}</span>
    </nav>

    <!-- Header Section: Mission Summary -->
    <div class="card mb-10 overflow-hidden">
        <div class="p-10">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8 mb-10">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="badge {{ $service->status_badge_class }} py-1.5 px-4 text-xs">
                            {{ ucfirst($service->status) }}
                        </span>
                        <div class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em]">ID: #{{ str_pad($service->id, 5, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <h1 class="text-4xl font-black text-gray-950 tracking-tight leading-tight">{{ $service->title }}</h1>
                    <div class="flex items-center gap-6">
                        <a href="{{ route('services.edit', $service) }}" class="btn btn-outline btn-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Modifier la mission
                        </a>
                    </div>
                </div>
                <div class="bg-indigo-900 rounded-3xl p-8 text-white shadow-2xl shadow-indigo-200 flex flex-col justify-center min-w-[240px]">
                    <div class="text-[10px] font-black uppercase tracking-widest text-indigo-300 mb-2">Budget Total</div>
                    <div class="text-4xl font-black">{{ number_format($service->amount, 0, ',', ' ') }} <span class="text-xl">€</span></div>
                    <div class="mt-4 pt-4 border-t border-indigo-800 flex items-center justify-between">
                        <span class="text-[10px] font-bold text-indigo-400 uppercase">Tarif Fixe</span>
                        <svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10c0-2.136-.553-4.143-1.522-5.894z"/></svg>
                    </div>
                </div>
            </div>

            @if($service->description)
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100">
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Description du projet</div>
                <p class="text-slate-700 leading-relaxed text-lg font-medium">{{ $service->description }}</p>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-10">
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Date de début</div>
                        <div class="text-sm font-black text-slate-900">{{ $service->start_date->format('d F Y') }}</div>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Échéance prévue</div>
                        <div class="text-sm font-black text-slate-900">{{ $service->end_date ? $service->end_date->format('d F Y') : 'Non définie' }}</div>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Lancée il y a</div>
                        <div class="text-sm font-black text-slate-900">{{ $service->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Collaboration Section: Client + Prestataire -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <!-- Client Card -->
        <div class="card overflow-hidden group">
            <div class="px-8 py-5 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Client Partenaire</span>
                <a href="{{ route('clients.show', $service->client) }}" class="text-xs font-bold text-indigo-600 hover:underline">Voir profil →</a>
            </div>
            <div class="p-8">
                <div class="flex items-center gap-6 mb-8">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center text-white font-black text-2xl shadow-lg shadow-orange-100 group-hover:scale-105 transition-transform">
                        {{ strtoupper(substr($service->client->user->name ?? '?', 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900">{{ $service->client->user->name ?? 'Client' }}</h3>
                        @if($service->client->company)
                        <div class="text-sm font-bold text-indigo-600 mt-1 uppercase tracking-wider">{{ $service->client->company }}</div>
                        @else
                        <div class="text-sm font-bold text-slate-400 mt-1">Particulier</div>
                        @endif
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-3 text-sm font-bold text-slate-600">
                        <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ $service->client->user->email ?? 'N/A' }}
                    </div>
                    @if($service->client->phone)
                    <div class="flex items-center gap-3 text-sm font-bold text-slate-600">
                        <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $service->client->phone }}
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Prestataire Card -->
        <div class="card overflow-hidden group">
            <div class="px-8 py-5 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Expert Prestataire</span>
                <a href="{{ route('prestataires.show', $service->prestataire) }}" class="text-xs font-bold text-indigo-600 hover:underline">Voir profil →</a>
            </div>
            <div class="p-8">
                <div class="flex items-center gap-6 mb-8">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center text-white font-black text-2xl shadow-lg shadow-indigo-100 group-hover:scale-105 transition-transform">
                        {{ strtoupper(substr($service->prestataire->user->name ?? '?', 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900">{{ $service->prestataire->user->name ?? 'Expert' }}</h3>
                        <div class="mt-1.5 inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-black uppercase tracking-widest bg-indigo-50 text-indigo-700 border border-indigo-100">
                            {{ $service->prestataire->specialty }}
                        </div>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-3 text-sm font-bold text-slate-600">
                        <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ $service->prestataire->user->email ?? 'N/A' }}
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 text-sm font-bold text-slate-600">
                            <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            {{ number_format($service->prestataire->hourly_rate, 0, ',', ' ') }} € / h
                        </div>
                        <span class="badge {{ $service->prestataire->availability_badge }}">
                            {{ ucfirst($service->prestataire->availability) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
