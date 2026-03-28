<div class="nexus-card nexus-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div>
        <label class="nexus-form-label">Nom complet <span style="color:#ef4444;">*</span></label>
        <input class="nexus-form-input" type="text" name="name" value="{{ old('name', $client->name ?? '') }}" placeholder="Sophie Martin" autocomplete="off">
        @error('name') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
    
    <div>
        <label class="nexus-form-label">Email de contact <span style="color:#ef4444;">*</span></label>
        <input class="nexus-form-input" type="email" name="email" value="{{ old('email', $client->email ?? '') }}" placeholder="sophie@example.com">
        @error('email') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="nexus-card nexus-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div>
        <label class="nexus-form-label">Téléphone</label>
        <input class="nexus-form-input" type="text" name="phone" value="{{ old('phone', $client->phone ?? '') }}" placeholder="+33 6 12 34 56 78">
        @error('phone') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
    
    <div>
        <label class="nexus-form-label">Société / Entreprise</label>
        <input class="nexus-form-input" type="text" name="company" value="{{ old('company', $client->company ?? '') }}" placeholder="TechCorp SA">
        @error('company') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="nexus-card">
    <label class="nexus-form-label">Adresse de facturation / intervention</label>
    <textarea class="nexus-form-textarea" name="address" rows="3" placeholder="12 Rue de la Paix, Paris">{{ old('address', $client->address ?? '') }}</textarea>
    @error('address') <p class="nexus-form-error">{{ $message }}</p> @enderror
</div>
