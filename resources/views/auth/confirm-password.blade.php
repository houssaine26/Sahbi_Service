<x-guest-layout>
    @section('title', 'Confirmer le mot de passe')

    <h1 class="auth-card-title">Zone sécurisée 🔒</h1>
    <p class="auth-card-sub">Confirmez votre mot de passe pour continuer.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="auth-form-group">
            <label class="auth-label" for="password">Mot de passe</label>
            <input id="password" class="auth-input {{ $errors->get('password') ? 'is-error' : '' }}"
                   type="password" name="password"
                   required autocomplete="current-password" placeholder="••••••••">
            @foreach ($errors->get('password') as $message)
                <div class="auth-error">{{ $message }}</div>
            @endforeach
        </div>

        <button type="submit" class="auth-btn auth-btn-primary">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            Confirmer
        </button>
    </form>
</x-guest-layout>
