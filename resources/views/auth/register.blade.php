<x-guest-layout>
    @section('title', 'Créer un compte')

    @if ($errors->any())
    <div class="auth-alert auth-alert-error">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0; margin-top:1px;"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
        <div>
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
    @endif

    <h1 class="auth-card-title">Créer un compte</h1>
    <p class="auth-card-sub">Rejoignez Sa7bi Service et gérez vos missions.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="auth-form-group">
            <label class="auth-label" for="name">Nom complet</label>
            <input id="name" class="auth-input {{ $errors->get('name') ? 'is-error' : '' }}"
                   type="text" name="name" value="{{ old('name') }}"
                   required autofocus autocomplete="name" placeholder="Votre nom">
        </div>

        <!-- Email -->
        <div class="auth-form-group">
            <label class="auth-label" for="email">Adresse e-mail</label>
            <input id="email" class="auth-input {{ $errors->get('email') ? 'is-error' : '' }}"
                   type="email" name="email" value="{{ old('email') }}"
                   required autocomplete="username" placeholder="vous@exemple.com">
        </div>

        <!-- Role -->
        <div class="auth-form-group">
            <label class="auth-label" for="role">Je suis…</label>
            <select id="role" name="role" class="auth-input {{ $errors->get('role') ? 'is-error' : '' }}" required>
                <option value="" disabled {{ old('role') ? '' : 'selected' }}>Choisissez votre rôle</option>
                <option value="client"      {{ old('role') == 'client'      ? 'selected' : '' }}>Un Client — Je cherche des prestataires</option>
                <option value="prestataire" {{ old('role') == 'prestataire' ? 'selected' : '' }}>Un Prestataire — Je propose mes services</option>
            </select>
        </div>

        <!-- Password -->
        <div class="auth-form-group">
            <label class="auth-label" for="password">Mot de passe</label>
            <input id="password" class="auth-input {{ $errors->get('password') ? 'is-error' : '' }}"
                   type="password" name="password"
                   required autocomplete="new-password" placeholder="Minimum 8 caractères">
        </div>

        <!-- Confirm Password -->
        <div class="auth-form-group">
            <label class="auth-label" for="password_confirmation">Confirmer le mot de passe</label>
            <input id="password_confirmation" class="auth-input {{ $errors->get('password_confirmation') ? 'is-error' : '' }}"
                   type="password" name="password_confirmation"
                   required autocomplete="new-password" placeholder="Répétez votre mot de passe">
        </div>

        <!-- Submit -->
        <button type="submit" class="auth-btn auth-btn-primary">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            Créer mon compte
        </button>
    </form>

    <div class="auth-footer-row" style="justify-content: center; margin-top: 20px;">
        <span style="font-size:13px; color: #64748b;">Déjà inscrit ?</span>
        <a class="auth-link" href="{{ route('login') }}">← Se connecter</a>
    </div>
</x-guest-layout>
