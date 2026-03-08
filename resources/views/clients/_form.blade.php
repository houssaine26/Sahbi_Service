{{-- Shared form fields for create & edit --}}

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    <div>
        <label class="form-label">Nom complet <span style="color:#dc2626;">*</span></label>
        <input class="form-input @error('name') input-error @enderror"
               type="text" name="name" value="{{ old('name', $client->name ?? '') }}"
               placeholder="Sophie Martin" autocomplete="off">
        @error('name') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label">Email <span style="color:#dc2626;">*</span></label>
        <input class="form-input @error('email') input-error @enderror"
               type="email" name="email" value="{{ old('email', $client->email ?? '') }}"
               placeholder="sophie@example.com">
        @error('email') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label">TÃ©lÃ©phone</label>
        <input class="form-input @error('phone') input-error @enderror"
               type="text" name="phone" value="{{ old('phone', $client->phone ?? '') }}"
               placeholder="+33 6 12 34 56 78">
        @error('phone') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label">Entreprise</label>
        <input class="form-input @error('company') input-error @enderror"
               type="text" name="company" value="{{ old('company', $client->company ?? '') }}"
               placeholder="TechCorp SA">
        @error('company') <p class="form-error">{{ $message }}</p> @enderror
    </div>
</div>
<div style="margin-bottom:20px;">
    <label class="form-label">Adresse</label>
    <textarea class="form-input @error('address') input-error @enderror"
              name="address" rows="3"
              placeholder="12 Rue de la Paix, Paris">{{ old('address', $client->address ?? '') }}</textarea>
    @error('address') <p class="form-error">{{ $message }}</p> @enderror
</div>

