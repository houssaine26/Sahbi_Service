{{-- Shared form fields for prestataires --}}

<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Nom de l'expert <span class="text-red-500">*</span></label>
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('name') border-red-300 ring-red-100 @enderror"
                   type="text" name="name" value="{{ old('name', isset($prestataire->user) ? $prestataire->user->name : '') }}"
                   placeholder="ex: Antoine Lefebvre" required>
        </div>
        @error('name') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Email professionnel <span class="text-red-500">*</span></label>
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('email') border-red-300 ring-red-100 @enderror"
                   type="email" name="email" value="{{ old('email', isset($prestataire->user) ? $prestataire->user->email : '') }}"
                   placeholder="expert@domaine.com" required>
        </div>
        @error('email') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Téléphone mobile</label>
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('phone') border-red-300 ring-red-100 @enderror"
                   type="text" name="phone" value="{{ old('phone', $prestataire->phone ?? '') }}"
                   placeholder="+33 6 00 00 00 00">
        </div>
        @error('phone') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Spécialité / Métier <span class="text-red-500">*</span></label>
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
            <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('specialty') border-red-300 ring-red-100 @enderror"
                   type="text" name="specialty" value="{{ old('specialty', $prestataire->specialty ?? '') }}"
                   placeholder="ex: Fullstack Developer" required>
        </div>
        @error('specialty') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Tarif horaire (€) <span class="text-red-500">*</span></label>
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('hourly_rate') border-red-300 ring-red-100 @enderror"
                   type="number" name="hourly_rate" step="0.01" min="0"
                   value="{{ old('hourly_rate', $prestataire->hourly_rate ?? '') }}"
                   placeholder="85" required>
        </div>
        @error('hourly_rate') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Disponibilité actuelle <span class="text-red-500">*</span></label>
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <select class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all appearance-none @error('availability') border-red-300 ring-red-100 @enderror" name="availability">
                @foreach(['available' => '🟢 Disponible immédiatement', 'busy' => '🟡 Occupé (En mission)', 'unavailable' => '🔴 Indisponible'] as $val => $label)
                <option value="{{ $val }}" {{ old('availability', $prestataire->availability ?? '') == $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
                @endforeach
            </select>
            <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 9l-7 7-7-7"/></svg>
        </div>
        @error('availability') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>
</div>

@if(!isset($prestataire) || !$prestataire->exists)
<div class="space-y-2 mb-8">
    <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Mot de passe <span class="text-red-500">*</span></label>
    <div class="relative">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('password') border-red-300 ring-red-100 @enderror"
               type="password" name="password" placeholder="Minimum 8 caractères" {{ !isset($prestataire) || !$prestataire->exists ? 'required' : '' }}>
    </div>
    @error('password') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
</div>
@endif
