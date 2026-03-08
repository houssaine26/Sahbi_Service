@extends('layouts.app')
@section('title', $prestataire->user->name ?? 'Expert')

@section('content')
<div class="page-content">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest mb-10">
        <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition-colors">Dashboard</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></nav>
        <a href="{{ route('prestataires.index') }}" class="hover:text-indigo-600 transition-colors">Prestataires</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></nav>
        <span class="text-slate-600">{{ $prestataire->user->name ?? 'Expert' }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10 items-start">
        <!-- Sidebar: Prestataire Profile Card -->
        <div class="lg:col-span-1 space-y-8">
            <div class="card overflow-hidden">
                <div class="p-8 text-center bg-gradient-to-b from-indigo-50 to-white border-b border-gray-100 relative">
                    <a href="{{ route('prestataires.edit', $prestataire) }}" class="absolute top-4 right-4 p-2 text-slate-400 hover:text-orange-600 transition-colors" title="Modifier">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-indigo-600 to-indigo-800 flex items-center justify-center text-white font-black text-3xl shadow-xl shadow-indigo-100 mx-auto mb-6">
                        {{ strtoupper(substr($prestataire->user->name ?? '?', 0, 1)) }}
                    </div>
                    <h2 class="text-xl font-black text-gray-900 leading-tight">{{ $prestataire->user->name ?? 'Expert Sans Nom' }}</h2>
                    <div class="mt-3 inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-indigo-100 text-indigo-700 border border-indigo-200">
                        {{ $prestataire->specialty }}
                    </div>
                    <div class="mt-4 flex justify-center">
                        <span class="badge {{ $prestataire->availability_badge }}">
                            {{ ucfirst($prestataire->availability) }}
                        </span>
                    </div>
                </div>
                <div class="p-8 space-y-6">
                    <div>
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Coordonnées</div>
                        <div class="space-y-4">
                            <div class="flex items-center gap-3 text-sm font-bold text-slate-700">
                                <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                {{ $prestataire->user->email ?? 'N/A' }}
                            </div>
                            @if($prestataire->phone)
                            <div class="flex items-center gap-3 text-sm font-bold text-slate-700">
                                <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                {{ $prestataire->phone }}
                            </div>
                            @endif
                            <div class="flex items-center gap-3 text-sm font-bold text-slate-700">
                                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center text-amber-600">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <span class="text-lg font-black text-indigo-950">{{ number_format($prestataire->hourly_rate, 0, ',', ' ') }} €</span>
                                    <span class="text-[10px] text-slate-400 uppercase tracking-tighter">/ heure</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Membre depuis</div>
                        <div class="text-sm font-bold text-slate-900">{{ $prestataire->created_at->format('d F Y') }}</div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Mini Stats -->
            <div class="grid grid-cols-2 gap-4">
                <div class="card p-5 bg-indigo-50 border-indigo-100 flex flex-col items-center justify-center text-center">
                    <span class="text-2xl font-black text-indigo-600 leading-none">{{ $prestataire->services->count() }}</span>
                    <span class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mt-2">Missions</span>
                </div>
                <div class="card p-5 bg-green-50 border-green-100 flex flex-col items-center justify-center text-center">
                    <span class="text-2xl font-black text-green-600 leading-none">{{ $prestataire->services->where('status','completed')->count() }}</span>
                    <span class="text-[10px] font-black text-green-400 uppercase tracking-widest mt-2">Terminées</span>
                </div>
            </div>
            
            <a href="{{ route('services.create', ['prestataire_id' => $prestataire->id]) }}" class="btn btn-primary w-full justify-center py-4 shadow-xl shadow-indigo-100">
                Lui confier une mission
            </a>
        </div>

        <!-- Main Content: Service History & Tabs -->
        <div class="lg:col-span-3 space-y-8">
            <div class="card overflow-hidden">
                @php
                    $allCount = $prestataire->services->count();
                    $tabs = [
                        'all'       => ['label'=>'Toutes','count'=>$allCount],
                        'ongoing'   => ['label'=>'En cours','count'=>$prestataire->services->where('status','ongoing')->count()],
                        'pending'   => ['label'=>'En attente','count'=>$prestataire->services->where('status','pending')->count()],
                        'completed' => ['label'=>'Terminées','count'=>$prestataire->services->where('status','completed')->count()],
                    ];
                    $activeTab = request('tab','all');
                    $filteredServices = $activeTab === 'all' ? $prestataire->services : $prestataire->services->where('status',$activeTab);
                @endphp
                
                <div class="px-8 pt-6 flex items-center justify-between border-b border-gray-100 bg-gray-50/30">
                    <div class="flex items-center gap-0">
                        @foreach($tabs as $key => $tab)
                        <a href="{{ route('prestataires.show',$prestataire) }}?tab={{ $key }}"
                           class="flex items-center gap-2 px-6 py-4 text-xs font-black uppercase tracking-widest border-b-2 transition-all {{ $activeTab===$key ? 'border-indigo-600 text-indigo-950' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                            {{ $tab['label'] }}
                            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $activeTab===$key ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $tab['count'] }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>

                @if($filteredServices->count())
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="pl-8">Désignation</th>
                                <th>Partenaire Client</th>
                                <th>Dates</th>
                                <th class="text-right">Montant</th>
                                <th class="text-center">Statut</th>
                                <th class="pr-8 text-right"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($filteredServices as $s)
                            <tr class="group">
                                <td class="pl-8">
                                    <div class="font-bold text-gray-950 group-hover:text-indigo-600 transition-colors">{{ $s->title }}</div>
                                    @if($s->description)
                                    <div class="text-[11px] text-slate-400 line-clamp-1 mt-1 font-medium">{{ $s->description }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-orange-100 text-orange-700 flex items-center justify-center font-black text-[10px]">
                                            {{ strtoupper(substr($s->client->user->name ?? '?', 0, 1)) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('clients.show', $s->client) }}" class="text-sm font-bold text-gray-900 hover:text-indigo-600 transition-colors">
                                                {{ $s->client->user->name ?? 'Client' }}
                                            </a>
                                            @if($s->client->company)
                                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $s->client->company }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-xs font-bold text-slate-600">{{ $s->start_date->format('d/m/Y') }}</div>
                                    @if($s->end_date)
                                    <div class="text-[10px] text-slate-400 mt-0.5">→ {{ $s->end_date->format('d/m/Y') }}</div>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <span class="text-sm font-black text-indigo-950">{{ number_format($s->amount, 0, ',', ' ') }} €</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $s->status_badge_class }}">{{ ucfirst($s->status) }}</span>
                                </td>
                                <td class="pr-8 text-right">
                                    <a href="{{ route('services.show', $s) }}" class="p-2 text-slate-300 hover:text-indigo-600 transition-colors">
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
                    <div class="w-20 h-20 rounded-3xl bg-slate-50 flex items-center justify-center mx-auto mb-6 text-slate-200">
                        <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
                    </div>
                    <h4 class="text-xl font-black text-gray-900 mb-2">Aucune mission trouvée</h4>
                    <p class="text-sm text-slate-500 max-w-xs mx-auto">Il n'y a pas de contrats enregistrés pour ce prestataire dans cette catégorie.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
