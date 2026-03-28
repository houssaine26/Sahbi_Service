<section>
    <header style="margin-bottom:32px;">
        <h2 style="font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:var(--ink);margin-bottom:8px;">
            Informations du profil
        </h2>
        <p style="font-size:15px;color:#64748b;">
            Mettez à jour les informations de votre compte professionnel et l'adresse email.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="nexus-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px;">
            <div>
                <label class="nexus-form-label">Nom complet</label>
                <input class="nexus-form-input" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                @error('name') <p class="nexus-form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="nexus-form-label">Adresse Email</label>
                <input class="nexus-form-input" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                @error('email') <p class="nexus-form-error">{{ $message }}</p> @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div style="margin-top:12px;">
                        <p style="font-size:13px;color:#b45309;font-weight:600;">
                            Votre adresse email n'est pas vérifiée.
                        </p>
                        <button form="send-verification" style="background:none;border:none;color:var(--accent);font-size:13px;font-weight:700;cursor:pointer;text-decoration:underline;">
                            Cliquer ici pour renvoyer l'email de vérification.
                        </button>

                        @if (session('status') === 'verification-link-sent')
                            <p style="font-size:13px;color:#16a34a;font-weight:600;margin-top:4px;">
                                Un nouveau lien a été envoyé.
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div style="display:flex;align-items:center;gap:16px;">
            <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" style="font-size:14px;color:#16a34a;font-weight:700;">
                    ✓ Modifications sauvegardées
                </p>
            @endif
        </div>
    </form>
</section>

