<x-app-layout>
    <div class="page-content py-12">
        <nav class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest mb-10">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition-colors tracking-tighter">Dashboard</a>
            <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('marketplace.requests') }}" class="hover:text-indigo-600 transition-colors tracking-tighter">Marketplace</a>
            <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-600 tracking-tighter">Nouveau Besoin</span>
        </nav>

        <div class="max-w-3xl">
            <div class="mb-10 text-left">
                <h2 class="syne text-4xl font-black text-slate-900 leading-tight">Exprimez votre besoin</h2>
                <p class="text-sm font-medium text-slate-500 mt-2 tracking-tight">Décrivez le projet pour recevoir les meilleures propositions.</p>
            </div>

            <div class="card overflow-hidden">
                <div class="p-10">
                    <form method="POST" action="{{ route('marketplace.storeRequest') }}" class="space-y-8">
                        @csrf
                        
                        {{-- Title --}}
                        <div class="space-y-2">
                            <label for="title" class="text-[10px] font-black uppercase tracking-widest text-slate-400">Intitulé du projet <span class="text-red-500">*</span></label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 transition-colors duration-300 group-within:text-indigo-600 text-slate-300">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                </div>
                                <input id="title" class="w-full h-14 pl-12 pr-4 bg-slate-50 border-gray-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition-all placeholder:text-slate-300 @error('title') border-red-200 bg-red-50 @enderror" 
                                       type="text" name="title" value="{{ old('title') }}" required autofocus placeholder="ex: Création d'une identité visuelle complète" />
                            </div>
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        {{-- Description --}}
                        <div class="space-y-2">
                            <label for="description" class="text-[10px] font-black uppercase tracking-widest text-slate-400">Détails et contraintes <span class="text-red-500">*</span></label>
                            <div class="relative group">
                                <div class="absolute left-4 top-5 text-slate-300">
                                    <svg class="w-5 h-5 font-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M4 6h16M4 12h16M4 18h7"/></svg>
                                </div>
                                <textarea id="description" name="description" class="w-full pl-12 pr-4 py-4 bg-slate-50 border-gray-100 rounded-2xl text-sm font-bold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition-all placeholder:text-slate-300 min-h-[200px] @error('description') border-red-200 bg-red-50 @enderror" 
                                          placeholder="Précisez le contexte, les objectifs et les résultats attendus pour ce projet..." required>{{ old('description') }}</textarea>
                            </div>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        {{-- Price --}}
                        <div class="space-y-2">
                            <label for="price" class="text-[10px] font-black uppercase tracking-widest text-slate-400">Budget estimé (€) <span class="text-red-500">*</span></label>
                            <div class="relative group max-w-[200px]">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-emerald-500">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <input id="price" class="w-full h-14 pl-12 pr-4 bg-slate-50 border-gray-100 rounded-2xl text-sm font-black focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition-all @error('price') border-red-200 bg-red-50 @enderror" 
                                       type="number" step="0.01" name="price" value="{{ old('price') }}" required placeholder="0.00" />
                            </div>
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-10 border-t border-slate-50">
                            <a href="{{ route('marketplace.requests') }}" class="btn btn-ghost text-slate-400 px-6">Annuler</a>
                            <button type="submit" class="btn btn-primary px-12 py-4 h-14 tracking-widest shadow-xl shadow-indigo-100 uppercase">
                                <svg class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M11 5L6 9l5 4M6 9h12"/></svg>
                                Lancer l'appel d'offre
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
