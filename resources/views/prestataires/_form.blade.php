<div class="nexus-card nexus-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div>
        <label class="nexus-form-label">Nom complet <span style="color:#ef4444;">*</span></label>
        <input class="nexus-form-input" type="text" name="name" value="{{ old('name', $prestataire->name ?? '') }}" placeholder="Antoine Lefebvre">
        @error('name') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
    
    <div>
        <label class="nexus-form-label">Email professionnel <span style="color:#ef4444;">*</span></label>
        <input class="nexus-form-input" type="email" name="email" value="{{ old('email', $prestataire->email ?? '') }}" placeholder="antoine@example.com">
        @error('email') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="nexus-card nexus-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div>
        <label class="nexus-form-label">Téléphone</label>
        <input class="nexus-form-input" type="text" name="phone" value="{{ old('phone', $prestataire->phone ?? '') }}" placeholder="+33 6 55 44 33 22">
        @error('phone') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
    
    <div>
        <label class="nexus-form-label">Spécialité <span style="color:#ef4444;">*</span></label>
        <input class="nexus-form-input" type="text" name="specialty" value="{{ old('specialty', $prestataire->specialty ?? '') }}" placeholder="Plombier, Électricien, Barbier...">
        @error('specialty') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="nexus-card nexus-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div>
        <label class="nexus-form-label">Tarif horaire estimé (DH) <span style="color:#ef4444;">*</span></label>
        <input class="nexus-form-input" type="number" name="hourly_rate" step="0.01" min="0" value="{{ old('hourly_rate', $prestataire->hourly_rate ?? '') }}" placeholder="85.00">
        @error('hourly_rate') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
    
    <div>
        <label class="nexus-form-label">Disponibilité actuelle <span style="color:#ef4444;">*</span></label>
        <select class="nexus-form-select" name="availability">
            @foreach(['available' => 'Disponible', 'busy' => 'Occupé', 'unavailable' => 'Indisponible'] as $val => $label)
            <option value="{{ $val }}" {{ old('availability', $prestataire->availability ?? '') == $val ? 'selected' : '' }}>
                {{ $label }}
            </option>
            @endforeach
        </select>
        @error('availability') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
</div>
