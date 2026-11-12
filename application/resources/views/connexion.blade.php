@extends('layouts.app')

@section('titre', 'Connexion')

@section('contenu')
    <style>
        .grille-2 > .carte { display: flex; flex-direction: column; margin-bottom: 0; }
        .pourquoi { margin-top: auto; padding-top: 1.4rem; border-top: 1px solid var(--trait); }
        .pourquoi h3 { font-size: 1.02rem; color: var(--nuit); margin: 1.2rem 0 .4rem; }
        .pourquoi p { color: var(--discret); font-size: .95rem; margin: 0 0 .55rem; }
        form + .pourquoi { margin-top: 1.6rem; }
    </style>
    <h1>Se connecter ou créer un compte</h1>
    <div id="message" hidden></div>

    <div class="grille-2">
        <section class="carte">
            <h2 style="margin-top:0">Se connecter</h2>
            <form id="form-connexion" novalidate>
                <div class="champ"><label for="c-email">E-mail</label><input id="c-email" name="email" type="email" autocomplete="username" required></div>
                <div class="champ"><label for="c-password">Mot de passe</label><input id="c-password" name="password" type="password" autocomplete="current-password" required></div>
                <button class="bouton" type="submit">Se connecter</button>
            </form>
            <div class="pourquoi">
                <h3>À quoi sert un compte ?</h3>
                <p>Il vous permet de signaler une tentative d'arnaque et de suivre ce que deviennent vos signalements.</p>
                <p>La vérification d'un numéro, d'une adresse e-mail ou d'un site reste ouverte à tous, sans compte. Votre nom n'est jamais affiché à côté de vos signalements.</p>
            </div>
        </section>

        <section class="carte">
            <h2 style="margin-top:0">Créer un compte</h2>
            <form id="form-inscription" novalidate>
                <div class="champ"><label for="i-name">Nom</label><input id="i-name" name="name" required></div>
                <div class="champ"><label for="i-email">E-mail</label><input id="i-email" name="email" type="email" autocomplete="email" required></div>
                <div class="champ"><label for="i-password">Mot de passe</label><input id="i-password" name="password" type="password" autocomplete="new-password" required><p class="aide">8 caractères au moins.</p></div>
                <div class="champ"><label for="i-confirmation">Confirmer le mot de passe</label><input id="i-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
                <button class="bouton" type="submit">Créer mon compte</button>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    const suite = new URLSearchParams(location.search).get('suite') || '/mes-signalements';
    const valeurs = (form) => Object.fromEntries(new FormData(form));

    async function connecter(email, password) {
        const { statut, donnees } = await api('/session', { method: 'POST', body: JSON.stringify({ email, password }) });
        if (statut === 200) {
            session.ouvrir(donnees.jeton, donnees.utilisateur);
            location.href = suite;
        }
        return { statut, donnees };
    }

    $('form-connexion').addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.target;
        const { email, password } = valeurs(form);
        const { statut, donnees } = await connecter(email, password);
        afficherErreurs(form, statut === 422 ? donnees.errors : {});
        if (statut === 401) afficherMessage('message', 'erreur', 'Identifiants incorrects.');
    });

    $('form-inscription').addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.target;
        const donneesForm = valeurs(form);
        const { statut, donnees } = await api('/comptes', { method: 'POST', body: JSON.stringify(donneesForm) });
        afficherErreurs(form, statut === 422 ? donnees.errors : {});
        // Une fois le compte créé, on connecte directement la personne.
        if (statut === 201) await connecter(donneesForm.email, donneesForm.password);
    });

    // Le message dépend de l'endroit d'où l'on vient.
    if (suite === '/signaler') {
        afficherMessage('message', 'info', 'Pour envoyer un signalement, connectez-vous ou créez un compte. Vous reviendrez ensuite directement au formulaire.');
    } else if (new URLSearchParams(location.search).has('suite')) {
        afficherMessage('message', 'info', 'Cette page est réservée aux personnes connectées. Connectez-vous pour continuer.');
    }
</script>
@endpush
