<section>
    <header style="margin-bottom:32px;">
        <h2 style="font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:var(--ink);margin-bottom:8px;">
            Sécurité du compte
        </h2>
        <p style="font-size:15px;color:#64748b;">
            Assurez-vous que votre compte utilise un mot de passe long et aléatoire pour rester en sécurité.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div style="display:grid;gap:24px;margin-bottom:32px;max-width:400px;">
            <div>
                <label class="nexus-form-label">Mot de passe actuel</label>
                <input class="nexus-form-input" id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" placeholder="••••••••">
                @if($errors->updatePassword->has('current_password'))
                    <p class="nexus-form-error">{{ $errors->updatePassword->first('current_password') }}</p>
                @endif
            </div>

            <div>
                <label class="nexus-form-label">Nouveau mot de passe</label>
                <input class="nexus-form-input" id="update_password_password" name="password" type="password" autocomplete="new-password" placeholder="••••••••">
                @if($errors->updatePassword->has('password'))
                    <p class="nexus-form-error">{{ $errors->updatePassword->first('password') }}</p>
                @endif
            </div>

            <div>
                <label class="nexus-form-label">Confirmer le mot de passe</label>
                <input class="nexus-form-input" id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="••••••••">
                @if($errors->updatePassword->has('password_confirmation'))
                    <p class="nexus-form-error">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                @endif
            </div>
        </div>

        <div style="display:flex;align-items:center;gap:16px;">
            <button class="btn btn-primary" type="submit">Mettre à jour</button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" style="font-size:14px;color:#16a34a;font-weight:700;">
                    ✓ Mot de passe mis à jour
                </p>
            @endif
        </div>
    </form>
</section>

