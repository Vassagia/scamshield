<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ScamShield.ch — Vérifier un contact suspect</title>
    <style>
        :root {
            --fond: #f4f6f9; --carte: #ffffff; --texte: #1d2733; --discret: #5b6878;
            --accent: #1f4e8c; --bordure: #d8dee6; --alerte-fond: #fff4e5; --alerte-bord: #e09b2d;
            --info-fond: #eef3fa; --erreur: #b3261e;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: var(--fond); color: var(--texte); line-height: 1.5; }
        header { background: var(--accent); color: #fff; padding: 1.25rem 1rem; }
        header .contenu, main { max-width: 720px; margin: 0 auto; }
        header h1 { margin: 0; font-size: 1.6rem; }
        header p { margin: .25rem 0 0; opacity: .9; }
        main { padding: 1.5rem 1rem 3rem; }
        .carte { background: var(--carte); border: 1px solid var(--bordure); border-radius: 10px; padding: 1.25rem; margin-bottom: 1.25rem; }
        form { display: grid; grid-template-columns: 160px 1fr auto; gap: .6rem; }
        select, input, button { font: inherit; padding: .6rem .75rem; border: 1px solid var(--bordure); border-radius: 6px; }
        button { background: var(--accent); color: #fff; border: none; cursor: pointer; font-weight: 600; }
        button:disabled { opacity: .6; cursor: wait; }
        .aide { color: var(--discret); font-size: .9rem; margin: .75rem 0 0; }
        .erreur { color: var(--erreur); font-weight: 600; margin: .75rem 0 0; }
        .valeur { font-family: ui-monospace, Consolas, monospace; font-size: 1.15rem; word-break: break-all; }
        .chiffre { font-size: 2.2rem; font-weight: 700; color: var(--accent); line-height: 1; }
        .grille { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin: 1rem 0; }
        .grille h3 { margin: 0 0 .3rem; font-size: .85rem; text-transform: uppercase; letter-spacing: .03em; color: var(--discret); }
        ul.categories { margin: 0; padding-left: 1.1rem; }
        .prudence { background: var(--alerte-fond); border-left: 4px solid var(--alerte-bord); padding: .75rem 1rem; border-radius: 6px; }
        .neutre { background: var(--info-fond); border-left-color: var(--accent); }
        footer { color: var(--discret); font-size: .85rem; text-align: center; }
        [hidden] { display: none !important; }
        @media (max-width: 560px) { form { grid-template-columns: 1fr; } .grille { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<header>
    <div class="contenu">
        <h1>ScamShield.ch</h1>
        <p>Vérifiez si un numéro, une adresse e-mail, un domaine ou un site a déjà été signalé.</p>
    </div>
</header>

<main>
    <section class="carte" aria-labelledby="titre-recherche">
        <h2 id="titre-recherche" style="margin-top:0">Rechercher un élément</h2>
        <form id="recherche">
            <select id="type" name="type" aria-label="Type d'élément">
                <option value="TELEPHONE">Téléphone</option>
                <option value="EMAIL">E-mail</option>
                <option value="DOMAINE">Domaine</option>
                <option value="URL">URL</option>
            </select>
            <input id="valeur" name="valeur" required placeholder="079 123 45 67" aria-label="Valeur à rechercher">
            <button type="submit" id="bouton">Rechercher</button>
        </form>
        <p class="aide">La recherche est anonyme et ne crée aucune donnée. Les signalements individuels ne sont jamais affichés.</p>
        <p class="erreur" id="erreur" role="alert" hidden></p>
    </section>

    <section class="carte" id="resultat" aria-live="polite" hidden>
        <h2 style="margin-top:0">Synthèse</h2>
        <p class="valeur" id="r-valeur"></p>
        <div class="grille">
            <div>
                <h3>Signalements validés</h3>
                <div class="chiffre" id="r-nombre"></div>
            </div>
            <div>
                <h3>Dernier signalement validé</h3>
                <div id="r-date"></div>
            </div>
        </div>
        <p id="r-domaine" class="aide" hidden></p>
        <div id="r-bloc-categories">
            <h3 style="font-size:.85rem;text-transform:uppercase;color:var(--discret);margin:0 0 .3rem">Catégories principales</h3>
            <ul class="categories" id="r-categories"></ul>
        </div>
        <p class="prudence" id="r-message" style="margin-top:1rem"></p>
    </section>

    <footer>ScamShield.ch — prototype réalisé dans le cadre du cours C732, ESIG.</footer>
</main>

<script>
    const exemples = { TELEPHONE: '079 123 45 67', EMAIL: 'info@exemple.ch', DOMAINE: 'exemple.ch', URL: 'https://exemple.ch/page' };
    const $ = (id) => document.getElementById(id);

    $('type').addEventListener('change', () => { $('valeur').placeholder = exemples[$('type').value]; });

    $('recherche').addEventListener('submit', async (evenement) => {
        evenement.preventDefault();
        $('erreur').hidden = true;
        $('bouton').disabled = true;

        const params = new URLSearchParams({ type: $('type').value, valeur: $('valeur').value });

        try {
            // La page consomme l'API publique A01, comme n'importe quel autre client.
            const reponse = await fetch('/api/reputation?' + params, { headers: { Accept: 'application/json' } });
            const donnees = await reponse.json();

            if (reponse.status === 422) {
                const messages = Object.values(donnees.errors || {}).flat();
                afficherErreur(messages[0] || donnees.message);
                return;
            }
            if (!reponse.ok) {
                throw new Error();
            }
            afficherSynthese(donnees);
        } catch (e) {
            // Une panne n'est jamais présentée comme « aucun signalement ».
            afficherErreur('Le service ne répond pas pour le moment. Réessayez plus tard.');
        } finally {
            $('bouton').disabled = false;
        }
    });

    function afficherErreur(message) {
        $('resultat').hidden = true;
        $('erreur').textContent = message;
        $('erreur').hidden = false;
    }

    // Donnée externe : la date de création du domaine, obtenue auprès du service public RDAP.
    function afficherDomaine(d) {
        const p = $('r-domaine');
        p.hidden = !d;
        if (!d) return;
        if (d.date_creation) {
            const date = new Date(d.date_creation).toLocaleDateString('fr-CH');
            const recent = d.age_jours < 90 ? ' — domaine très récent' : '';
            p.textContent = `Le domaine ${d.nom} a été créé le ${date}, il y a ${d.age_jours} jours${recent} (source : RDAP).`;
        } else {
            p.textContent = `Date de création du domaine ${d.nom} non disponible : le registre ne la publie pas ou ne connaît pas ce domaine (source : RDAP).`;
        }
    }

    function afficherSynthese(s) {
        $('r-valeur').textContent = s.element.valeur;
        $('r-nombre').textContent = s.nombre_signalements_valides;
        $('r-date').textContent = s.dernier_signalement_valide
            ? new Date(s.dernier_signalement_valide).toLocaleDateString('fr-CH')
            : '—';

        const liste = $('r-categories');
        liste.replaceChildren(...s.categories_principales.map((c) => {
            const li = document.createElement('li');
            li.textContent = `${c.libelle} (${c.nombre})`;
            return li;
        }));
        $('r-bloc-categories').hidden = s.categories_principales.length === 0;

        afficherDomaine(s.domaine);

        $('r-message').textContent = s.message;
        $('r-message').classList.toggle('neutre', s.nombre_signalements_valides === 0);
        $('resultat').hidden = false;
    }
</script>
</body>
</html>
