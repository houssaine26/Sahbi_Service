@extends('layouts.app')
@section('title','Prestataires')
@section('page-title','Prestataires')

@section('content')

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h2 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;">Tous les prestataires</h2>
        <p style="font-size:14px;color:#64748b;margin-top:3px;">{{ $prestataires->total() }} prestataire(s) enregistrÃ©(s)</p>
    </div>
    <a href="{{ route('prestataires.create') }}" class="btn btn-primary">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
        Nouveau prestataire
    </a>
</div>

<form method="GET" class="filter-bar">
    <div class="search-wrap">
        <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input class="search-input" name="search" placeholder="Nom, email, spÃ©cialitÃ©âDH¦" value="{{ request('search') }}">
    </div>
    <select name="availability" class="filter-select">
        <option value="">ðŸŸ¢ Toutes disponibilitÃ©s</option>
        <option value="available"   {{ request('availability')=='available'   ?'selected':'' }}>âœ… Disponible</option>
        <option value="busy"        {{ request('availability')=='busy'        ?'selected':'' }}>â³ OccupÃ©</option>
        <option value="unavailable" {{ request('availability')=='unavailable' ?'selected':'' }}>âŒ Indisponible</option>
    </select>
    <select name="sort" class="filter-select">
        <option value="">â†• Trier par</option>
        <option value="rate_asc"  {{ request('sort')=='rate_asc'  ?'selected':'' }}>ðŸ’° Tarif croissant</option>
        <option value="rate_desc" {{ request('sort')=='rate_desc' ?'selected':'' }}>ðŸ’° Tarif dÃ©croissant</option>
        <option value="missions"  {{ request('sort')=='missions'  ?'selected':'' }}>ðŸ“‹ Nb. missions</option>
    </select>
    <button type="submit" class="btn btn-outline">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
        Filtrer
    </button>
    @if(request('search')||request('availability')||request('sort'))
    <a href="{{ route('prestataires.index') }}" class="btn btn-ghost">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        Effacer
    </a>
    @endif
</form>

@if($prestataires->count())
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:24px;">
    @foreach($prestataires as $p)
    <div class="card" style="transition:transform .15s,box-shadow .15s;" onmouseenter="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 32px rgba(0,0,0,0.09)'" onmouseleave="this.style.transform='';this.style.boxShadow=''">
        <div style="padding:22px;">
            {{-- Header --}}
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:18px;">
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:50px;height:50px;border-radius:14px;background:linear-gradient(135deg,#2563eb,#1d4ed8);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Syne',sans-serif;font-weight:800;font-size:20px;flex-shrink:0;box-shadow:0 4px 12px rgba(37,99,235,0.25);">
                        {{ strtoupper(substr($p->name,0,1)) }}
                    </div>
                    <div>
                        <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:15px;line-height:1.2;">{{ $p->name }}</div>
                        <div style="margin-top:5px;"><span class="spec-tag">{{ $p->specialty }}</span></div>
                    </div>
                </div>
                <span class="badge {{ $p->availability_badge }}">{{ ucfirst($p->availability) }}</span>
            </div>

            {{-- Stats grid --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
                <div style="background:var(--muted);border-radius:9px;padding:11px 13px;">
                    <div style="display:flex;align-items:center;gap:5px;font-size:10px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:#64748b;margin-bottom:3px;">
                        <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        Tarif /h
                    </div>
                    <div style="font-family:'Syne',sans-serif;font-weight:800;font-size:17px;">{{ number_format($p->hourly_rate,0,',',' ') }} â‚¬</div>
                </div>
                <div style="background:var(--muted);border-radius:9px;padding:11px 13px;">
                    <div style="display:flex;align-items:center;gap:5px;font-size:10px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:#64748b;margin-bottom:3px;">
                        <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
                        Missions
                    </div>
                    <div style="font-family:'Syne',sans-serif;font-weight:800;font-size:17px;">{{ $p->services_count }}</div>
                </div>
            </div>

            <div style="font-size:12px;color:#94a3b8;margin-bottom:16px;display:flex;align-items:center;gap:5px;">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                {{ $p->email }}
            </div>

            {{-- Action buttons with icons --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                <a href="{{ route('prestataires.show',$p) }}" class="btn btn-outline btn-sm" style="justify-content:center;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    Profil
                </a>
                <a href="{{ route('services.create') }}?prestataire_id={{ $p->id }}" class="btn btn-primary btn-sm" style="justify-content:center;">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                    Mission
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($prestataires->hasPages())
<div style="display:flex;align-items:center;justify-content:space-between;">
    <span style="font-size:13px;color:#64748b;">{{ $prestataires->firstItem() }}âDH“{{ $prestataires->lastItem() }} sur {{ $prestataires->total() }}</span>
    <div class="pagination">
        @if($prestataires->onFirstPage())<span class="page-link disabled">âDH¹</span>
        @else<a href="{{ $prestataires->previousPageUrl() }}" class="page-link">âDH¹</a>@endif
        @foreach($prestataires->getUrlRange(1,$prestataires->lastPage()) as $pg=>$url)
        <a href="{{ $url }}" class="page-link {{ $pg==$prestataires->currentPage()?'active':'' }}">{{ $pg }}</a>
        @endforeach
        @if($prestataires->hasMorePages())<a href="{{ $prestataires->nextPageUrl() }}" class="page-link">âDHº</a>
        @else<span class="page-link disabled">âDHº</span>@endif
    </div>
</div>
@endif

@else
<div class="card"><div class="empty-state">
    <svg class="empty-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
    <h3>Aucun prestataire trouvÃ©</h3>
    <p>{{ request()->anyFilled(['search','availability']) ? 'Essayez d\'autres critÃ¨res.' : 'Ajoutez votre premier prestataire.' }}</p>
    <div style="margin-top:20px;"><a href="{{ route('prestataires.create') }}" class="btn btn-primary">Ajouter un prestataire</a></div>
</div></div>
@endif

@endsection

