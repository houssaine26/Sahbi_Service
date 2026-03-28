<x-guest-layout>
    @section('title', 'Mot de passe oublié')

    @if (session('status'))
    <div class="auth-alert auth-alert-success">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        {{ session('status') }}
    </div>
    @endif

    <h1 class="auth-card-title">Mot de passe oublié ?</h1>
    <p class="auth-card-sub">Entrez votre adresse e-mail et nous vous enverrons un lien pour réinitialiser votre mot de passe.</p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="auth-form-group">
            <label class="auth-label" for="email">Adresse e-mail</label>
            <input id="email" class="auth-input {{ $errors->get('email') ? 'is-error' : '' }}"
                   type="email" name="email" value="{{ old('email') }}"
                   required autofocus placeholder="vous@exemple.com">
            @foreach ($errors->get('email') as $message)
                <div class="auth-error">{{ $message }}</div>
            @endforeach
        </div>

        <button type="submit" class="auth-btn auth-btn-primary">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            Envoyer le lien de réinitialisation
        </button>
    </form>

    <div class="auth-footer-row" style="justify-content: center; margin-top: 20px;">
        <a class="auth-link" href="{{ route('login') }}">← Retour à la connexion</a>
    </div>
</x-guest-layout>
