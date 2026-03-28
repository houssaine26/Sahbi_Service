@extends('layouts.app')
@section('title', 'Nos Prestataires')
@section('page-title', 'Catalogue')

@section('content')
@php $role = Auth::user()->role; @endphp

{{-- Hero header --}}
<div style="background:linear-gradient(135deg,#6366f1 0%,#8b5cf6 50%,#4f46e5 100%);border-radius:18px;padding:36px 40px;margin-bottom:32px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,0.05);"></div>
    <div style="position:absolute;bottom:-60px;right:80px;width:140px;height:140px;border-radius:50%;background:rgba(255,255,255,0.04);"></div>
    <div style="position:relative;">
        <h1 style="font-family:'Outfit',sans-serif;font-size:28px;font-weight:800;color:#fff;margin-bottom:6px;">
            <a href="{{ url()->current() }}" style="text-decoration:none; color:inherit; transition:opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">Nos Prestataires</a>
        </h1>
        <p style="color:rgba(255,255,255,0.7);font-size:15px;">Trouvez l'expert idéal pour votre prochain projet</p>
        <div style="display:flex;gap:20px;margin-top:20px;">
            <div style="background:rgba(255,255,255,0.12);border-radius:10px;padding:12px 20px;text-align:center;backdrop-filter:blur(4px);">
                <div style="font-family:'Outfit',sans-serif;font-size:26px;font-weight:800;color:#fff;">{{ $prestataires->total() }}</div>
                <div style="font-size:11px;color:rgba(255,255,255,0.6);font-weight:600;text-transform:uppercase;letter-spacing:1px;">Experts</div>
            </div>
            <div style="background:rgba(255,255,255,0.12);border-radius:10px;padding:12px 20px;text-align:center;backdrop-filter:blur(4px);">
                <div style="font-family:'Outfit',sans-serif;font-size:26px;font-weight:800;color:#fff;">{{ $specialties->count() }}</div>
                <div style="font-size:11px;color:rgba(255,255,255,0.6);font-weight:600;text-transform:uppercase;letter-spacing:1px;">Spécialités</div>
            </div>
        </div>
    </div>
</div>

{{-- Search & Filter --}}
<form method="GET" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:28px;background:#fff;border:1px solid var(--border);border-radius:14px;padding:16px 20px;">
    <div class="search-wrap" style="flex:1;min-width:220px;">
        <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input class="search-input" name="search" placeholder="Rechercher par nom ou spécialité…" value="{{ request('search') }}" style="width:100%;">
    </div>
    <select name="availability" class="filter-select">
        <option value="">Toutes disponibilités</option>
        @foreach($availabilities as $key => $label)
        <option value="{{ $key }}" {{ request('availability') == $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <select name="specialty" class="filter-select">
        <option value="">Toutes spécialités</option>
        @foreach($specialties as $spec)
        <option value="{{ $spec }}" {{ request('specialty') == $spec ? 'selected' : '' }}>{{ $spec }}</option>
        @endforeach
    </select>
    <select name="sort" class="filter-select">
        <option value="">Trier par</option>
        <option value="rate_asc"  {{ request('sort') == 'rate_asc'  ? 'selected' : '' }}>Tarif croissant</option>
        <option value="rate_desc" {{ request('sort') == 'rate_desc' ? 'selected' : '' }}>Tarif décroissant</option>
        <option value="missions"  {{ request('sort') == 'missions'  ? 'selected' : '' }}>Plus d'expérience</option>
    </select>
    <button type="submit" class="btn btn-primary">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
        Filtrer
    </button>
    @if(request()->anyFilled(['search','availability','specialty','sort']))
    <a href="{{ route('catalogue.index') }}" class="btn btn-ghost">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        Effacer
    </a>
    @endif
</form>

<div style="font-size:13px;color:#64748b;margin-bottom:20px;display:flex;align-items:center;gap:8px;">
    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
    <strong>{{ $prestataires->total() }}</strong> prestataire(s) disponible(s)
</div>

@if($prestataires->count())
{{-- Article card grid --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:24px;margin-bottom:32px;">
    @foreach($prestataires as $p)
    @php
        $availColor = match($p->availability) {
            'available'   => ['bg'=>'#dcfce7','txt'=>'#166534','dot'=>'#16a34a','label'=>'Disponible'],
            'busy'        => ['bg'=>'#fef9c3','txt'=>'#854d0e','dot'=>'#d97706','label'=>'Occupé'],
            'unavailable' => ['bg'=>'#fee2e2','txt'=>'#991b1b','dot'=>'#dc2626','label'=>'Indisponible'],
            default       => ['bg'=>'#f1f5f9','txt'=>'#64748b','dot'=>'#94a3b8','label'=>$p->availability],
        };
        $initials = strtoupper(substr($p->name, 0, 1));
        $gradients = ['#6366f1,#8b5cf6','#0ea5e9,#6366f1','#10b981,#0ea5e9','#f59e0b,#ef4444','#ec4899,#8b5cf6','#06b6d4,#10b981'];
        $grad = $gradients[$p->id % count($gradients)];
    @endphp
    <article style="background:#fff;border:1px solid var(--border);border-radius:18px;overflow:hidden;transition:transform .2s ease,box-shadow .2s ease;display:flex;flex-direction:column;"
        onmouseenter="this.style.transform='translateY(-5px)';this.style.boxShadow='0 16px 48px rgba(99,102,241,0.14)'"
        onmouseleave="this.style.transform='';this.style.boxShadow=''">

        {{-- Colored top strip + avatar --}}
        <div style="height:72px;background:linear-gradient(135deg,{{ $grad }});position:relative;flex-shrink:0;">
            <div style="position:absolute;top:0;right:0;bottom:0;left:0;background:url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%22100%22><circle cx=%2280%22 cy=%2220%22 r=%2260%22 fill=%22rgba(255,255,255,0.06)%22/></svg>') no-repeat center;background-size:cover;"></div>
            {{-- Availability pill top-right --}}
            <div style="position:absolute;top:12px;right:14px;background:{{ $availColor['bg'] }};color:{{ $availColor['txt'] }};padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;display:flex;align-items:center;gap:5px;">
                <span style="width:6px;height:6px;border-radius:50%;background:{{ $availColor['dot'] }};display:inline-block;"></span>
                {{ $availColor['label'] }}
            </div>
            {{-- Avatar --}}
            <div style="position:absolute;bottom:-28px;left:24px;width:56px;height:56px;border-radius:16px;background:#fff;display:flex;align-items:center;justify-content:center;color:var(--ink);box-shadow:0 6px 16px rgba(0,0,0,0.08);border:2px solid #fff;">
                <div style="transform:scale(1.2);"><x-prestataire-icon :specialty="$p->specialty" /></div>
            </div>
        </div>

        {{-- Card body --}}
        <div style="padding:40px 24px 24px;flex:1;display:flex;flex-direction:column;">
            {{-- Name & Specialty --}}
            <div style="margin-bottom:16px;">
                <div style="font-family:'Outfit',sans-serif;font-weight:800;font-size:18px;line-height:1.2;margin-bottom:8px;">{{ $p->name }}</div>
                <span style="display:inline-block;padding:4px 12px;background:#eff6ff;color:#1d4ed8;border-radius:20px;font-size:12px;font-weight:700;letter-spacing:0.3px;">{{ $p->specialty }}</span>
            </div>

            {{-- Stats row --}}
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-bottom:16px;">
                <div style="background:var(--muted);border-radius:10px;padding:10px;text-align:center;">
                    <div style="font-family:'Outfit',sans-serif;font-weight:800;font-size:20px;color:#6366f1;">{{ number_format($p->hourly_rate, 0) }}</div>
                    <div style="font-size:10px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-top:2px;">DH/h</div>
                </div>
                <div style="background:var(--muted);border-radius:10px;padding:10px;text-align:center;">
                    <div style="font-family:'Outfit',sans-serif;font-weight:800;font-size:20px;">{{ $p->services_count }}</div>
                    <div style="font-size:10px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-top:2px;">Missions</div>
                </div>
                <div style="background:var(--muted);border-radius:10px;padding:10px;text-align:center;">
                    <div style="font-family:'Outfit',sans-serif;font-weight:800;font-size:20px;color:#10b981;">{{ $p->completed_count }}</div>
                    <div style="font-size:10px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-top:2px;">Terminées</div>
                </div>
            </div>

            {{-- Contact info --}}
            <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:20px;">
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#64748b;">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    {{ $p->email }}
                </div>
                @if($p->phone)
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#64748b;">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 1.62 4.35 2 2 0 0 1 3.59 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.06 6.06l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    {{ $p->phone }}
                </div>
                @endif
            </div>

            {{-- Action buttons at bottom --}}
            <div style="margin-top:auto;display:grid;grid-template-columns:1fr {{ ($role === 'client') ? '1fr' : '' }};gap:8px;">
                <a href="{{ route('catalogue.show', $p) }}" class="btn btn-outline btn-sm" style="justify-content:center;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    Voir le profil
                </a>
                @if($role === 'client')
                <a href="{{ route('services.create') }}?prestataire_id={{ $p->id }}" class="btn btn-primary btn-sm" style="justify-content:center;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                    Demander
                </a>
                @endif
            </div>
        </div>
    </article>
    @endforeach
</div>

@if($prestataires->hasPages())
<div style="display:flex;align-items:center;justify-content:space-between;">
    <span style="font-size:13px;color:#64748b;">{{ $prestataires->firstItem() }}–{{ $prestataires->lastItem() }} sur {{ $prestataires->total() }}</span>
    <div class="pagination">
        @if($prestataires->onFirstPage())<span class="page-link disabled">‹</span>
        @else<a href="{{ $prestataires->previousPageUrl() }}" class="page-link">‹</a>@endif
        @foreach($prestataires->getUrlRange(1, $prestataires->lastPage()) as $pg => $url)
        <a href="{{ $url }}" class="page-link {{ $pg == $prestataires->currentPage() ? 'active' : '' }}">{{ $pg }}</a>
        @endforeach
        @if($prestataires->hasMorePages())<a href="{{ $prestataires->nextPageUrl() }}" class="page-link">›</a>
        @else<span class="page-link disabled">›</span>@endif
    </div>
</div>
@endif

@else
<div class="card"><div class="empty-state">
    <svg class="empty-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
    <h3>Aucun prestataire trouvé</h3>
    <p>{{ request()->anyFilled(['search','availability','specialty']) ? "Essayez d'autres critères." : 'Aucun prestataire n\'est encore inscrit.' }}</p>
</div></div>
@endif

@endsection
