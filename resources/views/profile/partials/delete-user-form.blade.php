<section>
    <header style="margin-bottom:24px;">
        <h2 style="font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:#dc2626;margin-bottom:8px;">
            Supprimer le compte
        </h2>
        <p style="font-size:15px;color:#64748b;">
            Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées.
        </p>
    </header>

    <button type="button" class="btn btn-danger" onclick="document.getElementById('delete-modal').style.display='flex'">
        Supprimer mon compte
    </button>

    <div id="delete-modal" style="display:{{ $errors->userDeletion->isNotEmpty() ? 'flex' : 'none' }};position:fixed;inset:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);z-index:100;align-items:center;justify-content:center;padding:24px;">
        <div class="nexus-card" style="width:100%;max-width:540px;margin:0;padding:32px;position:relative;animation:modalIn 0.3s ease-out;">
            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <h2 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;color:var(--ink);margin-bottom:8px;">
                    Êtes-vous sûr de vouloir supprimer votre compte ?
                </h2>
                <p style="font-size:15px;color:#64748b;margin-bottom:24px;line-height:1.5;">
                    Une fois votre compte supprimé, toutes vos données (missions, profil) seront définitivement effacées. Veuillez entrer votre mot de passe pour confirmer.
                </p>

                <div style="margin-bottom:32px;">
                    <label class="nexus-form-label">Mot de passe pour confirmer</label>
                    <input id="password" name="password" type="password" class="nexus-form-input" placeholder="••••••••" style="font-size:20px;">
                    @if($errors->userDeletion->has('password'))
                        <p class="nexus-form-error">{{ $errors->userDeletion->first('password') }}</p>
                    @endif
                </div>

                <div style="display:flex;justify-content:flex-end;gap:12px;">
                    <button type="button" class="btn btn-outline" onclick="document.getElementById('delete-modal').style.display='none'">
                        Annuler
                    </button>
                    <button type="submit" class="btn" style="background:#dc2626;color:#fff;">
                        Oui, supprimer définitivement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        @keyframes modalIn {
            from { opacity:0; transform:translateY(20px) scale(0.95); }
            to { opacity:1; transform:translateY(0) scale(1); }
        }
    </style>
</section>

