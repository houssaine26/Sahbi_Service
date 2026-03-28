<div class="nexus-card">
    <div style="margin-bottom:32px;">
        <label class="nexus-form-label">Titre de la mission <span style="color:#ef4444">*</span></label>
        <input class="nexus-form-input" type="text" name="title" value="{{ old('title', $service->title ?? '') }}" placeholder="Ex : Réparation plomberie...">
        @error('title') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="nexus-form-label">Résumé / Description de l'intervention</label>
        <textarea class="nexus-form-textarea" name="description" rows="3" placeholder="Décrivez les livrables, l'adresse, les instructions...">{{ old('description', $service->description ?? '') }}</textarea>
        @error('description') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="nexus-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:32px;">
    <div class="nexus-card" style="margin-bottom:0;padding:32px;">
        <div style="margin-bottom:24px;">
            <label class="nexus-form-label">Client Associé <span style="color:#ef4444">*</span></label>
            @if(Auth::user()->role === 'client')
                <input type="hidden" name="client_id" value="{{ Auth::user()->client->id ?? '' }}">
                <input class="nexus-form-input" type="text" value="{{ Auth::user()->client->name ?? Auth::user()->name }}" disabled style="background:#f1f5f9;color:#94a3b8;cursor:not-allowed;font-weight:600;">
            @else
            <select id="client_select" class="nexus-form-select nexus-searchable" name="client_id" placeholder="— Taper pour chercher un client —">
                @if(isset($service) && $service->client)
                    <option value="{{ $service->client->id }}" selected>{{ $service->client->name }}</option>
                @endif
            </select>
            @endif
            @error('client_id') <p class="nexus-form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="nexus-form-label">Prestataire <span style="color:#ef4444">*</span></label>
            <select id="prestataire_select" class="nexus-form-select nexus-searchable" name="prestataire_id" placeholder="— Taper pour chercher un prestataire —">
                @if(isset($service) && $service->prestataire)
                    <option value="{{ $service->prestataire->id }}" selected>{{ $service->prestataire->name }}</option>
                @elseif(isset($preselectedPrestataire) && $preselectedPrestataire)
                    <option value="{{ $preselectedPrestataire->id }}" selected>{{ $preselectedPrestataire->name }}</option>
                @endif
            </select>
            @error('prestataire_id') <p class="nexus-form-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="nexus-card" style="margin-bottom:0;padding:32px;">
        <div style="margin-bottom:24px;">
            <label class="nexus-form-label">Date de début <span style="color:#ef4444">*</span></label>
            <input id="start_date" class="nexus-form-input" type="date" name="start_date" value="{{ old('start_date', isset($service) ? $service->start_date?->format('Y-m-d') : '') }}" style="font-family:'Outfit',sans-serif;font-weight:700;">
            @error('start_date') <p class="nexus-form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="nexus-form-label">Date de fin prévue</label>
            <input id="end_date" class="nexus-form-input" type="date" name="end_date" value="{{ old('end_date', isset($service) ? $service->end_date?->format('Y-m-d') : '') }}" style="font-family:'Outfit',sans-serif;font-weight:700;">
            @error('end_date') <p class="nexus-form-error">{{ $message }}</p> @enderror
        </div>
    </div>
</div>

<div class="nexus-card nexus-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;padding:32px;margin-bottom:32px;">
    <div>
        <label class="nexus-form-label">Statut <span style="color:#ef4444">*</span></label>
        <select class="nexus-form-select" name="status">
            <option value="pending" {{ old('status',$service->status??'pending')=='pending' ?'selected':'' }}>En attente</option>
            <option value="ongoing" {{ old('status',$service->status??'pending')=='ongoing' ?'selected':'' }}>En cours</option>
            <option value="completed" {{ old('status',$service->status??'pending')=='completed' ?'selected':'' }}>Terminée</option>
            <option value="cancelled" {{ old('status',$service->status??'pending')=='cancelled' ?'selected':'' }}>Annulée</option>
        </select>
        @error('status') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
    
    <div>
        <label class="nexus-form-label">Montant Facturé (DH) <span style="color:#ef4444">*</span></label>
        <input class="nexus-form-input" type="number" name="amount" step="0.01" min="0" value="{{ old('amount', $service->amount ?? '') }}" placeholder="0.00" style="font-family:'Outfit',sans-serif;font-weight:700;">
        @error('amount') <p class="nexus-form-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="nexus-card" style="padding:32px;">
    <label class="nexus-form-label">Photo / Preuve visuelle de la mission <span style="font-weight:500;text-transform:none;letter-spacing:normal;">(Optionnel, pour aider le prestataire)</span></label>
    <div style="border:2px dashed #cbd5e1;border-radius:24px;padding:32px;text-align:center;background:#f8fafc;position:relative;cursor:pointer;overflow:hidden;transition:all 0.2s;" onmouseover="this.style.borderColor='var(--accent)';" onmouseout="this.style.borderColor='#cbd5e1';">
        <input type="file" name="image" accept="image/*" style="opacity:0;position:absolute;top:0;left:0;width:100%;height:100%;cursor:pointer;">
        
        <svg style="margin:0 auto 12px;color:#94a3b8;" width="42" height="42" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <p style="font-size:16px;font-weight:700;color:var(--ink);margin-bottom:4px;">Cliquer pour ajouter une image</p>
        <p style="font-size:13px;color:#64748b;">JPG, PNG, GIF acceptés (max 2Mo)</p>
    </div>
    @error('image') <p class="nexus-form-error">{{ $message }}</p> @enderror

    @if(isset($service) && $service->image_path)
        <div style="margin-top:24px;display:flex;align-items:center;gap:16px;background:#f1f5f9;padding:12px;border-radius:16px;">
            <img src="{{ Storage::url($service->image_path) }}" alt="Image du service" style="width:64px;height:64px;object-fit:cover;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
            <div>
                <p style="font-size:14px;font-weight:700;color:var(--ink);">Image actuellement attachée</p>
                <p style="font-size:13px;color:#64748b;">Elle sera remplacée si vous en téléversez une nouvelle.</p>
            </div>
        </div>
    @endif
</div>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<style>
/* Custom styling for TomSelect to match Nexus Select */
.ts-control { border:1px solid #e2e8f0; border-radius:16px; padding:16px 20px; background:#f8fafc; font-family:'Outfit',sans-serif; font-weight:700; color:#334155; font-size:15px; box-shadow:none; }
.ts-control.focus { border-color:var(--accent); box-shadow:0 4px 12px rgba(99,102,241,0.1); }
.ts-control input { font-family:'Outfit',sans-serif; font-weight:700; font-size:15px; }
.ts-dropdown { border-radius:16px; border:1px solid #e2e8f0; box-shadow:0 12px 40px rgba(0,0,0,0.08); overflow:hidden; padding:8px; }
.ts-dropdown .option { padding:12px 16px; border-radius:12px; font-weight:600; font-size:14px; color:var(--slate); margin-bottom:4px; }
.ts-dropdown .option.active { background:#f1f5f9; color:var(--ink); }
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    if (document.getElementById("client_select")) {
        new TomSelect("#client_select", {
            valueField: 'value',
            labelField: 'text',
            searchField: 'text',
            load: function(query, callback) {
                if (!query.length) return callback();
                fetch('/api/search/clients?q=' + encodeURIComponent(query))
                    .then(response => response.json())
                    .then(json => { callback(json); })
                    .catch(() => { callback(); });
            }
        });
    }
    
    if (document.getElementById("prestataire_select")) {
        new TomSelect("#prestataire_select", {
            valueField: 'value',
            labelField: 'text',
            searchField: 'text',
            load: function(query, callback) {
                if (!query.length) return callback();
                fetch('/api/search/prestataires?q=' + encodeURIComponent(query))
                    .then(response => response.json())
                    .then(json => { callback(json); })
                    .catch(() => { callback(); });
            }
        });
    }

    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    
    // Auto-update min date of end input to match start date natively
    if(startInput && endInput) {
        startInput.addEventListener('change', function() {
            endInput.min = this.value;
        });
        if(startInput.value) {
            endInput.min = startInput.value;
        }
    }
});
</script>