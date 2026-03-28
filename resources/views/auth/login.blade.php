<x-guest-layout>
    <!-- Page title slot for the layout -->
    @section('title', 'Connexion')

    <!-- Session Status -->
    @if (session('status'))
    <div class="auth-alert auth-alert-success">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0; margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        {{ session('status') }}
    </div>
    @endif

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

    <h1 class="auth-card-title">Bon retour 👋</h1>
    <p class="auth-card-sub">Connectez-vous à votre espace Sa7bi Service.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="auth-form-group">
            <label class="auth-label" for="email">Adresse e-mail</label>
            <input id="email" class="auth-input {{ $errors->get('email') ? 'is-error' : '' }}"
                   type="email" name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username" placeholder="vous@exemple.com">
        </div>

        <!-- Password -->
        <div class="auth-form-group">
            <label class="auth-label" for="password">Mot de passe</label>
            <input id="password" class="auth-input {{ $errors->get('password') ? 'is-error' : '' }}"
                   type="password" name="password"
                   required autocomplete="current-password" placeholder="••••••••">
        </div>

        <!-- Remember me -->
        <div class="auth-form-group">
            <div class="auth-check-row">
                <input id="remember_me" type="checkbox" name="remember">
                <label for="remember_me">Se souvenir de moi</label>
            </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="auth-btn auth-btn-primary">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
            Se connecter
        </button>
    </form>

    <div class="auth-footer-row">
        @if (Route::has('password.request'))
        <a class="auth-link" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
        @endif

        @if (Route::has('register'))
        <a class="auth-link" href="{{ route('register') }}">Créer un compte →</a>
        @endif
    </div>
</x-guest-layout>
