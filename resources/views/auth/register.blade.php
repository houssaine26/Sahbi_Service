<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="syne text-3xl font-black text-slate-900 leading-tight">Rejoignez-nous</h2>
        <p class="text-sm font-medium text-slate-400 mt-2 tracking-tight">Créez votre profil en quelques secondes.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="space-y-2">
            <label for="name" class="text-[10px] font-black uppercase tracking-widest text-slate-400">Nom complet</label>
            <div class="relative group">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 transition-colors duration-300 group-within:text-indigo-600">
                    <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <input id="name" class="w-full h-14 pl-12 pr-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-0 transition-all placeholder:text-slate-300 @error('name') border-red-200 bg-red-50 @enderror" 
                       type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="John Doe" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-6 space-y-2">
            <label for="email" class="text-[10px] font-black uppercase tracking-widest text-slate-400">Email professionnel</label>
            <div class="relative group">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 transition-colors duration-300 group-within:text-indigo-600">
                    <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <input id="email" class="w-full h-14 pl-12 pr-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-0 transition-all placeholder:text-slate-300 @error('email') border-red-200 bg-red-50 @enderror" 
                       type="email" name="email" value="{{ old('email') }}" required placeholder="email@domaine.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-6 space-y-2">
            <label for="password" class="text-[10px] font-black uppercase tracking-widest text-slate-400">Mot de passe</label>
            <div class="relative group">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 transition-colors duration-300 group-within:text-indigo-600">
                    <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <input id="password" class="w-full h-14 pl-12 pr-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-0 transition-all placeholder:text-slate-300 @error('password') border-red-200 bg-red-50 @enderror"
                       type="password" name="password" required placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-6 space-y-2">
            <label for="password_confirmation" class="text-[10px] font-black uppercase tracking-widest text-slate-400">Confirmation</label>
            <div class="relative group">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 transition-colors duration-300 group-within:text-indigo-600">
                    <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <input id="password_confirmation" class="w-full h-14 pl-12 pr-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-0 transition-all placeholder:text-slate-300"
                       type="password" name="password_confirmation" required placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Role Selector -->
        <div class="mt-6 space-y-3">
            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Je suis un...</label>
            <div class="grid grid-cols-2 gap-4">
                <label class="cursor-pointer group">
                    <input type="radio" name="role" value="client" class="hidden peer" {{ old('role', 'client') == 'client' ? 'checked' : '' }} required>
                    <div class="h-16 flex flex-col items-center justify-center p-3 border-2 border-slate-100 rounded-2xl bg-white peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition-all group-hover:bg-slate-50">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 peer-checked:text-indigo-600">Client</span>
                        <span class="text-[8px] font-bold text-slate-300 uppercase mt-0.5 peer-checked:text-indigo-300">Recruteur</span>
                    </div>
                </label>
                <label class="cursor-pointer group">
                    <input type="radio" name="role" value="prestataire" class="hidden peer" {{ old('role') == 'prestataire' ? 'checked' : '' }}>
                    <div class="h-16 flex flex-col items-center justify-center p-3 border-2 border-slate-100 rounded-2xl bg-white peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition-all group-hover:bg-slate-50">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 peer-checked:text-indigo-600">Expert</span>
                        <span class="text-[8px] font-bold text-slate-300 uppercase mt-0.5 peer-checked:text-indigo-300">Prestataire</span>
                    </div>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div class="mt-10">
            <button type="submit" class="w-full h-14 bg-indigo-600 text-white rounded-2xl text-sm font-black uppercase tracking-widest hover:bg-indigo-700 hover:shadow-2xl hover:shadow-indigo-200 transition-all active:scale-[0.98]">
                Créer mon compte
            </button>
            
            <p class="text-center mt-8 text-xs font-bold text-slate-400 uppercase tracking-widest">
                Déjà inscrit ? 
                <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 transition-colors ml-1 border-b-2 border-indigo-100 pb-0.5">Se connecter</a>
            </p>
        </div>
    </form>
</x-guest-layout>
