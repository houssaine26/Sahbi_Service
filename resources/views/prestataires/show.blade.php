@extends('layouts.app')
@section('title', $prestataire->name)
@section('page-title', 'Profil prestataire')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="breadcrumb-sep">âDHº</span>
    <a href="{{ route('prestataires.index') }}">Prestataires</a>
    <span class="breadcrumb-sep">âDHº</span>
    <span>{{ $prestataire->name }}</span>
</div>

<div style="display:grid;grid-template-columns:360px 1fr;gap:24px;align-items:start;">

    {{-- Profile card --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        <div class="card">
            <div style="padding:28px;text-align:center;border-bottom:1px solid var(--border);background:linear-gradient(180deg,#f0f4ff 0%,#fff 100%);">
                <div style="width:80px;height:80px;border-radius:20px;background:linear-gradient(135deg,#2563eb,#1d4ed8);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Syne',sans-serif;font-weight:800;font-size:32px;margin:0 auto 16px;box-shadow:0 8px 24px rgba(37,99,235,0.3);">
                    {{ strtoupper(substr($prestataire->name,0,1)) }}
                </div>
                <h2 style="font-family:'Syne',sans-serif;font-size:21px;font-weight:800;">{{ $prestataire->name }}</h2>
                <div style="margin-top:8px;"><span class="spec-tag">{{ $prestataire->specialty }}</span></div>
                <div style="margin-top:10px;"><span class="badge {{ $prestataire->availability_badge }}">{{ ucfirst($prestataire->availability) }}</span></div>
            </div>

            <div style="padding:22px;display:flex;flex-direction:column;gap:16px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:34px;height:34px;background:#f0f4ff;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#2563eb" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div><div class="detail-label">Email</div><div style="font-size:14px;">{{ $prestataire->email }}</div></div>
                </div>
                @if($prestataire->phone)
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:34px;height:34px;background:#f0fdf4;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 1.62 4.35 2 2 0 0 1 3.59 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.06 6.06l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </div>
                    <div><div class="detail-label">TÃ©lÃ©phone</div><div style="font-size:14px;">{{ $prestataire->phone }}</div></div>
                </div>
                @endif
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:34px;height:34px;background:#fffbeb;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#d97706" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <div><div class="detail-label">Tarif horaire</div>
                        <div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800;">{{ number_format($prestataire->hourly_rate,2,',',' ') }} â‚¬<span style="font-size:13px;color:#64748b;font-family:'DM Sans',sans-serif;font-weight:400;"> /h</span></div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:34px;height:34px;background:#faf5ff;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#9333ea" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <div><div class="detail-label">Membre depuis</div><div style="font-size:14px;">{{ $prestataire->created_at->format('d/m/Y') }}</div></div>
                </div>
            </div>
        </div>

        {{-- Stats mini --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div style="background:#fff;border:1.5px solid var(--border);border-radius:12px;padding:18px;text-align:center;">
                <div style="font-family:'Syne',sans-serif;font-size:30px;font-weight:800;">{{ $prestataire->services->count() }}</div>
                <div style="font-size:12px;color:#64748b;margin-top:3px;font-weight:500;">Total missions</div>
            </div>
            <div style="background:#fff;border:1.5px solid var(--border);border-radius:12px;padding:18px;text-align:center;">
                <div style="font-family:'Syne',sans-serif;font-size:30px;font-weight:800;color:#16a34a;">{{ $prestataire->services->where('status','completed')->count() }}</div>
                <div style="font-size:12px;color:#64748b;margin-top:3px;font-weight:500;">TerminÃ©es</div>
            </div>
        </div>

        {{-- Action buttons with icons (large, accessible) --}}
        <div style="display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('services.create') }}?prestataire_id={{ $prestataire->id }}" class="btn btn-primary btn-lg" style="justify-content:center;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/>
                </svg>
                Poster une mission
            </a>
            <a href="{{ route('prestataires.edit',$prestataire) }}" class="btn btn-outline" style="justify-content:center;">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                Modifier le profil
            </a>
        </div>

    </div>

    {{-- Missions panel --}}
    <div class="card">
        <div class="card-header">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:32px;height:32px;background:#eff6ff;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#2563eb" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <span class="card-title">Missions de {{ $prestataire->name }}</span>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:13px;color:#64748b;">{{ $prestataire->services->count() }} mission(s)</span>
                <a href="{{ route('services.create') }}?prestataire_id={{ $prestataire->id }}" class="btn btn-secondary btn-sm">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                    Ajouter
                </a>
            </div>
        </div>

        {{-- Status filter tabs --}}
        @php
            $allCount = $prestataire->services->count();
            $tabs = [
                'all'       => ['label'=>'Toutes','count'=>$allCount,'color'=>'#64748b'],
                'ongoing'   => ['label'=>'En cours','count'=>$prestataire->services->where('status','ongoing')->count(),'color'=>'#2563eb'],
                'pending'   => ['label'=>'En attente','count'=>$prestataire->services->where('status','pending')->count(),'color'=>'#d97706'],
                'completed' => ['label'=>'TerminÃ©es','count'=>$prestataire->services->where('status','completed')->count(),'color'=>'#16a34a'],
            ];
            $activeTab = request('tab','all');
            $filteredServices = $activeTab === 'all' ? $prestataire->services : $prestataire->services->where('status',$activeTab);
        @endphp
        <div style="display:flex;gap:0;border-bottom:1.5px solid var(--border);overflow-x:auto;">
            @foreach($tabs as $key => $tab)
            <a href="{{ route('prestataires.show',$prestataire) }}?tab={{ $key }}"
               style="display:flex;align-items:center;gap:7px;padding:14px 20px;font-size:13px;font-weight:600;text-decoration:none;border-bottom:2.5px solid transparent;margin-bottom:-1.5px;white-space:nowrap;color:{{ $activeTab===$key ? '#0f0e17' : '#64748b' }};border-bottom-color:{{ $activeTab===$key ? '#0f0e17' : 'transparent' }};">
                {{ $tab['label'] }}
                <span style="background:{{ $activeTab===$key ? '#0f0e17' : 'var(--muted)' }};color:{{ $activeTab===$key ? '#fff' : '#64748b' }};padding:2px 8px;border-radius:20px;font-size:11px;">{{ $tab['count'] }}</span>
            </a>
            @endforeach
        </div>

        @if($filteredServices->count())
        <table class="data-table">
            <thead><tr>
                <th>Mission</th><th>Client</th><th>Dates</th><th>Montant</th><th>Statut</th><th></th>
            </tr></thead>
            <tbody>
                @foreach($filteredServices as $s)
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $s->title }}</div>
                        @if($s->description)<div style="font-size:12px;color:#64748b;margin-top:2px;">{{ Str::limit($s->description,50) }}</div>@endif
                    </td>
                    <td>
                        <a href="{{ route('clients.show',$s->client) }}" style="font-weight:500;">{{ $s->client->name }}</a>
                        @if($s->client->company)<div style="font-size:12px;color:#64748b;">{{ $s->client->company }}</div>@endif
                    </td>
                    <td style="font-size:13px;white-space:nowrap;">
                        {{ $s->start_date->format('d/m/Y') }}
                        @if($s->end_date)<br><span style="color:#64748b;">â†’ {{ $s->end_date->format('d/m/Y') }}</span>@endif
                    </td>
                    <td><span class="amount">{{ number_format($s->amount,0,',',' ') }} â‚¬</span></td>
                    <td><span class="badge {{ $s->status_badge_class }}">{{ ucfirst($s->status) }}</span></td>
                    <td style="white-space:nowrap;">
                        <a href="{{ route('services.show',$s) }}" class="btn btn-ghost btn-sm" title="Voir">
                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </a>
                        <a href="{{ route('services.edit',$s) }}" class="btn btn-ghost btn-sm" title="Modifier">
                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state" style="padding:40px 20px;">
            <svg class="empty-icon" style="width:48px;height:48px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
            <h3>Aucune mission {{ $activeTab !== 'all' ? 'dans cette catÃ©gorie' : '' }}</h3>
            <div style="margin-top:16px;">
                <a href="{{ route('services.create') }}?prestataire_id={{ $prestataire->id }}" class="btn btn-primary btn-sm">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                    CrÃ©er une mission pour {{ $prestataire->name }}
                </a>
            </div>
        </div>
        @endif
    </div>

</div>
@endsection

