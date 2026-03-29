@extends('layouts.app')

@section('title', $service->title)
@section('page-title', 'Détail mission')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="breadcrumb-sep">›</span>
    <a href="{{ route('services.index') }}">Services</a>
    <span class="breadcrumb-sep">›</span>
    <span>{{ $service->title }}</span>
</div>

@php
    $role = Auth::user()->role;
    $userClient = Auth::user()->client;
    $userPrestataire = Auth::user()->prestataire;
    
    $isClientUser = $role === 'client' && $userClient && $service->client_id === $userClient->id;
    $isPrestataireUser = $role === 'prestataire' && $userPrestataire && $service->prestataire_id === $userPrestataire->id;
    
    $canManage = $isClientUser || $isPrestataireUser || $role === 'admin';
@endphp

{{-- Service header --}}
<div class="card" style="margin-bottom:24px;">
    <div style="padding:28px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;">
            <div>
                <h1 style="font-family:'Syne',sans-serif;font-size:26px;font-weight:800;margin-bottom:8px;">{{ $service->title }}</h1>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <span class="badge {{ $service->status_badge_class }}" style="font-size:13px;padding:5px 14px;">{{ ucfirst($service->status) }}</span>
                    @if($role === 'admin' || $isClientUser)
                    <a href="{{ route('services.edit', $service) }}" class="btn btn-outline" style="font-size:12px;padding:6px 12px;">
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Modifier
                    </a>
                    @endif
                    
                    @if($service->status === 'ongoing' && $canManage)
                        <form method="POST" action="{{ route('services.cancel', $service) }}" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir {{ $isClientUser ? 'annuler cette mission' : 'vous désister de cette mission' }} ?');">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-ghost" style="font-size:12px;padding:6px 12px;color:#dc2626;">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> 
                                {{ $isClientUser ? 'Annuler la mission' : 'Se désister' }}
                            </button>
                        </form>

                        @if($isClientUser)
                            <button onclick="document.getElementById('completeModal').style.display='flex';" class="btn btn-primary" style="font-size:12px;padding:6px 12px;">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Terminer
                            </button>
                        @elseif($isPrestataireUser)
                            <form method="POST" action="{{ route('services.complete', $service) }}" style="display:inline;" onsubmit="return confirm('La mission est-elle vraiment terminée de votre côté ?');">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-primary" style="font-size:12px;padding:6px 12px;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Terminer
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:12px;color:#64748b;margin-bottom:4px;">Montant total</div>
                <div style="font-family:'Syne',sans-serif;font-size:36px;font-weight:800;color:#0f0e17;">
                    {{ number_format($service->amount, 2, ',', ' ') }} DH
                </div>
            </div>
        </div>

        @if($service->description)
        <div style="background:#f8fafc;border-radius:10px;padding:18px;margin-bottom:20px;border:1px solid #e2e8f0;">
            <div class="detail-label" style="margin-bottom:8px;">Description</div>
            <p style="font-size:15px;line-height:1.6;color:#334155;">{{ $service->description }}</p>
        </div>
        @endif

        @if($service->image_path)
        <div style="margin-bottom:24px;">
            <div class="detail-label" style="margin-bottom:8px;">Photo / Preuve visuelle</div>
            <a href="{{ Storage::url($service->image_path) }}" target="_blank">
                <img src="{{ Storage::url($service->image_path) }}" alt="Preuve visuelle" style="max-width:100%; border-radius:12px; border:1px solid #e2e8f0; object-fit: cover;">
            </a>
        </div>
        @endif

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
            <div>
                <div class="detail-label">Date de début</div>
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
                <div class="detail-value" style="color:#64748b;">Non définie</div>
                <div style="font-size:13px;color:#94a3b8;">En cours…</div>
                @endif
            </div>
            <div>
                <div class="detail-label">Créé le</div>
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
            <a href="{{ route('clients.show', $service->client) }}" class="btn btn-ghost" style="font-size:12px;">Voir profil →</a>
        </div>
        <div style="padding:24px;">
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
                <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#ff6b35,#e55a28);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Syne',sans-serif;font-weight:800;font-size:22px;flex-shrink:0;">
                    {{ strtoupper(substr($service->client->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px;">
                        <a href="{{ route('clients.show', $service->client) }}" style="color:inherit;text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='inherit'">{{ $service->client->name }}</a>
                    </div>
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
                    <div class="detail-label">Téléphone</div>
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
            @if($service->prestataire)
            <a href="{{ route('catalogue.show', $service->prestataire) }}" class="btn btn-ghost" style="font-size:12px;">Voir profil →</a>
            @endif
        </div>
        <div style="padding:24px;">
            @if($service->prestataire)
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
                    <div style="width:56px;height:56px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#4f46e5);display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Outfit',sans-serif;font-weight:800;font-size:20px;flex-shrink:0;">
                        {{ strtoupper(substr($service->prestataire->name, 0, 2)) }}
                    </div>
                    <div>
                        <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px;">
                            <a href="{{ route('catalogue.show', $service->prestataire) }}" style="color:inherit;text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='inherit'">{{ $service->prestataire->name }}</a>
                        </div>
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
                        <div class="detail-label">Téléphone</div>
                        <div style="font-size:14px;">{{ $service->prestataire->phone }}</div>
                    </div>
                    @endif
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div>
                            <div class="detail-label">Tarif horaire</div>
                            <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px;">{{ number_format($service->prestataire->hourly_rate, 2, ',', ' ') }} DH/h</div>
                        </div>
                        <div>
                            <div class="detail-label">Disponibilité</div>
                            <x-availability-badge :availability="$service->prestataire->availability" />
                        </div>
                    </div>
                </div>
            @else
                <div style="text-align:center;padding:20px 0;">
                    <svg style="margin:0 auto 12px;color:#94a3b8;" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    <h3 style="font-family:'Syne',sans-serif;font-weight:700;font-size:18px;margin-bottom:8px;color:var(--ink);">En attente d'un prestataire</h3>
                    <p style="font-size:14px;color:#64748b;margin-bottom:24px;">Cette mission est actuellement ouverte aux candidatures.</p>
                    
                    @if($role === 'prestataire')
                    <form method="POST" action="{{ route('services.accept', $service) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;box-shadow:0 4px 12px rgba(99,102,241,0.2);">
                            Accepter la mission
                        </button>
                    </form>
                    @endif
                </div>
            @endif
        </div>
    </div>

</div>

{{-- Espace de Discussion --}}
@if($service->prestataire_id && ($role === 'admin' || $isClientUser || $isPrestataireUser))
<div class="card" style="margin-top:32px;">
    <div class="card-header" style="background:#fff;border-bottom:1px solid #e2e8f0;padding:20px 24px;border-radius:24px 24px 0 0;">
        <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:36px;height:36px;border-radius:12px;background:#e0e7ff;color:#4f46e5;display:flex;align-items:center;justify-content:center;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            </div>
            <span class="card-title">Espace de discussion</span>
        </div>
    </div>
    
    <div style="padding:24px; height: 400px; overflow-y: auto; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display:flex; flex-direction:column; gap:16px;" id="chat-box">
        @php $messages = $service->messages()->with('user')->oldest()->get(); @endphp
        
        @forelse($messages as $msg)
            @php $isMe = $msg->user_id === Auth::id(); @endphp
            <div style="display:flex; flex-direction: column; align-items: {{ $isMe ? 'flex-end' : 'flex-start' }};">
                <div style="font-size:12px;color:#94a3b8;margin-bottom:4px;font-weight:600;padding:0 8px;">
                    {{ $isMe ? 'Vous' : $msg->user->name }} • {{ $msg->created_at->format('d/m H:i') }}
                </div>
                <div style="max-width:85%; padding:14px 18px; font-size:14px; line-height:1.5; font-weight:500; {{ $isMe ? 'background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;border-radius:20px 20px 4px 20px;box-shadow:0 10px 25px rgba(99,102,241,0.2);' : 'background:#fff;border:1px solid #e2e8f0;color:#334155;border-radius:20px 20px 20px 4px;box-shadow:0 4px 12px rgba(0,0,0,0.02);' }}">
                    {!! nl2br(e($msg->content)) !!}
                </div>
            </div>
        @empty
            <div style="margin:auto;text-align:center;color:#94a3b8;">
                <svg style="margin:0 auto 12px;opacity:0.5;" width="42" height="42" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <div style="font-weight:600;font-size:15px;color:#64748b;">Démarrez la conversation</div>
                <div style="font-size:13px;margin-top:4px;">Posez vos questions ou planifiez les détails de l'intervention.</div>
            </div>
        @endforelse
    </div>
    
    @if($role !== 'admin')
    <div style="padding:24px;background:#fff;border-radius:0 0 24px 24px;">
        <form method="POST" action="{{ route('messages.store', $service) }}" style="display:flex;gap:12px;align-items:flex-end;">
            @csrf
            <div style="flex-grow:1;">
                <textarea name="content" required placeholder="Écrivez votre message..." style="width:100%;min-height:50px;max-height:120px;border:1px solid #e2e8f0;background:#f8fafc;border-radius:20px;padding:14px 20px;font-family:'Outfit',sans-serif;font-size:15px;font-weight:500;outline:none;resize:none;transition:all 0.2s;" onfocus="this.style.borderColor='var(--accent)';this.style.background='#fff';this.style.boxShadow='0 4px 12px rgba(99,102,241,0.05)';" onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc';"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="border-radius:50%;width:50px;height:50px;padding:0;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 20px rgba(99,102,241,0.25);flex-shrink:0;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="transform:translateX(2px) translateY(-1px);"><path d="M22 2L11 13M22 2L15 22L11 13L2 9L22 2Z"/></svg>
            </button>
        </form>
    </div>
    @endif
</div>
<script>
    // Auto-scroll chat to bottom
    document.addEventListener("DOMContentLoaded", function() {
        const chatBox = document.getElementById("chat-box");
        if(chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    });
</script>
@endif

{{-- Complete & Rate Modal --}}
@if($isClientUser && $service->status === 'ongoing')
<div id="completeModal" style="display:{{ $errors->has('rating') ? 'flex' : 'none' }};position:fixed;inset:0;background:rgba(15,14,23,0.6);z-index:9999;align-items:center;justify-content:center;backdrop-filter:blur(4px);">
    <div style="background:#fff;border-radius:24px;width:100%;max-width:460px;padding:32px;box-shadow:0 24px 48px rgba(0,0,0,0.15);position:relative;">
        <button onclick="document.getElementById('completeModal').style.display='none';" style="position:absolute;top:20px;right:20px;background:none;border:none;cursor:pointer;color:#94a3b8;">
            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        
        <h2 style="font-family:'Syne',sans-serif;font-weight:800;font-size:24px;color:var(--ink);margin-bottom:8px;text-align:center;">Terminer la mission</h2>
        <p style="text-align:center;color:#64748b;font-size:15px;margin-bottom:24px;">Comment s'est passée votre expérience avec {{ $service->prestataire->name }} ?</p>
        
        <form method="POST" action="{{ route('services.complete', $service) }}">
            @csrf @method('PATCH')
            
            <div style="text-align:center;margin-bottom:24px;">
                <div class="rating-stars" style="display:inline-flex;flex-direction:row-reverse;gap:8px;position:relative;">
                    <input type="radio" id="star5" name="rating" value="5" required style="position:absolute;opacity:0;width:1px;height:1px;" />
                    <label for="star5" style="cursor:pointer;color:#cbd5e1;transition:color 0.2s;"><svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></label>
                    <input type="radio" id="star4" name="rating" value="4" style="position:absolute;opacity:0;width:1px;height:1px;" />
                    <label for="star4" style="cursor:pointer;color:#cbd5e1;transition:color 0.2s;"><svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></label>
                    <input type="radio" id="star3" name="rating" value="3" style="position:absolute;opacity:0;width:1px;height:1px;" />
                    <label for="star3" style="cursor:pointer;color:#cbd5e1;transition:color 0.2s;"><svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></label>
                    <input type="radio" id="star2" name="rating" value="2" style="position:absolute;opacity:0;width:1px;height:1px;" />
                    <label for="star2" style="cursor:pointer;color:#cbd5e1;transition:color 0.2s;"><svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></label>
                    <input type="radio" id="star1" name="rating" value="1" style="position:absolute;opacity:0;width:1px;height:1px;" />
                    <label for="star1" style="cursor:pointer;color:#cbd5e1;transition:color 0.2s;"><svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></label>
                </div>
                @error('rating')
                    <div style="color:#ef4444;font-size:13px;font-weight:600;margin-top:8px;">{{ $message }}</div>
                @enderror
            </div>
            
            <style>
                .rating-stars label:hover,
                .rating-stars label:hover ~ label,
                .rating-stars input:checked ~ label {
                    color: #f59e0b !important;
                }
            </style>
            
            <div style="margin-bottom:24px;">
                <label style="display:block;font-size:14px;font-weight:700;margin-bottom:8px;color:var(--ink);">Avis (Optionnel)</label>
                <textarea name="review" rows="3" placeholder="Laissez un mot pour recommander ce prestataire..." style="width:100%;border:1px solid #e2e8f0;border-radius:12px;padding:12px 16px;font-family:inherit;font-size:15px;resize:none;outline:none;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='#e2e8f0'"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:16px;">
                Valider et envoyer
            </button>
        </form>
    </div>
</div>
@endif

@endsection
