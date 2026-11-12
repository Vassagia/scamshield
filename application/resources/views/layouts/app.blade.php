<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') — ScamShield.ch</title>
    <style>
        :root {
            --fond: #f4f6f9; --carte: #ffffff; --texte: #1d2733; --discret: #5b6878;
            --accent: #1f4e8c; --bordure: #d8dee6; --alerte-fond: #fff4e5; --alerte-bord: #e09b2d;
            --info-fond: #eef3fa; --erreur: #b3261e; --succes-fond: #e8f3e8; --succes-bord: #4e9a4e;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: var(--fond); color: var(--texte); line-height: 1.5; }
        header { background: var(--accent); color: #fff; }
        header .contenu { max-width: 960px; margin: 0 auto; padding: .9rem 1rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
        header a.logo { color: #fff; font-size: 1.35rem; font-weight: 700; text-decoration: none; }
        nav { display: flex; gap: 1.1rem; flex-wrap: wrap; align-items: center; }
        nav a, nav button { color: #fff; text-decoration: none; font: inherit; font-weight: 500; background: none; border: none; cursor: pointer; padding: 0; }
        nav a:hover, nav button:hover { text-decoration: underline; }
        nav .qui { opacity: .8; font-size: .9rem; }
        main { max-width: 960px; margin: 0 auto; padding: 1.5rem 1rem 3rem; }
        h1 { font-size: 1.6rem; margin: 0 0 1rem; }
        .carte { background: var(--carte); border: 1px solid var(--bordure); border-radius: 10px; padding: 1.25rem; margin-bottom: 1.25rem; }
        label { display: block; font-weight: 500; font-size: .9rem; margin-bottom: .3rem; }
        select, input, textarea, button.bouton { font: inherit; padding: .55rem .7rem; border: 1px solid var(--bordure); border-radius: 6px; width: 100%; background: #fff; }
        textarea { min-height: 7rem; resize: vertical; }
        button.bouton { background: var(--accent); color: #fff; border: none; cursor: pointer; font-weight: 600; width: auto; padding: .6rem 1.2rem; }
        button.bouton.secondaire { background: #fff; color: var(--accent); border: 1px solid var(--bordure); }
        button.bouton:disabled { opacity: .6; cursor: wait; }
        .champ { margin-bottom: .9rem; }
        .grille-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .aide { color: var(--discret); font-size: .85rem; margin: .3rem 0 0; }
        .erreur-champ { color: var(--erreur); font-size: .85rem; margin: .3rem 0 0; }
        .message { padding: .75rem 1rem; border-radius: 6px; border-left: 4px solid; margin-bottom: 1rem; }
        .message.erreur { background: #fdecea; border-color: var(--erreur); }
        .message.succes { background: var(--succes-fond); border-color: var(--succes-bord); }
        .message.info { background: var(--info-fond); border-color: var(--accent); }
        .prudence { background: var(--alerte-fond); border-left: 4px solid var(--alerte-bord); padding: .75rem 1rem; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { text-align: left; padding: .6rem .75rem; border-bottom: 1px solid var(--bordure); font-size: .95rem; }
        th { background: var(--info-fond); font-weight: 600; }
        tr.cliquable { cursor: pointer; } tr.cliquable:hover { background: var(--fond); }
        .statut { display: inline-block; padding: .1rem .55rem; border-radius: 999px; font-size: .8rem; font-weight: 600; }
        .statut.EN_ATTENTE { background: #fff4e5; color: #8a5a00; } .statut.VALIDE { background: #e3eefc; color: #1f4e8c; } .statut.REJETE { background: #eceff3; color: #5b6878; }
        .valeur { font-family: ui-monospace, Consolas, monospace; word-break: break-all; }
        dl { display: grid; grid-template-columns: 11rem 1fr; gap: .4rem 1rem; margin: 0; } dt { color: var(--discret); } dd { margin: 0; }
        footer { color: var(--discret); font-size: .85rem; text-align: center; padding-bottom: 2rem; }
        [hidden] { display: none !important; }
        @media (max-width: 640px) { .grille-2 { grid-template-columns: 1fr; } dl { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<header>
    <div class="contenu">
        <a class="logo" href="/">ScamShield.ch</a>
        <nav>
            <a href="/">Rechercher</a>
            <a href="/signaler">Signaler</a>
            <a href="/mes-signalements" data-connecte hidden>Mes signalements</a>
            <a href="/moderation" data-moderateur hidden>Modération</a>
            <a href="/connexion" data-deconnecte>Se connecter</a>
            <span class="qui" data-connecte hidden id="qui"></span>
            <button type="button" data-connecte hidden id="deconnexion">Se déconnecter</button>
        </nav>
    </div>
</header>

<main>
    @yield('contenu')
</main>

<footer>ScamShield.ch — prototype réalisé dans le cadre du cours C732, ESIG.</footer>

<script>
    // --- Outils communs à toutes les pages ---
    // Les pages utilisent l'API comme n'importe quel client : à la connexion, on garde le jeton
    // dans le navigateur (localStorage) et on l'envoie dans l'en-tête Authorization.
    const $ = (id) => document.getElementById(id);
    const session = {
        jeton: () => localStorage.getItem('scamshield.jeton'),
        utilisateur: () => JSON.parse(localStorage.getItem('scamshield.utilisateur') || 'null'),
        estModerateur: () => (session.utilisateur()?.roles || []).includes('MODERATEUR'),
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
        if (connecte) $('qui').textContent = session.utilisateur()?.name || '';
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
