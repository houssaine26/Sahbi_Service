@extends('layouts.app')

@section('title', $client->name)
@section('page-title', 'Détail client')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="breadcrumb-sep">âDHº</span>
    <a href="{{ route('clients.index') }}">Clients</a>
    <span class="breadcrumb-sep">âDHº</span>
    <span>{{ $client->name }}</span>
</div>

<div style="display:grid;grid-template-columns:340px 1fr;gap:24px;align-items:start;">

    {{-- Client card --}}
    <div>
        <div class="card" style="margin-bottom:20px;">
            <div style="padding:28px;text-align:center;border-bottom:1px solid #e2ddd7;position:relative;">
                @php $role = Auth::user()->role; @endphp
                @if($role === 'admin')
                <a href="{{ route('clients.edit', $client) }}" class="btn btn-outline" style="position:absolute;top:16px;right:16px;font-size:12px;padding:6px 12px;"><svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Modifier</a>
                @endif
                <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#ff6b35,#e55a28);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Syne',sans-serif;font-weight:800;font-size:28px;margin:0 auto 16px;">
                    {{ strtoupper(substr($client->name, 0, 1)) }}
                </div>
                <h2 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800;">{{ $client->name }}</h2>
                @if($client->company)
                <p style="font-size:14px;color:#64748b;margin-top:4px;">{{ $client->company }}</p>
                @endif
            </div>
            <div style="padding:24px;">
                <div style="margin-bottom:18px;">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">{{ $client->email }}</div>
                </div>
                @if($client->phone)
                <div style="margin-bottom:18px;">
                    <div class="detail-label">Téléphone</div>
                    <div class="detail-value">{{ $client->phone }}</div>
                </div>
                @endif
                @if($client->address)
                <div style="margin-bottom:18px;">
                    <div class="detail-label">Adresse</div>
                    <div class="detail-value" style="font-size:14px;">{{ $client->address }}</div>
                </div>
                @endif
                <div>
                    <div class="detail-label">Inscrit le</div>
                    <div class="detail-value">{{ $client->created_at->format('d/m/Y') }}</div>
                </div>
            </div>
        </div>

        {{-- Mini stats --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div style="background:#fff;border:1px solid #e2ddd7;border-radius:10px;padding:16px;text-align:center;">
                <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:800;">{{ $client->services->count() }}</div>
                <div style="font-size:12px;color:#64748b;margin-top:2px;">Total missions</div>
            </div>
            <div style="background:#fff;border:1px solid #e2ddd7;border-radius:10px;padding:16px;text-align:center;">
                <div style="font-family:'Syne',sans-serif;font-size:28px;font-weight:800;">{{ $client->services->where('status','ongoing')->count() }}</div>
                <div style="font-size:12px;color:#64748b;margin-top:2px;">En cours</div>
            </div>
        </div>
    </div>

    {{-- Services --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Missions de {{ $client->name }}</span>
            <span style="font-size:13px;color:#64748b;">{{ $client->services->count() }} au total</span>
        </div>
        @if($client->services->count())
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mission</th>
                    <th>Prestataire</th>
                    <th>Dates</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($client->services as $service)
                <tr>
                    <td>
                        <div style="font-weight:500;">{{ $service->title }}</div>
                        @if($service->description)
                        <div style="font-size:12px;color:#64748b;">{{ Str::limit($service->description, 50) }}</div>
                        @endif
                    </td>
                    <td>
                        @if($service->prestataire)
                        <a href="{{ route('catalogue.show', $service->prestataire) }}" style="font-size:14px;color:var(--ink);font-weight:600;text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--ink)'">
                            {{ $service->prestataire->name }}
                        </a>
                        <div style="font-size:12px;color:#64748b;">{{ $service->prestataire->specialty }}</div>
                        @else
                        <span style="font-size:13px;color:#94a3b8;font-style:italic;">En attente</span>
                        @endif
                    </td>
                    <td style="font-size:13px;">
                        {{ $service->start_date->format('d/m/Y') }}
                        @if($service->end_date)
                        <br><span style="color:#64748b;">→ {{ $service->end_date->format('d/m/Y') }}</span>
                        @endif
                    </td>
                    <td class="amount">{{ number_format($service->amount, 2, ',', ' ') }}  DH</td>
                    <td><span class="badge {{ $service->status_badge_class }}">{{ ucfirst($service->status) }}</span></td>
                    <td><a href="{{ route('services.show', $service) }}" class="btn btn-ghost" style="font-size:12px;padding:6px 10px;">→</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <h3>Aucune mission</h3>
            <p>Ce client n'a pas encore de services associés.</p>
        </div>
        @endif
    </div>

</div>
@endsection

