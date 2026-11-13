<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') — ScamShield.ch</title>
    <style>
        /* Police embarquée dans le projet (public/fonts), sous licence libre SIL OFL : pas de dépendance à Internet. */
        @font-face { font-family: "Atkinson Hyperlegible"; font-style: normal; font-weight: 400; font-display: swap; src: url("/fonts/atkinson-hyperlegible-400-normal.woff2") format("woff2"); }
        @font-face { font-family: "Atkinson Hyperlegible"; font-style: italic; font-weight: 400; font-display: swap; src: url("/fonts/atkinson-hyperlegible-400-italic.woff2") format("woff2"); }
        @font-face { font-family: "Atkinson Hyperlegible"; font-style: normal; font-weight: 700; font-display: swap; src: url("/fonts/atkinson-hyperlegible-700-normal.woff2") format("woff2"); }
        /* Couleurs : bleu nuit pour la confiance, ambre réservé à la vigilance. Jamais de vert « tout va bien ». */
        :root {
            --nuit: #14263F; --ardoise: #2F5D8A; --ardoise-fonce: #234a70; --brume: #EEF2F6; --papier: #FFFFFF;
            --texte: #1E2B3A; --discret: #556273; --trait: #D5DCE4;
            --ambre: #B86E0B; --ambre-fond: #FFF3DC; --erreur: #A8261B; --erreur-fond: #FCEBE9; --confirme-fond: #E9F0F7;
            --rayon: 10px; --mesure: 68ch;
        }
        * { box-sizing: border-box; }
        /* Le texte grandit un peu avec l'écran, de 16 px sur téléphone à 19 px sur un très grand écran. */
        html { -webkit-text-size-adjust: 100%; font-size: clamp(16px, 0.5vw + 11px, 18px); }
        body { min-height: 100vh; display: flex; flex-direction: column; margin: 0; font-family: "Atkinson Hyperlegible", "Segoe UI", system-ui, sans-serif; font-size: 1.0625rem; background: var(--brume); color: var(--texte); line-height: 1.55; }
        a { color: var(--ardoise); text-underline-offset: .18em; }
        a:hover { color: var(--nuit); }
        :focus-visible { outline: 3px solid var(--ambre); outline-offset: 2px; border-radius: 4px; }

        header { background: var(--nuit); color: #fff; }
        header .contenu, main, footer .contenu { width: min(100% - 2.5rem, 72rem); margin-inline: auto; }
        header .contenu { padding: .85rem 0; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
        a.logo { display: flex; align-items: center; gap: .6rem; color: #fff; text-decoration: none; font-weight: 700; font-size: 1.25rem; letter-spacing: .01em; }
        a.logo svg { flex: none; }
        nav { display: flex; gap: .35rem; flex-wrap: wrap; align-items: center; }
        nav a, nav button { color: #dfe7f1; text-decoration: none; font: inherit; font-size: .98rem; background: none; border: none; cursor: pointer; padding: .4rem .7rem; border-radius: 6px; }
        nav a:hover, nav button:hover { background: rgba(255, 255, 255, .1); color: #fff; }
        nav a[aria-current="page"] { color: #fff; box-shadow: inset 0 -2px 0 var(--ambre); border-radius: 0; }
        nav .qui { color: #9fb2c8; font-size: .9rem; padding: .4rem .2rem .4rem .7rem; border-left: 1px solid rgba(255, 255, 255, .2); }

        main { flex: 1; padding: 1.3rem 0 1.9rem; }
        h1 { font-size: clamp(1.6rem, 1.2rem + 1.4vw, 2.1rem); line-height: 1.2; margin: 0 0 1rem; color: var(--nuit); }
        h2 { font-size: 1.25rem; color: var(--nuit); margin: 0 0 .9rem; }
        .carte { background: var(--papier); border: 1px solid var(--trait); border-radius: var(--rayon); padding: 1.4rem 1.5rem; margin-bottom: 1.25rem; }
        .aide { color: var(--discret); font-size: .92rem; margin: .35rem 0 0; }

        label { display: block; font-weight: 700; font-size: .95rem; margin-bottom: .35rem; color: var(--nuit); }
        select, input, textarea { font: inherit; padding: .65rem .8rem; border: 1px solid #b9c4d1; border-radius: 8px; width: 100%; background: #fff; color: var(--texte); }
        select:focus, input:focus, textarea:focus { border-color: var(--ardoise); outline: 3px solid rgba(47, 93, 138, .25); outline-offset: 0; }
        textarea { min-height: 8rem; resize: vertical; }
        button.bouton { font: inherit; font-weight: 700; background: var(--ardoise); color: #fff; border: none; border-radius: 8px; padding: .7rem 1.35rem; cursor: pointer; }
        button.bouton:hover { background: var(--ardoise-fonce); }
        button.bouton.secondaire { background: #fff; color: var(--ardoise); box-shadow: inset 0 0 0 1px #b9c4d1; }
        button.bouton.secondaire:hover { background: var(--brume); }
        button.bouton:disabled { opacity: .6; cursor: wait; }
        .champ { margin-bottom: 1rem; }
        .grille-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        .erreur-champ { color: var(--erreur); font-size: .9rem; margin: .35rem 0 0; }

        .message { padding: .85rem 1.1rem; border-radius: 8px; margin-bottom: 1.25rem; border: 1px solid; }
        .message.erreur { background: var(--erreur-fond); border-color: #f0c4bf; color: #6d1810; }
        .message.succes, .message.info { background: var(--confirme-fond); border-color: #c5d6e8; color: var(--nuit); }
        .bandeau-compte { display: flex; align-items: center; justify-content: space-between; gap: 1rem 1.5rem; flex-wrap: wrap; background: var(--ambre-fond); border: 1px solid #f0d29a; border-left: 4px solid var(--ambre); border-radius: 0 8px 8px 0; padding: .8rem 1.2rem; margin-bottom: 1rem; color: #5b3a07; }
        .bandeau-compte p { margin: 0; flex: 1 1 32rem; max-width: 62ch; }
        .bandeau-compte .actions { display: flex; gap: .6rem; flex-wrap: wrap; flex: none; }
        a.lien-bouton { display: inline-block; font-weight: 700; text-decoration: none; background: var(--ardoise); color: #fff; border-radius: 8px; padding: .55rem 1.15rem; }
        a.lien-bouton:hover { background: var(--ardoise-fonce); color: #fff; }
        a.lien-bouton.secondaire { background: #fff; color: var(--ardoise); box-shadow: inset 0 0 0 1px #b9c4d1; }
        fieldset:disabled { opacity: .55; }
        fieldset:disabled * { cursor: not-allowed; }
        .prudence { background: var(--ambre-fond); border-left: 4px solid var(--ambre); padding: .85rem 1.1rem; border-radius: 0 8px 8px 0; color: #5b3a07; margin: 0; }

        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { text-align: left; padding: .75rem 1rem; border-bottom: 1px solid var(--trait); }
        th { font-size: .9rem; color: var(--discret); font-weight: 700; background: #f7f9fb; }
        tbody tr:last-child td { border-bottom: none; }
        tr.cliquable { cursor: pointer; } tr.cliquable:hover, tr.cliquable:focus-within { background: #f4f7fa; }
        .statut { display: inline-block; padding: .12rem .6rem; border-radius: 999px; font-size: .85rem; font-weight: 700; white-space: nowrap; }
        .statut.EN_ATTENTE { background: var(--ambre-fond); color: #7a4a06; }
        .statut.VALIDE { background: #e2ebf5; color: var(--ardoise-fonce); }
        .statut.REJETE { background: #eceff2; color: var(--discret); }
        .valeur { font-variant-numeric: tabular-nums; word-break: break-all; font-weight: 700; color: var(--nuit); }
        dl { display: grid; grid-template-columns: 12rem 1fr; gap: .55rem 1rem; margin: 0; } dt { color: var(--discret); } dd { margin: 0; }
        /* Pied de page : un bandeau collé en bas de la fenêtre, même quand la page est courte. */
        footer { background: #E3E9F0; border-top: 1px solid var(--trait); color: var(--discret); font-size: .9rem; }
        footer .contenu { display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap; padding: 1rem 0; }
        footer p { max-width: 95ch; margin: 0; }
        footer .marque { display: flex; align-items: center; gap: .5rem; font-weight: 700; color: var(--nuit); }
        footer .signature { display: flex; flex-direction: column; gap: .15rem; }
        footer .copyright { font-size: .85rem; }
        [hidden] { display: none !important; }
        @media (max-width: 680px) {
            .grille-2 { grid-template-columns: 1fr; } dl { grid-template-columns: 1fr; } dt { margin-top: .4rem; }
            header .contenu { padding: .7rem 0 .4rem; }
            /* Sur téléphone, le menu devient une rangée qu'on fait défiler du doigt. */
            nav { width: 100%; flex-wrap: nowrap; overflow-x: auto; scrollbar-width: none; margin: 0 -.4rem; }
            nav a, nav button, nav .qui { white-space: nowrap; }
            main { padding-top: 1.4rem; }
            .carte { padding: 1.15rem 1.1rem; }
            /* Les tableaux deviennent des fiches : chaque cellule affiche son intitulé. */
            table.fiches thead { display: none; }
            table.fiches, table.fiches tbody, table.fiches tr, table.fiches td { display: block; width: 100%; }
            table.fiches tr { padding: .7rem 1rem; border-bottom: 1px solid var(--trait); }
            table.fiches td { border: none; padding: .2rem 0; display: flex; justify-content: space-between; gap: 1rem; }
            table.fiches td[data-label]::before { content: attr(data-label); flex: none; width: 7.5rem; text-align: left; color: var(--discret); font-weight: 400; }
            table.fiches td { text-align: right; overflow-wrap: anywhere; }
        }
        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }
    </style>
</head>
<body>
<header>
    <div class="contenu">
        <a class="logo" href="/" aria-label="ScamShield.ch, page d'accueil">
            <svg width="30" height="34" viewBox="0 0 30 34" aria-hidden="true">
                <path d="M15 1.5 27.5 6v9.6c0 7.9-5.3 14.2-12.5 16.9C7.8 29.8 2.5 23.5 2.5 15.6V6L15 1.5Z" fill="none" stroke="#fff" stroke-width="2.2" stroke-linejoin="round"/>
                <path d="M15 9.5v9" stroke="#E8A33A" stroke-width="2.6" stroke-linecap="round"/>
                <circle cx="15" cy="23.2" r="1.7" fill="#E8A33A"/>
            </svg>
            ScamShield.ch
        </a>
        <nav aria-label="Navigation principale">
            <a href="/">Vérifier</a>
            <a href="/signaler">Signaler</a>
            <a href="/aide">Aide</a>
            <a href="/mes-signalements" data-connecte hidden>Mes signalements</a>
            <a href="/moderation" data-moderateur hidden>Modération</a>
            <a href="/roles" data-admin hidden>Rôles</a>
            <a href="/connexion" data-deconnecte>Se connecter</a>
            <span class="qui" data-connecte hidden id="qui"></span>
            <button type="button" data-connecte hidden id="deconnexion">Se déconnecter</button>
        </nav>
    </div>
</header>

<main>
    @yield('contenu')
</main>

<footer>
    <div class="contenu">
        <div class="signature">
            <span class="marque">ScamShield.ch</span>
            <span class="copyright">&copy; {{ date('Y') }} Ana Maria Voisard</span>
        </div>
        <p>Prototype réalisé dans le cadre du cours C732 à l'ESIG. Les signalements publiés ont été vérifiés par un modérateur, mais l'absence de signalement ne garantit jamais qu'un contact est honnête.</p>
    </div>
</footer>

<script>
    // --- Outils communs à toutes les pages ---
    // Les pages utilisent l'API comme n'importe quel client : à la connexion, on garde le jeton
    // dans le navigateur (localStorage) et on l'envoie dans l'en-tête Authorization.
    const $ = (id) => document.getElementById(id);
    const session = {
        jeton: () => localStorage.getItem('scamshield.jeton'),
        utilisateur: () => JSON.parse(localStorage.getItem('scamshield.utilisateur') || 'null'),
        estModerateur: () => (session.utilisateur()?.roles || []).includes('MODERATEUR'),
        estAdmin: () => (session.utilisateur()?.roles || []).includes('ADMINISTRATEUR'),
        ouvrir(jeton, utilisateur) {
            localStorage.setItem('scamshield.jeton', jeton);
            localStorage.setItem('scamshield.utilisateur', JSON.stringify(utilisateur));
        },
        fermer() { localStorage.removeItem('scamshield.jeton'); localStorage.removeItem('scamshield.utilisateur'); },
    };

    const LIBELLES_STATUT = { EN_ATTENTE: 'En attente', VALIDE: 'Validé', REJETE: 'Rejeté' };
    const LIBELLES_CANAL = { APPEL: 'Appel', SMS: 'SMS', EMAIL: 'E-mail', SITE_WEB: 'Site web' };
    const LIBELLES_NATURE = { ARGENT: 'De l\'argent', IDENTIFIANTS: 'Des identifiants', CODE_SECURITE: 'Un code de sécurité', DONNEES_PERSONNELLES: 'Des données personnelles', CLIC_LIEN: 'Cliquer sur un lien', INSTALLATION_LOGICIEL: 'Installer un logiciel', AUTRE: 'Autre chose' };
    const dateSuisse = (iso) => iso ? new Date(iso).toLocaleDateString('fr-CH') : '—';
    const badgeStatut = (statut) => `<span class="statut ${statut}">${LIBELLES_STATUT[statut] || statut}</span>`;
    const echapper = (texte) => String(texte ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    // Appelle l'API ; renvoie { statut, donnees }. Un jeton refusé (401) ramène à la connexion.
    async function api(chemin, options = {}) {
        const entetes = { Accept: 'application/json', ...(options.body ? { 'Content-Type': 'application/json' } : {}) };
        if (session.jeton()) entetes.Authorization = 'Bearer ' + session.jeton();
        const reponse = await fetch('/api' + chemin, { ...options, headers: entetes });
        const donnees = reponse.status === 204 ? null : await reponse.json().catch(() => null);
        if (reponse.status === 401 && session.jeton()) {
            session.fermer();
            location.href = '/connexion?suite=' + encodeURIComponent(location.pathname);
        }
        return { statut: reponse.status, donnees };
    }

    // Les pages réservées aux comptes renvoient vers la connexion si personne n'est connecté.
    function exigerConnexion() {
        if (!session.jeton()) location.href = '/connexion?suite=' + encodeURIComponent(location.pathname);
    }

    // Affiche les erreurs de validation (422) sous les champs du formulaire.
    function afficherErreurs(formulaire, erreurs = {}) {
        formulaire.querySelectorAll('.erreur-champ').forEach((e) => e.remove());
        for (const [champ, messages] of Object.entries(erreurs)) {
            const cible = formulaire.querySelector(`[name="${champ}"]`);
            const p = document.createElement('p');
            p.className = 'erreur-champ';
            p.textContent = messages[0];
            (cible ? cible.closest('.champ') || cible.parentElement : formulaire).appendChild(p);
        }
    }

    function afficherMessage(id, type, texte) {
        const zone = $(id);
        zone.className = 'message ' + type;
        zone.innerHTML = texte;
        zone.hidden = false;
    }

    // Le menu s'adapte à la personne connectée.
    (function majMenu() {
        const connecte = !!session.jeton();
        document.querySelectorAll('[data-connecte]').forEach((e) => e.hidden = !connecte);
        document.querySelectorAll('[data-deconnecte]').forEach((e) => e.hidden = connecte);
        document.querySelectorAll('[data-moderateur]').forEach((e) => e.hidden = !session.estModerateur());
        document.querySelectorAll('[data-admin]').forEach((e) => e.hidden = !session.estAdmin());
        if (connecte) $('qui').textContent = session.utilisateur()?.name || '';
        document.querySelectorAll('nav a').forEach((lien) => { if (lien.getAttribute('href') === location.pathname) lien.setAttribute('aria-current', 'page'); });
        $('deconnexion').addEventListener('click', async () => {
            await api('/session', { method: 'DELETE' });
            session.fermer();
            location.href = '/';
        });
    })();
</script>
@stack('scripts')
</body>
</html>
