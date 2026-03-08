<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-8 text-center">
        <h2 class="syne text-3xl font-black text-slate-900 leading-tight">Bon retour !</h2>
        <p class="text-sm font-medium text-slate-400 mt-2 tracking-tight">Accédez à votre espace professionnel.</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="text-[10px] font-black uppercase tracking-widest text-slate-400">Email professionnel</label>
            <div class="relative group">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 transition-colors duration-300 group-within:text-indigo-600">
                    <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/></svg>
                </div>
                <input id="email" class="w-full h-14 pl-12 pr-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-0 transition-all placeholder:text-slate-300 @error('email') border-red-200 bg-red-50 @enderror" 
                       type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="expert@servicehub.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-6 space-y-2">
            <div class="flex items-center justify-between">
                <label for="password" class="text-[10px] font-black uppercase tracking-widest text-slate-400">Mot de passe</label>
                @if (Route::has('password.request'))
                    <a class="text-[10px] font-black uppercase tracking-widest text-indigo-500 hover:text-indigo-700 transition-colors" href="{{ route('password.request') }}">
                        Oublié ?
                    </a>
                @endif
            </div>
            <div class="relative group">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 transition-colors duration-300 group-within:text-indigo-600">
                    <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <input id="password" class="w-full h-14 pl-12 pr-4 bg-white border-2 border-slate-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-0 transition-all placeholder:text-slate-300 @error('password') border-red-200 bg-red-50 @enderror"
                       type="password" name="password" required placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="mt-6 flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox" class="w-5 h-5 rounded-lg border-2 border-slate-200 text-indigo-600 shadow-sm focus:ring-0 transition-all cursor-pointer" name="remember">
                <span class="ms-3 text-xs font-bold text-slate-500 group-hover:text-slate-700 transition-colors">{{ __('Rester connecté') }}</span>
            </label>
        </div>

        <div class="mt-10">
            <button type="submit" class="w-full h-14 bg-indigo-600 text-white rounded-2xl text-sm font-black uppercase tracking-widest hover:bg-indigo-700 hover:shadow-2xl hover:shadow-indigo-200 transition-all active:scale-[0.98]">
                Se connecter
            </button>
            
            <p class="text-center mt-8 text-xs font-bold text-slate-400 uppercase tracking-widest">
                Pas encore membre ? 
                <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 transition-colors ml-1 border-b-2 border-indigo-100 pb-0.5">S'inscrire</a>
            </p>
        </div>
    </form>
</x-guest-layout>
