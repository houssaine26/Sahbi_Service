{{-- Shared form fields for services (missions) --}}

<div class="space-y-8">
    {{-- title --}}
    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Intitulé de la mission <span class="text-red-500">*</span></label>
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('title') border-red-300 ring-red-100 @enderror" 
                   type="text" name="title" value="{{ old('title', $service->title ?? '') }}" 
                   placeholder="Ex: Refonte du site vitrine" required>
        </div>
        @error('title') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>

    {{-- description --}}
    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Description & Périmètre</label>
        <div class="relative">
            <svg class="absolute left-4 top-4 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M4 6h16M4 12h16M4 18h7"/></svg>
            <textarea class="w-full pl-12 pr-4 py-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('description') border-red-300 ring-red-100 @enderror" 
                      name="description" rows="4" 
                      placeholder="Décrivez les objectifs, livrables et contraintes du projet...">{{ old('description', $service->description ?? '') }}</textarea>
        </div>
        @error('description') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        {{-- client --}}
        <div class="space-y-2">
            <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Client <span class="text-red-500">*</span></label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-orange-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                <select class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all appearance-none @error('client_id') border-red-300 ring-red-100 @enderror" name="client_id">
                    <option value="">— Sélectionner le client —</option>
                    @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id', $service->client_id ?? request('client_id')) == $client->id ? 'selected' : '' }}>
                        {{ $client->name }}{{ $client->company ? ' ('.$client->company.')' : '' }}
                    </option>
                    @endforeach
                </select>
                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 9l-7 7-7-7"/></svg>
            </div>
            @error('client_id') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
        </div>

        {{-- prestataire --}}
        <div class="space-y-2">
            <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Prestataire assigné <span class="text-red-500">*</span></label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-indigo-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                <select class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all appearance-none @error('prestataire_id') border-red-300 ring-red-100 @enderror" name="prestataire_id">
                    <option value="">— Sélectionner l'expert —</option>
                    @foreach($prestataires as $prestataire)
                    <option value="{{ $prestataire->id }}" {{ old('prestataire_id', $service->prestataire_id ?? request('prestataire_id')) == $prestataire->id ? 'selected' : '' }}>
                        {{ $prestataire->name }} ({{ $prestataire->specialty }})
                    </option>
                    @endforeach
                </select>
                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 9l-7 7-7-7"/></svg>
            </div>
            @error('prestataire_id') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
        </div>

        {{-- start date --}}
        <div class="space-y-2">
            <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Date de démarrage <span class="text-red-500">*</span></label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('start_date') border-red-300 ring-red-100 @enderror" 
                       type="date" name="start_date" value="{{ old('start_date', isset($service) ? $service->start_date?->format('Y-m-d') : date('Y-m-d')) }}" required>
            </div>
            @error('start_date') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
        </div>

        {{-- end date --}}
        <div class="space-y-2">
            <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Date de fin prévue</label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('end_date') border-red-300 ring-red-100 @enderror" 
                       type="date" name="end_date" value="{{ old('end_date', isset($service) ? $service->end_date?->format('Y-m-d') : '') }}">
            </div>
            @error('end_date') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
        </div>

        {{-- amount --}}
        <div class="space-y-2">
            <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Budget de la mission (€) <span class="text-red-500">*</span></label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('amount') border-red-300 ring-red-100 @enderror" 
                       type="number" name="amount" step="0.01" min="0" value="{{ old('amount', $service->amount ?? '') }}" 
                       placeholder="ex: 1500" required>
            </div>
            @error('amount') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
        </div>

        {{-- status --}}
        <div class="space-y-2">
            <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Statut du contrat <span class="text-red-500">*</span></label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                <select class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all appearance-none @error('status') border-red-300 ring-red-100 @enderror" name="status">
                    <option value="pending"   {{ old('status',$service->status??'pending')=='pending'   ?'selected':'' }}>⏳ En attente de validation</option>
                    <option value="ongoing"   {{ old('status',$service->status??'pending')=='ongoing'   ?'selected':'' }}>🔵 Mission en cours</option>
                    <option value="completed" {{ old('status',$service->status??'pending')=='completed' ?'selected':'' }}>✅ Projet terminé</option>
                    <option value="cancelled" {{ old('status',$service->status??'pending')=='cancelled' ?'selected':'' }}>❌ Mission annulée</option>
                </select>
                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 9l-7 7-7-7"/></svg>
            </div>
            @error('status') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
