@extends('layouts.app')
@section('title', $client->user->name ?? 'Client')

@section('content')
<div class="page-content">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest mb-10">
        <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition-colors">Dashboard</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></nav>
        <a href="{{ route('clients.index') }}" class="hover:text-indigo-600 transition-colors">Clients</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></nav>
        <span class="text-slate-600">{{ $client->user->name ?? 'Client' }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10 items-start">
        <!-- Sidebar: Client Profile Card -->
        <div class="lg:col-span-1 space-y-8">
            <div class="card overflow-hidden">
                <div class="p-8 text-center bg-gradient-to-b from-slate-50 to-white border-b border-gray-100 relative">
                    <a href="{{ route('clients.edit', $client) }}" class="absolute top-4 right-4 p-2 text-slate-400 hover:text-orange-600 transition-colors" title="Modifier">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center text-white font-black text-3xl shadow-xl shadow-orange-100 mx-auto mb-6">
                        {{ strtoupper(substr($client->user->name ?? '?', 0, 1)) }}
                    </div>
                    <h2 class="text-xl font-black text-gray-900 leading-tight">{{ $client->user->name ?? 'Client Sans Nom' }}</h2>
                    @if($client->company)
                    <div class="mt-2 text-sm font-bold text-indigo-600 flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        {{ $client->company }}
                    </div>
                    @endif
                </div>
                <div class="p-8 space-y-6">
                    <div>
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Coordonnées</div>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3 text-sm font-bold text-slate-700">
                                <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                {{ $client->user->email ?? 'N/A' }}
                            </div>
                            @if($client->phone)
                            <div class="flex items-center gap-3 text-sm font-bold text-slate-700">
                                <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                {{ $client->phone }}
                            </div>
                            @endif
                        </div>
                    </div>

                    @if($client->address)
                    <div>
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Localisation</div>
                        <div class="flex items-start gap-3 text-sm font-medium text-slate-600 leading-relaxed">
                            <svg class="w-4 h-4 text-slate-300 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $client->address }}
                        </div>
                    </div>
                    @endif

                    <div class="pt-6 border-t border-gray-100">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Partenaire depuis</div>
                        <div class="text-sm font-bold text-slate-900">{{ $client->created_at->format('d F Y') }}</div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Mini Stats -->
            <div class="grid grid-cols-2 gap-4">
                <div class="card p-5 bg-indigo-50 border-indigo-100 flex flex-col items-center justify-center text-center">
                    <span class="text-2xl font-black text-indigo-600 leading-none">{{ $client->services->count() }}</span>
                    <span class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mt-2">Missions</span>
                </div>
                <div class="card p-5 bg-orange-50 border-orange-100 flex flex-col items-center justify-center text-center">
                    <span class="text-2xl font-black text-orange-600 leading-none">{{ $client->services->where('status','ongoing')->count() }}</span>
                    <span class="text-[10px] font-black text-orange-400 uppercase tracking-widest mt-2">En cours</span>
                </div>
            </div>
        </div>

        <!-- Main Content: Service History -->
        <div class="lg:col-span-3">
            <div class="card overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-black text-gray-900">Historique des missions</h3>
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ $client->services->count() }} au total</span>
                        <a href="{{ route('services.create', ['client_id' => $client->id]) }}" class="btn btn-primary btn-sm">Nouvelle mission</a>
                    </div>
                </div>
                
                @if($client->services->count())
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="pl-8">Intitulé de la mission</th>
                                <th>Expert assigné</th>
                                <th>Dates</th>
                                <th class="text-right">Budget</th>
                                <th class="text-center">Statut</th>
                                <th class="pr-8 text-right"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($client->services as $service)
                            <tr class="group">
                                <td class="pl-8">
                                    <div class="font-bold text-gray-950 group-hover:text-indigo-600 transition-colors">{{ $service->title }}</div>
                                    @if($service->description)
                                    <div class="text-[11px] text-slate-400 line-clamp-1 mt-1 font-medium">{{ $service->description }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-black text-[10px]">
                                            {{ strtoupper(substr($service->prestataire->user->name ?? '?', 0, 1)) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('prestataires.show', $service->prestataire) }}" class="text-sm font-bold text-gray-900 hover:text-indigo-600 transition-colors">
                                                {{ $service->prestataire->user->name ?? 'Expert' }}
                                            </a>
                                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $service->prestataire->specialty }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-xs font-bold text-slate-600">{{ $service->start_date->format('d/m/Y') }}</div>
                                    @if($service->end_date)
                                    <div class="text-[10px] text-slate-400 mt-0.5">→ {{ $service->end_date->format('d/m/Y') }}</div>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <span class="text-sm font-black text-indigo-950">{{ number_format($service->amount, 0, ',', ' ') }} €</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $service->status_badge_class }}">{{ ucfirst($service->status) }}</span>
                                </td>
                                <td class="pr-8 text-right">
                                    <a href="{{ route('services.show', $service) }}" class="p-2 text-slate-300 hover:text-indigo-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="py-24 text-center">
                    <div class="w-20 h-20 rounded-3xl bg-slate-50 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h4 class="text-xl font-black text-gray-900 mb-2">Historique vide</h4>
                    <p class="text-sm text-slate-500 max-w-xs mx-auto">Ce client n'a pas encore de missions enregistrées dans le système.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
