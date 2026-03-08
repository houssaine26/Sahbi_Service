{{-- title --}}
<div style="margin-bottom:20px;">
    <label class="form-label">
        <span style="display:flex;align-items:center;gap:6px;">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Titre de la mission <span style="color:#dc2626;">*</span>
        </span>
    </label>
    <input class="form-input @error('title') input-error @enderror" type="text" name="title"
           value="{{ old('title', $service->title ?? '') }}" placeholder="Ex : Refonte site vitrine, App mobile iOSâDH¦">
    @error('title') <p class="form-error">âš  {{ $message }}</p> @enderror
</div>

{{-- description --}}
<div style="margin-bottom:20px;">
    <label class="form-label">Description</label>
    <textarea class="form-input @error('description') input-error @enderror" name="description" rows="4"
              placeholder="DÃ©crivez le pÃ©rimÃ¨tre, les livrables attendusâDH¦">{{ old('description', $service->description ?? '') }}</textarea>
    @error('description') <p class="form-error">âš  {{ $message }}</p> @enderror
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">

    {{-- client --}}
    <div>
        <label class="form-label">
            <span style="display:flex;align-items:center;gap:6px;">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#ff6b35" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                Client <span style="color:#dc2626;">*</span>
            </span>
        </label>
        <select class="form-input @error('client_id') input-error @enderror" name="client_id">
            <option value="">âDH” SÃ©lectionner un client âDH”</option>
            @foreach($clients as $client)
            <option value="{{ $client->id }}" {{ old('client_id', $service->client_id ?? request('client_id')) == $client->id ? 'selected' : '' }}>
                {{ $client->name }}{{ $client->company ? ' âDH” '.$client->company : '' }}
            </option>
            @endforeach
        </select>
        @error('client_id') <p class="form-error">âš  {{ $message }}</p> @enderror
    </div>

    {{-- prestataire --}}
    <div>
        <label class="form-label">
            <span style="display:flex;align-items:center;gap:6px;">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#2563eb" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                Prestataire <span style="color:#dc2626;">*</span>
            </span>
        </label>
        <select class="form-input @error('prestataire_id') input-error @enderror" name="prestataire_id">
            <option value="">âDH” SÃ©lectionner un prestataire âDH”</option>
            @foreach($prestataires as $prestataire)
            <option value="{{ $prestataire->id }}" {{ old('prestataire_id', $service->prestataire_id ?? request('prestataire_id')) == $prestataire->id ? 'selected' : '' }}>
                {{ $prestataire->name }} âDH” {{ $prestataire->specialty }}
            </option>
            @endforeach
        </select>
        @error('prestataire_id') <p class="form-error">âš  {{ $message }}</p> @enderror
    </div>

    {{-- start date --}}
    <div>
        <label class="form-label">
            <span style="display:flex;align-items:center;gap:6px;">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Date de dÃ©but <span style="color:#dc2626;">*</span>
            </span>
        </label>
        <input class="form-input @error('start_date') input-error @enderror" type="date" name="start_date"
               value="{{ old('start_date', isset($service) ? $service->start_date?->format('Y-m-d') : '') }}">
        @error('start_date') <p class="form-error">âš  {{ $message }}</p> @enderror
    </div>

    {{-- end date --}}
    <div>
        <label class="form-label">
            <span style="display:flex;align-items:center;gap:6px;">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#64748b" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Date de fin <span style="color:#94a3b8;font-weight:400;font-size:12px;">(optionnel)</span>
            </span>
        </label>
        <input class="form-input @error('end_date') input-error @enderror" type="date" name="end_date"
               value="{{ old('end_date', isset($service) ? $service->end_date?->format('Y-m-d') : '') }}">
        @error('end_date') <p class="form-error">âš  {{ $message }}</p> @enderror
    </div>

    {{-- status --}}
    <div>
        <label class="form-label">
            <span style="display:flex;align-items:center;gap:6px;">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#d97706" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Statut <span style="color:#dc2626;">*</span>
            </span>
        </label>
        <select class="form-input @error('status') input-error @enderror" name="status">
            <option value="pending"   {{ old('status',$service->status??'pending')=='pending'   ?'selected':'' }}>â³ En attente</option>
            <option value="ongoing"   {{ old('status',$service->status??'pending')=='ongoing'   ?'selected':'' }}>ðŸ”µ En cours</option>
            <option value="completed" {{ old('status',$service->status??'pending')=='completed' ?'selected':'' }}>âœ… TerminÃ©</option>
            <option value="cancelled" {{ old('status',$service->status??'pending')=='cancelled' ?'selected':'' }}>âŒ AnnulÃ©</option>
        </select>
        @error('status') <p class="form-error">âš  {{ $message }}</p> @enderror
    </div>

    {{-- amount --}}
    <div>
        <label class="form-label">
            <span style="display:flex;align-items:center;gap:6px;">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#d97706" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                Montant (â‚¬) <span style="color:#dc2626;">*</span>
            </span>
        </label>
        <input class="form-input @error('amount') input-error @enderror" type="number" name="amount" step="0.01" min="0"
               value="{{ old('amount', $service->amount ?? '') }}" placeholder="0.00">
        @error('amount') <p class="form-error">âš  {{ $message }}</p> @enderror
    </div>

</div>

