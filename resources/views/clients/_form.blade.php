{{-- Shared form fields for create & edit --}}

<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Nom complet <span class="text-red-500">*</span></label>
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all @error('name') border-red-300 ring-red-100 @enderror"
                   type="text" name="name" value="{{ old('name', isset($client->user) ? $client->user->name : '') }}"
                   placeholder="ex: Jean Dupont" required>
        </div>
        @error('name') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Adresse Email <span class="text-red-500">*</span></label>
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all @error('email') border-red-300 ring-red-100 @enderror"
                   type="email" name="email" value="{{ old('email', isset($client->user) ? $client->user->email : '') }}"
                   placeholder="jean@entreprise.com" required>
        </div>
        @error('email') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Numéro de téléphone</label>
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all @error('phone') border-red-300 ring-red-100 @enderror"
                   type="text" name="phone" value="{{ old('phone', $client->phone ?? '') }}"
                   placeholder="+33 6 00 00 00 00">
        </div>
        @error('phone') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-2">
        <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Entreprise / Organisation</label>
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all @error('company') border-red-300 ring-red-100 @enderror"
                   type="text" name="company" value="{{ old('company', $client->company ?? '') }}"
                   placeholder="Nom de la société">
        </div>
        @error('company') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
    </div>
</div>

@if(!isset($client) || !$client->exists)
<div class="space-y-2 mb-8">
    <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Mot de passe <span class="text-red-500">*</span></label>
    <div class="relative">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        <input class="w-full h-12 pl-12 pr-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition-all @error('password') border-red-300 ring-red-100 @enderror"
               type="password" name="password" placeholder="Minimum 8 caractères" {{ !isset($client) || !$client->exists ? 'required' : '' }}>
    </div>
    @error('password') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
</div>
@endif

<div class="space-y-2 mb-8">
    <label class="form-label text-xs font-black uppercase tracking-widest text-slate-400">Adresse de facturation / Bureau</label>
    <div class="relative">
        <svg class="absolute left-4 top-4 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <textarea class="w-full pl-12 pr-4 py-4 bg-gray-50 border-gray-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all @error('address') border-red-300 ring-red-100 @enderror"
                  name="address" rows="3"
                  placeholder="Numéro, rue, code postal, ville">{{ old('address', $client->address ?? '') }}</textarea>
    </div>
    @error('address') <p class="text-[10px] font-bold text-red-500 mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
</div>
