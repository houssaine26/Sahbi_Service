@extends('layouts.app')
@section('title','Tableau de bord')
@section('page-title','Tableau de bord')

@section('content')

{{-- Quick-action icon buttons (large, accessible) --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:32px;">
    <a href="{{ route('services.create') }}" class="icon-btn" style="border-color:rgba(255,107,53,0.3);background:#fff9f7;color:#ff6b35;padding:22px 16px;">
        <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/>
        </svg>
        <span>Nouvelle<br>mission</span>
    </a>
    <a href="{{ route('clients.create') }}" class="icon-btn" style="padding:22px 16px;">
        <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <line x1="19" y1="8" x2="19" y2="14"/><line x1="16" y1="11" x2="22" y2="11"/>
        </svg>
        <span>Nouveau<br>client</span>
    </a>
    <a href="{{ route('prestataires.create') }}" class="icon-btn" style="padding:22px 16px;">
        <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <rect x="2" y="7" width="20" height="14" rx="2"/>
            <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
            <line x1="12" y1="12" x2="12" y2="16"/><line x1="10" y1="14" x2="14" y2="14"/>
        </svg>
        <span>Nouveau<br>prestataire</span>
    </a>
    <a href="{{ route('services.index') }}?status=ongoing" class="icon-btn" style="padding:22px 16px;">
        <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="12" r="10"/>
            <polyline points="12 6 12 12 16 14"/>
        </svg>
        <span>Missions<br>en cours</span>
    </a>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:28px;">
    <div class="stat-card c1">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-value">{{ $stats['clients'] }}</div>
                <div class="stat-label">Clients</div>
            </div>
            <div class="stat-icon" style="background:#fff4f0;">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#ff6b35" stroke-width="1.8">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
        </div>
        <div style="margin-top:14px;"><a href="{{ route('clients.index') }}" style="font-size:12px;color:#ff6b35;font-weight:600;text-decoration:none;">Voir tous â†’</a></div>
    </div>

    <div class="stat-card c2">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-value">{{ $stats['prestataires'] }}</div>
                <div class="stat-label">Prestataires</div>
            </div>
            <div class="stat-icon" style="background:#eff6ff;">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#2563eb" stroke-width="1.8">
                    <rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                </svg>
            </div>
        </div>
        <div style="margin-top:14px;"><a href="{{ route('prestataires.index') }}" style="font-size:12px;color:#2563eb;font-weight:600;text-decoration:none;">Voir tous â†’</a></div>
    </div>

    <div class="stat-card c3">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-value">{{ $stats['ongoing'] }}</div>
                <div class="stat-label">En cours</div>
            </div>
            <div class="stat-icon" style="background:#f0fdf4;">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
        </div>
        <div style="margin-top:14px;"><a href="{{ route('services.index') }}?status=ongoing" style="font-size:12px;color:#16a34a;font-weight:600;text-decoration:none;">Voir â†’</a></div>
    </div>

    <div class="stat-card c4">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-value">{{ number_format($stats['total_revenue'],0,',',' ') }} â‚¬</div>
                <div class="stat-label">Chiffre d'affaires</div>
            </div>
            <div class="stat-icon" style="background:#fffbeb;">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#d97706" stroke-width="1.8">
                    <line x1="12" y1="1" x2="12" y2="23"/>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
            </div>
        </div>
        <div style="margin-top:14px;font-size:12px;color:#64748b;">{{ $stats['completed'] }} missions terminÃ©es</div>
    </div>
</div>

{{-- Bottom --}}
<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;">

    <div class="card">
        <div class="card-header">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:32px;height:32px;background:#fff4f0;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="#ff6b35" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <span class="card-title">Missions rÃ©centes</span>
            </div>
            <a href="{{ route('services.index') }}" class="btn btn-ghost btn-sm">Tout voir</a>
        </div>
        @if($recentServices->count())
        <table class="data-table">
            <thead><tr>
                <th>Mission</th><th>Client</th><th>Prestataire</th><th>Montant</th><th>Statut</th>
            </tr></thead>
            <tbody>
                @foreach($recentServices as $s)
                <tr>
                    <td><a href="{{ route('services.show',$s) }}" style="font-weight:600;">{{ $s->title }}</a>
                        <div style="font-size:12px;color:#94a3b8;margin-top:2px;">{{ $s->start_date->format('d/m/Y') }}</div></td>
                    <td><a href="{{ route('clients.show',$s->client) }}">{{ $s->client->name }}</a>
                        @if($s->client->company)<div style="font-size:12px;color:#64748b;">{{ $s->client->company }}</div>@endif</td>
                    <td><a href="{{ route('prestataires.show',$s->prestataire) }}">{{ $s->prestataire->name }}</a>
                        <div style="font-size:12px;color:#64748b;">{{ $s->prestataire->specialty }}</div></td>
                    <td class="amount">{{ number_format($s->amount,0,',',' ') }} â‚¬</td>
                    <td><span class="badge {{ $s->status_badge_class }}">{{ ucfirst($s->status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <svg class="empty-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
            <h3>Aucune mission</h3><p>CrÃ©ez votre premiÃ¨re mission.</p>
        </div>
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">RÃ©partition</span>
        </div>
        <div class="card-body">
            @php $total = array_sum($servicesByStatus); @endphp
            @foreach([['ongoing','En cours','#2563eb'],['pending','En attente','#d97706'],['completed','TerminÃ©s','#16a34a'],['cancelled','AnnulÃ©s','#dc2626']] as [$k,$lbl,$col])
            @php $n=$servicesByStatus[$k]; $pct=$total>0?round($n/$total*100):0; @endphp
            <div style="margin-bottom:18px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                    <span style="font-size:13px;font-weight:500;">{{ $lbl }}</span>
                    <span style="font-family:'Syne',sans-serif;font-weight:700;">{{ $n }}</span>
                </div>
                <div class="progress"><div class="progress-bar" style="width:{{ $pct }}%;background:{{ $col }};"></div></div>
                <div style="font-size:11px;color:#94a3b8;margin-top:3px;">{{ $pct }}%</div>
            </div>
            @endforeach
            <div style="padding-top:14px;border-top:1px solid var(--border);">
                <div style="font-size:12px;color:#64748b;">Total missions</div>
                <div style="font-family:'Syne',sans-serif;font-size:30px;font-weight:800;">{{ $stats['services'] }}</div>
            </div>
        </div>
    </div>

</div>
@endsection

