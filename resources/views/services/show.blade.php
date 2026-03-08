@extends('layouts.app')

@section('title', $service->title)
@section('page-title', 'DÃ©tail mission')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="breadcrumb-sep">âDHº</span>
    <a href="{{ route('services.index') }}">Services</a>
    <span class="breadcrumb-sep">âDHº</span>
    <span>{{ $service->title }}</span>
</div>

{{-- Service header --}}
<div class="card" style="margin-bottom:24px;">
    <div style="padding:28px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;">
            <div>
                <h1 style="font-family:'Syne',sans-serif;font-size:26px;font-weight:800;margin-bottom:8px;">{{ $service->title }}</h1>
                <div style="display:flex;align-items:center;gap:10px;"><span class="badge {{ $service->status_badge_class }}" style="font-size:13px;padding:5px 14px;">{{ ucfirst($service->status) }}</span><a href="{{ route('services.edit', $service) }}" class="btn btn-outline" style="font-size:12px;padding:6px 12px;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Modifier</a></div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:12px;color:#64748b;margin-bottom:4px;">Montant total</div>
                <div style="font-family:'Syne',sans-serif;font-size:36px;font-weight:800;color:#0f0e17;">
                    {{ number_format($service->amount, 2, ',', ' ') }} â‚¬
                </div>
            </div>
        </div>

        @if($service->description)
        <div style="background:#f8f7f5;border-radius:10px;padding:18px;margin-bottom:20px;">
            <div class="detail-label" style="margin-bottom:8px;">Description</div>
            <p style="font-size:15px;line-height:1.6;color:#374151;">{{ $service->description }}</p>
        </div>
        @endif

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
            <div>
                <div class="detail-label">Date de dÃ©but</div>
                <div class="detail-value">{{ $service->start_date->format('d MMMM Y') }}</div>
                <div style="font-size:13px;color:#64748b;">{{ $service->start_date->format('d/m/Y') }}</div>
            </div>
            <div>
                <div class="detail-label">Date de fin</div>
                @if($service->end_date)
                <div class="detail-value">{{ $service->end_date->format('d/m/Y') }}</div>
                @if($service->duration_days !== null)
                <div style="font-size:13px;color:#64748b;">{{ $service->duration_days }} jours</div>
                @endif
                @else
                <div class="detail-value" style="color:#64748b;">Non dÃ©finie</div>
                <div style="font-size:13px;color:#94a3b8;">En coursâDH¦</div>
                @endif
            </div>
            <div>
                <div class="detail-label">CrÃ©Ã© le</div>
                <div class="detail-value">{{ $service->created_at->format('d/m/Y') }}</div>
                <div style="font-size:13px;color:#64748b;">{{ $service->created_at->diffForHumans() }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Client + Prestataire --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

    {{-- Client --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Client</span>
            <a href="{{ route('clients.show', $service->client) }}" class="btn btn-ghost" style="font-size:12px;">Voir profil â†’</a>
        </div>
        <div style="padding:24px;">
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
                <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#ff6b35,#e55a28);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Syne',sans-serif;font-weight:800;font-size:22px;flex-shrink:0;">
                    {{ strtoupper(substr($service->client->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px;">{{ $service->client->name }}</div>
                    @if($service->client->company)
                    <div style="font-size:13px;color:#64748b;">{{ $service->client->company }}</div>
                    @endif
                </div>
            </div>
            <div style="display:grid;gap:12px;">
                <div>
                    <div class="detail-label">Email</div>
                    <div style="font-size:14px;">{{ $service->client->email }}</div>
                </div>
                @if($service->client->phone)
                <div>
                    <div class="detail-label">TÃ©lÃ©phone</div>
                    <div style="font-size:14px;">{{ $service->client->phone }}</div>
                </div>
                @endif
                @if($service->client->address)
                <div>
                    <div class="detail-label">Adresse</div>
                    <div style="font-size:14px;">{{ $service->client->address }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Prestataire --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Prestataire</span>
            <a href="{{ route('prestataires.show', $service->prestataire) }}" class="btn btn-ghost" style="font-size:12px;">Voir profil â†’</a>
        </div>
        <div style="padding:24px;">
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
                <div style="width:56px;height:56px;border-radius:12px;background:linear-gradient(135deg,#2563eb,#1d4ed8);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Syne',sans-serif;font-weight:800;font-size:22px;flex-shrink:0;">
                    {{ strtoupper(substr($service->prestataire->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px;">{{ $service->prestataire->name }}</div>
                    <div style="font-size:13px;color:#64748b;">{{ $service->prestataire->specialty }}</div>
                </div>
            </div>
            <div style="display:grid;gap:12px;">
                <div>
                    <div class="detail-label">Email</div>
                    <div style="font-size:14px;">{{ $service->prestataire->email }}</div>
                </div>
                @if($service->prestataire->phone)
                <div>
                    <div class="detail-label">TÃ©lÃ©phone</div>
                    <div style="font-size:14px;">{{ $service->prestataire->phone }}</div>
                </div>
                @endif
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <div class="detail-label">Tarif horaire</div>
                        <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px;">{{ number_format($service->prestataire->hourly_rate, 2, ',', ' ') }} â‚¬/h</div>
                    </div>
                    <div>
                        <div class="detail-label">DisponibilitÃ©</div>
                        <span class="badge {{ $service->prestataire->availability_badge }}">{{ ucfirst($service->prestataire->availability) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

