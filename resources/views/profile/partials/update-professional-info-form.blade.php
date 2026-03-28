<section>
    <header style="margin-bottom:32px;">
        <h2 style="font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:var(--ink);margin-bottom:8px;">
            Profil {{ ucfirst(Auth::user()->role) }}
        </h2>
        <p style="font-size:15px;color:#64748b;">
            @if(Auth::user()->role === 'prestataire')
                Mettez à jour vos capacités, tarifs et disponibilité pour le catalogue public.
            @else
                Mettez à jour vos informations de contact et d'entreprise.
            @endif
        </p>
    </header>

    <form method="post" action="{{ route('profile.update-professional') }}">
        @csrf
        @method('patch')

        @if(Auth::user()->role === 'prestataire')
        @php $p = Auth::user()->prestataire; @endphp
        <div class="nexus-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px;">
            <div style="grid-column: 1 / -1;">
                <label class="nexus-form-label">Spécialité Principale <span style="color:#ef4444">*</span></label>
                <input class="nexus-form-input" name="specialty" type="text" value="{{ old('specialty', $p->specialty ?? '') }}" required placeholder="Ex: Plomberie générale">
                @error('specialty') <p class="nexus-form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="nexus-form-label">Tarif Horaire (DH/h) <span style="color:#ef4444">*</span></label>
                <input class="nexus-form-input" name="hourly_rate" type="number" step="0.5" value="{{ old('hourly_rate', $p->hourly_rate ?? '0') }}" required placeholder="150" style="font-family:'Syne',sans-serif;">
                @error('hourly_rate') <p class="nexus-form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="nexus-form-label">Disponibilité Actuelle <span style="color:#ef4444">*</span></label>
                <select class="nexus-form-select" name="availability" style="padding:13px 20px;height:52px;font-size:16px;">
                    <option value="available" {{ old('availability', $p->availability ?? '') == 'available' ? 'selected' : '' }}>🟢 Disponible</option>
                    <option value="busy" {{ old('availability', $p->availability ?? '') == 'busy' ? 'selected' : '' }}>🟠 Occupé(e)</option>
                    <option value="unavailable" {{ old('availability', $p->availability ?? '') == 'unavailable' ? 'selected' : '' }}>🔴 Indisponible</option>
                </select>
                @error('availability') <p class="nexus-form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="nexus-form-label">Numéro de téléphone</label>
                <input class="nexus-form-input" name="phone" type="text" value="{{ old('phone', $p->phone ?? '') }}" placeholder="+212 6 00 00 00 00">
                @error('phone') <p class="nexus-form-error">{{ $message }}</p> @enderror
            </div>
            
            <div style="grid-column: 1 / -1;">
                <label class="nexus-form-label">Description / Bio</label>
                <textarea class="nexus-form-textarea" name="description" rows="3" placeholder="Parlez-nous de votre expérience...">{{ old('description', $p->description ?? '') }}</textarea>
                @error('description') <p class="nexus-form-error">{{ $message }}</p> @enderror
            </div>
        </div>
        @else
        @php $c = Auth::user()->client; @endphp
        <div class="nexus-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px;">
            <div>
                <label class="nexus-form-label">Nom de l'entreprise (Optionnel)</label>
                <input class="nexus-form-input" name="company" type="text" value="{{ old('company', $c->company ?? '') }}" placeholder="Ma Société SARL">
                @error('company') <p class="nexus-form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="nexus-form-label">Numéro de téléphone</label>
                <input class="nexus-form-input" name="phone" type="text" value="{{ old('phone', $c->phone ?? '') }}" placeholder="+212 6 00 00 00 00">
                @error('phone') <p class="nexus-form-error">{{ $message }}</p> @enderror
            </div>

            <div style="grid-column: 1 / -1;">
                <label class="nexus-form-label">Adresse de facturation / domicile</label>
                <textarea class="nexus-form-textarea" name="address" rows="2" placeholder="Rue, Ville, Code Postal...">{{ old('address', $c->address ?? '') }}</textarea>
                @error('address') <p class="nexus-form-error">{{ $message }}</p> @enderror
            </div>
        </div>
        @endif

        <div style="display:flex;align-items:center;gap:16px;">
            <button class="btn btn-primary" type="submit">Sauvegarder les informations</button>

            @if (session('status') === 'professional-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" style="font-size:14px;color:#16a34a;font-weight:700;">
                    ✓ Informations synchronisées
                </p>
            @endif
        </div>
    </form>
</section>
