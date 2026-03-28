<x-guest-layout>
    @section('title', 'Vérification e-mail')

    @if (session('status') == 'verification-link-sent')
    <div class="auth-alert auth-alert-success">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        Un nouveau lien de vérification a été envoyé à votre adresse e-mail.
    </div>
    @endif

    <h1 class="auth-card-title">Vérifiez votre e-mail ✉️</h1>
    <p class="auth-card-sub" style="margin-bottom: 28px;">
        Merci pour votre inscription ! Avant de commencer, veuillez vérifier votre adresse e-mail en cliquant sur le lien que nous vous avons envoyé. Si vous n'avez pas reçu l'e-mail, nous vous en enverrons un nouveau.
    </p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="auth-btn auth-btn-primary">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            Renvoyer l'e-mail de vérification
        </button>
    </form>

    <div class="auth-footer-row" style="justify-content: center; margin-top: 20px;">
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="auth-link" style="background:none; border:none; cursor:pointer; font-family:inherit;">
                Se déconnecter
            </button>
        </form>
    </div>
</x-guest-layout>
