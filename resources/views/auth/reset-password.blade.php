<x-guest-layout>
    @section('title', 'Réinitialiser le mot de passe')

    <h1 class="auth-card-title">Nouveau mot de passe</h1>
    <p class="auth-card-sub">Choisissez un nouveau mot de passe sécurisé pour votre compte.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="auth-form-group">
            <label class="auth-label" for="email">Adresse e-mail</label>
            <input id="email" class="auth-input {{ $errors->get('email') ? 'is-error' : '' }}"
                   type="email" name="email" value="{{ old('email', $request->email) }}"
                   required autofocus autocomplete="username" placeholder="vous@exemple.com">
            @foreach ($errors->get('email') as $message)
                <div class="auth-error">{{ $message }}</div>
            @endforeach
        </div>

        <div class="auth-form-group">
            <label class="auth-label" for="password">Nouveau mot de passe</label>
            <input id="password" class="auth-input {{ $errors->get('password') ? 'is-error' : '' }}"
                   type="password" name="password"
                   required autocomplete="new-password" placeholder="Minimum 8 caractères">
            @foreach ($errors->get('password') as $message)
                <div class="auth-error">{{ $message }}</div>
            @endforeach
        </div>

        <div class="auth-form-group">
            <label class="auth-label" for="password_confirmation">Confirmer le mot de passe</label>
            <input id="password_confirmation" class="auth-input {{ $errors->get('password_confirmation') ? 'is-error' : '' }}"
                   type="password" name="password_confirmation"
                   required autocomplete="new-password" placeholder="Répétez votre mot de passe">
            @foreach ($errors->get('password_confirmation') as $message)
                <div class="auth-error">{{ $message }}</div>
            @endforeach
        </div>

        <button type="submit" class="auth-btn auth-btn-primary">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
            Réinitialiser le mot de passe
        </button>
    </form>
</x-guest-layout>
