@extends('layouts.app')
@section('title','Tableau de bord')
@section('page-title','Tableau de bord')

@section('content')

{{-- Top Summary Cards --}}
@php $role = Auth::user()->role; @endphp
<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:24px;margin-bottom:40px;">

    @if($role === 'client' || $role === 'admin')
    <div style="background:linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);border-radius:24px;padding:32px 24px;position:relative;overflow:hidden;display:flex;flex-direction:column;align-items:center;text-align:center;box-shadow:0 12px 32px rgba(255, 152, 0, 0.15);border:1px solid #fff;transition:transform 0.2s;" onmouseenter="this.style.transform='translateY(-4px)'" onmouseleave="this.style.transform='none'">
        <div style="width:56px;height:56px;background:rgba(255,255,255,0.6);border-radius:16px;display:flex;align-items:center;justify-content:center;margin-bottom:16px;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
            <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#f59e0b" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/></svg>
        </div>
        <div style="font-family:'Outfit',sans-serif;font-size:18px;font-weight:800;color:#854d0e;margin-bottom:16px;">+ Nouvelle mission</div>
        <a href="{{ route('services.create') }}" style="background:linear-gradient(135deg, #f59e0b, #d97706);color:#fff;text-decoration:none;padding:10px 32px;border-radius:24px;font-size:14px;font-weight:700;box-shadow:0 6px 16px rgba(245, 158, 11, 0.3);transition:transform 0.2s;" onmouseenter="this.style.transform='scale(1.05)'" onmouseleave="this.style.transform='none'">Créer</a>
    </div>
    @endif

    <div style="background:linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);border-radius:24px;padding:32px 24px;position:relative;overflow:hidden;display:flex;flex-direction:column;align-items:center;text-align:center;box-shadow:0 12px 32px rgba(99, 102, 241, 0.15);border:1px solid #fff;transition:transform 0.2s;" onmouseenter="this.style.transform='translateY(-4px)'" onmouseleave="this.style.transform='none'">
        <div style="width:56px;height:56px;background:rgba(255,255,255,0.6);border-radius:16px;display:flex;align-items:center;justify-content:center;margin-bottom:12px;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
            <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#4f46e5" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
            <span style="font-family:'Outfit',sans-serif;font-size:36px;font-weight:800;color:#3730a3;line-height:1;">{{ $stats['ongoing'] }}</span>
            <span style="font-weight:700;color:#4338ca;font-size:18px;">Missions<br><span style="font-weight:500;font-size:13px;opacity:0.8;">en cours</span></span>
        </div>
        <a href="{{ route('services.index') }}?status=ongoing" style="font-size:14px;font-weight:700;color:#4f46e5;text-decoration:none;margin-top:auto;">Voir tout ></a>
    </div>

    @if($role === 'admin')
    <div style="background:linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);border-radius:24px;padding:32px 24px;position:relative;overflow:hidden;display:flex;flex-direction:column;align-items:center;text-align:center;box-shadow:0 12px 32px rgba(16, 185, 129, 0.15);border:1px solid #fff;transition:transform 0.2s;" onmouseenter="this.style.transform='translateY(-4px)'" onmouseleave="this.style.transform='none'">
        <div style="width:56px;height:56px;background:rgba(255,255,255,0.6);border-radius:16px;display:flex;align-items:center;justify-content:center;margin-bottom:12px;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
            <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#059669" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
            <span style="font-family:'Outfit',sans-serif;font-size:36px;font-weight:800;color:#166534;line-height:1;">{{ $stats['clients'] }}</span>
            <span style="font-weight:700;color:#15803d;font-size:18px;">Clients</span>
        </div>
        <a href="{{ route('clients.index') }}" style="font-size:14px;font-weight:700;color:#059669;text-decoration:none;margin-top:auto;">Voir tout ></a>
    </div>

    <div style="background:linear-gradient(135deg, #ffedd5 0%, #fed7aa 100%);border-radius:24px;padding:32px 24px;position:relative;overflow:hidden;display:flex;flex-direction:column;align-items:center;text-align:center;box-shadow:0 12px 32px rgba(249, 115, 22, 0.15);border:1px solid #fff;transition:transform 0.2s;" onmouseenter="this.style.transform='translateY(-4px)'" onmouseleave="this.style.transform='none'">
        <div style="width:56px;height:56px;background:rgba(255,255,255,0.6);border-radius:16px;display:flex;align-items:center;justify-content:center;margin-bottom:12px;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
            <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#ea580c" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
        </div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
            <span style="font-family:'Outfit',sans-serif;font-size:36px;font-weight:800;color:#9a3412;line-height:1;">{{ $stats['prestataires'] }}</span>
            <span style="font-weight:700;color:#c2410c;font-size:18px;">Prestataires</span>
        </div>
        <a href="{{ route('prestataires.index') }}" style="font-size:14px;font-weight:700;color:#ea580c;text-decoration:none;margin-top:auto;">Voir tout ></a>
    </div>
    @endif
</div>

{{-- Bottom --}}
<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;">

    <div class="card">
        <div class="card-header">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:32px;height:32px;background:#fff4f0;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="#ff6b35" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <span class="card-title">Missions récentes</span>
            </div>
            <a href="{{ route('services.index') }}" class="btn btn-ghost btn-sm">Tout voir</a>
        </div>
        @if($recentServices->count())
        <table class="data-table">
            <thead><tr>
                <th>Mission</th><th>Client</th><th>Prestataire</th><th>Montant</th><th>Statut</th><th></th>
            </tr></thead>
            <tbody>
                @foreach($recentServices as $s)
                <tr>
                    <td>
                        <a href="{{ route('services.show',$s) }}" style="font-weight:700;color:var(--ink);font-size:14px;">{{ $s->title }}</a>
                        <div style="font-size:12px;color:#94a3b8;margin-top:4px;font-weight:500;">{{ $s->start_date->format('d/m/Y') }}</div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div style="width:36px;height:36px;border-radius:12px;background:linear-gradient(135deg,#8b5cf6,#6366f1);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Outfit',sans-serif;font-weight:800;font-size:14px;box-shadow:0 4px 10px rgba(99,102,241,0.2);">
                                {{ strtoupper(substr($s->client->name, 0, 1)) }}
                            </div>
                            <div>
                                <a href="{{ route('clients.show',$s->client) }}" style="font-weight:700;color:var(--ink);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--ink)'">{{ $s->client->name }}</a>
                                <div style="font-size:12px;color:#64748b;font-weight:500;margin-top:2px;">{{ $s->client->company ?: 'Particulier' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            @if($s->prestataire)
                            <div style="width:36px;height:36px;border-radius:12px;background:#fff;border:1px solid rgba(0,0,0,0.05);display:flex;align-items:center;justify-content:center;color:#475569;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                                <x-prestataire-icon :specialty="$s->prestataire->specialty" />
                            </div>
                            <div>
                                <a href="{{ route('catalogue.show',$s->prestataire) }}" style="font-weight:700;color:var(--ink);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--ink)'">{{ $s->prestataire->name }}</a>
                                <div style="font-size:12px;color:#64748b;font-weight:500;margin-top:2px;">{{ $s->prestataire->specialty }}</div>
                            </div>
                            @else
                            <div style="width:36px;height:36px;border-radius:12px;background:#f8fafc;border:1px dashed #cbd5e1;display:flex;align-items:center;justify-content:center;color:#94a3b8;flex-shrink:0;">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                            </div>
                            <div>
                                <span style="font-weight:700;color:#64748b;font-style:italic;">En attente</span>
                                <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-top:2px;">Ouverte</div>
                            </div>
                            @endif
                        </div>
                    </td>
                    <td class="amount" style="font-size:15px;">{{ number_format($s->amount,0,',',' ') }} DH</td>
                    <td><x-status-badge :status="$s->status" /></td>
                    <td style="text-align:right;">
                        @if($role === 'prestataire' && $s->prestataire_id === null)
                        <form method="POST" action="{{ route('services.accept', $s) }}" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-primary btn-sm" title="Accepter la mission" style="padding:4px 12px;font-size:11px;box-shadow:0 4px 10px rgba(99,102,241,0.2);">
                                Accepter
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <svg class="empty-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
            <h3>Aucune mission</h3><p>Créez votre première mission.</p>
        </div>
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Répartition</span>
        </div>
        <div class="card-body">
            @php
                $total  = $servicesByStatus->sum();
                $colors = ['ongoing'=>'#6366f1','pending'=>'#f59e0b','completed'=>'#10b981','cancelled'=>'#ef4444'];
            @endphp
            @foreach($servicesByStatus as $key => $count)
            @php $pct = $total > 0 ? round($count / $total * 100) : 0; @endphp
            <div style="margin-bottom:18px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                    <span style="font-size:13px;font-weight:500;">{{ config('sa7bi.service_statuses')[$key] ?? $key }}</span>
                    <span style="font-family:'Outfit',sans-serif;font-weight:700;">{{ $count }}</span>
                </div>
                <div class="progress"><div class="progress-bar" style="width:{{ $pct }}%;background:{{ $colors[$key] ?? '#6366f1' }};"></div></div>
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

