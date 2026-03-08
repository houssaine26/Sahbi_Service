{{-- Shared form fields for prestataires --}}

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    <div>
        <label class="form-label">Nom complet <span style="color:#dc2626;">*</span></label>
        <input class="form-input @error('name') input-error @enderror"
               type="text" name="name" value="{{ old('name', $prestataire->name ?? '') }}"
               placeholder="Antoine Lefebvre">
        @error('name') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label">Email <span style="color:#dc2626;">*</span></label>
        <input class="form-input @error('email') input-error @enderror"
               type="email" name="email" value="{{ old('email', $prestataire->email ?? '') }}"
               placeholder="antoine@example.com">
        @error('email') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label">TÃ©lÃ©phone</label>
        <input class="form-input @error('phone') input-error @enderror"
               type="text" name="phone" value="{{ old('phone', $prestataire->phone ?? '') }}"
               placeholder="+33 6 55 44 33 22">
        @error('phone') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label">SpÃ©cialitÃ© <span style="color:#dc2626;">*</span></label>
        <input class="form-input @error('specialty') input-error @enderror"
               type="text" name="specialty" value="{{ old('specialty', $prestataire->specialty ?? '') }}"
               placeholder="DÃ©veloppement Web, UX DesignâDH¦">
        @error('specialty') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label">Tarif horaire (â‚¬) <span style="color:#dc2626;">*</span></label>
        <input class="form-input @error('hourly_rate') input-error @enderror"
               type="number" name="hourly_rate" step="0.01" min="0"
               value="{{ old('hourly_rate', $prestataire->hourly_rate ?? '') }}"
               placeholder="85.00">
        @error('hourly_rate') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label">DisponibilitÃ© <span style="color:#dc2626;">*</span></label>
        <select class="form-input @error('availability') input-error @enderror" name="availability">
            @foreach(['available' => 'Disponible', 'busy' => 'OccupÃ©', 'unavailable' => 'Indisponible'] as $val => $label)
            <option value="{{ $val }}" {{ old('availability', $prestataire->availability ?? '') == $val ? 'selected' : '' }}>
                {{ $label }}
            </option>
            @endforeach
        </select>
        @error('availability') <p class="form-error">{{ $message }}</p> @enderror
    </div>
</div>

