@extends('layouts.app')
@section('title', $prestataire->name)
@section('page-title', 'Profil Prestataire')

@section('content')
@php $role = Auth::user()->role; @endphp

<x-page-header
    title="{{ $prestataire->name }}"
    :breadcrumbs="[
        ['label' => 'Catalogue', 'url' => route('catalogue.index')],
        ['label' => $prestataire->name],
    ]"
/>

<div style="display:grid;grid-template-columns:340px 1fr;gap:24px;align-items:start;">

    {{-- Profile Card --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        <div class="card" style="overflow:hidden;">
            {{-- Gradient header --}}
            <div style="height:80px;background:linear-gradient(135deg,#6366f1,#8b5cf6);position:relative;">
                <div style="position:absolute;bottom:-32px;left:50%;transform:translateX(-50%);">
                    <div style="width:72px;height:72px;border-radius:18px;background:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 20px rgba(0,0,0,0.12);">
                        <div style="width:64px;height:64px;border-radius:14px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Outfit',sans-serif;font-weight:800;font-size:26px;">
                            {{ strtoupper(substr($prestataire->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </div>

            <div style="padding:48px 24px 24px;text-align:center;">
                <h2 style="font-family:'Outfit',sans-serif;font-size:21px;font-weight:800;">{{ $prestataire->name }}</h2>
                <div style="margin-top:8px;"><span class="spec-tag">{{ $prestataire->specialty }}</span></div>
                <div style="margin-top:10px;"><x-availability-badge :availability="$prestataire->availability" /></div>
            </div>

            {{-- Contact details --}}
            <div style="padding:0 24px 24px;display:flex;flex-direction:column;gap:14px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:34px;height:34px;background:#eff6ff;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#6366f1" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div><div class="detail-label">Email</div><div style="font-size:14px;">{{ $prestataire->email }}</div></div>
                </div>
                @if($prestataire->phone)
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:34px;height:34px;background:#f0fdf4;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#10b981" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 1.62 4.35 2 2 0 0 1 3.59 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.06 6.06l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </div>
                    <div><div class="detail-label">Téléphone</div><div style="font-size:14px;">{{ $prestataire->phone }}</div></div>
                </div>
                @endif
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:34px;height:34px;background:#faf5ff;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#8b5cf6" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <div>
                        <div class="detail-label">Tarif horaire</div>
                        <div style="font-family:'Outfit',sans-serif;font-size:20px;font-weight:800;">{{ number_format($prestataire->hourly_rate, 2, ',', ' ') }} DH<span style="font-size:13px;color:#64748b;font-family:'Inter',sans-serif;font-weight:400;"> /h</span></div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:34px;height:34px;background:#fef3c7;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#f59e0b" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <div><div class="detail-label">Membre depuis</div><div style="font-size:14px;">{{ $prestataire->created_at->format('d/m/Y') }}</div></div>
                </div>
            </div>
        </div>

        {{-- Stats mini cards --}}
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
            <div style="background:#fff;border:1.5px solid var(--border);border-radius:12px;padding:16px;text-align:center;">
                <div style="font-family:'Outfit',sans-serif;font-size:26px;font-weight:800;">{{ $prestataire->services_count }}</div>
                <div style="font-size:11px;color:#64748b;margin-top:3px;font-weight:600;">Total</div>
            </div>
            <div style="background:#fff;border:1.5px solid var(--border);border-radius:12px;padding:16px;text-align:center;">
                <div style="font-family:'Outfit',sans-serif;font-size:26px;font-weight:800;color:var(--accent);">{{ $prestataire->ongoing_count }}</div>
                <div style="font-size:11px;color:#64748b;margin-top:3px;font-weight:600;">En cours</div>
            </div>
            <div style="background:#fff;border:1.5px solid var(--border);border-radius:12px;padding:16px;text-align:center;">
                <div style="font-family:'Outfit',sans-serif;font-size:26px;font-weight:800;color:var(--green);">{{ $prestataire->completed_count }}</div>
                <div style="font-size:11px;color:#64748b;margin-top:3px;font-weight:600;">Terminées</div>
            </div>
        </div>

        {{-- CTA --}}
        @if($role === 'client')
        <a href="{{ route('services.create') }}?prestataire_id={{ $prestataire->id }}" class="btn btn-primary btn-lg" style="justify-content:center;width:100%;">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                <line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/>
            </svg>
            Demander un service
        </a>
        @elseif($role === 'prestataire')
        <div style="background:#eff6ff;border-radius:12px;padding:14px 16px;font-size:13px;color:#1d4ed8;display:flex;align-items:center;gap:10px;">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
            Vous consultez le profil d'un autre prestataire.
        </div>
        @endif
    </div>

    {{-- Missions / Experience panel --}}
    <div class="card">
        <div class="card-header">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:32px;height:32px;background:#eff6ff;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#6366f1" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <span class="card-title">Expérience & Missions</span>
            </div>
            <span style="font-size:13px;color:#64748b;">{{ $prestataire->services->count() }} mission(s)</span>
        </div>

        @if($prestataire->services->count())
        <table class="data-table">
            <thead><tr>
                <th>Mission</th><th>Client</th><th>Dates</th><th>Montant</th><th>Statut</th>
            </tr></thead>
            <tbody>
                @foreach($prestataire->services->sortByDesc('created_at') as $s)
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $s->title }}</div>
                        @if($s->description)<div style="font-size:12px;color:#64748b;margin-top:2px;">{{ Str::limit($s->description, 50) }}</div>@endif
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#4f46e5);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Outfit',sans-serif;font-weight:800;font-size:11px;flex-shrink:0;">
                                {{ strtoupper(substr($s->client->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:500;">
                                    <a href="{{ route('clients.show', $s->client) }}" style="color:inherit;text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='inherit'">{{ $s->client->name }}</a>
                                </div>
                                @if($s->client->company)<div style="font-size:12px;color:#64748b;">{{ $s->client->company }}</div>@endif
                            </div>
                        </div>
                    </td>
                    <td style="font-size:13px;white-space:nowrap;">
                        {{ $s->start_date->format('d/m/Y') }}
                        @if($s->end_date)<br><span style="color:#64748b;">→ {{ $s->end_date->format('d/m/Y') }}</span>@endif
                    </td>
                    <td><span class="amount">{{ number_format($s->amount, 0, ',', ' ') }} DH</span></td>
                    <td><x-status-badge :status="$s->status" /></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state" style="padding:40px 20px;">
            <svg class="empty-icon" style="width:48px;height:48px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
            <h3>Aucune mission encore</h3>
            <p>Ce prestataire n'a pas encore réalisé de mission.</p>
            <div style="margin-top:16px;">
                <a href="{{ route('services.create') }}?prestataire_id={{ $prestataire->id }}" class="btn btn-primary btn-sm">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                    Lui confier une mission
                </a>
            </div>
        </div>
        @endif
    </div>

</div>

@endsection
