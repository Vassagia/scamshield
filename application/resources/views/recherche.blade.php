@extends('layouts.app')

@section('titre', 'Vérifier un contact suspect')

@section('contenu')
    <style>
        .accueil { padding: 1.5rem 0 2rem; }
        .accueil h1 { font-size: clamp(2rem, 1.3rem + 2.6vw, 3rem); max-width: 18ch; margin-bottom: .6rem; letter-spacing: -.01em; }
        .accueil .chapeau { font-size: 1.2rem; color: var(--discret); max-width: 52ch; margin: 0 0 1.75rem; }
        .barre { display: grid; grid-template-columns: 11rem 1fr auto; background: #fff; border: 2px solid var(--nuit); border-radius: 12px; overflow: hidden; max-width: 46rem; }
        .barre select, .barre input { border: none; border-radius: 0; font-size: 1.15rem; padding: 1rem 1.1rem; }
        .barre select { background: #f7f9fb; border-right: 1px solid var(--trait); font-weight: 700; color: var(--nuit); }
        .barre input:focus, .barre select:focus { outline: none; box-shadow: inset 0 0 0 3px rgba(47, 93, 138, .3); }
        .barre button.bouton { border-radius: 0; font-size: 1.1rem; padding: 0 1.8rem; }
        .exemples { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; margin-top: 1rem; color: var(--discret); font-size: .95rem; }
        .exemples button { font: inherit; font-size: .95rem; background: #fff; color: var(--ardoise); border: 1px solid #c8d3df; border-radius: 999px; padding: .3rem .85rem; cursor: pointer; }
        .exemples button:hover { border-color: var(--ardoise); }
        .resultat { max-width: 46rem; background: #fff; border-radius: 12px; border: 1px solid var(--trait); padding: 1.6rem 1.75rem; margin-top: 1.75rem; animation: apparaitre .35s ease-out; }
        @keyframes apparaitre { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
        .resultat .element { font-size: 1.5rem; font-weight: 700; color: var(--nuit); margin: 0 0 .25rem; word-break: break-all; }
        .resultat .constat { display: flex; align-items: center; gap: .9rem; font-size: 1.15rem; margin: .5rem 0 1.1rem; max-width: 40rem; }
        .resultat .constat strong { font-size: 2.8rem; line-height: 1; color: var(--nuit); }
        .resultat .constat strong:empty { display: none; }
        .categories { display: flex; flex-wrap: wrap; gap: .45rem; list-style: none; padding: 0; margin: 0 0 1rem; }
        .categories li { background: var(--brume); border-radius: 6px; padding: .3rem .7rem; font-size: .95rem; }
        .domaine { border-top: 1px solid var(--trait); padding-top: .9rem; margin: 0 0 1rem; color: var(--discret); }
        .domaine.recent { color: #7a4a06; font-weight: 700; }
        .etapes { max-width: 52rem; margin: 3rem 0 0; padding: 0; list-style: none; display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; counter-reset: etape; }
        .etapes li { counter-increment: etape; color: var(--discret); font-size: .98rem; }
        .etapes li::before { content: counter(etape); display: inline-grid; place-items: center; width: 1.9rem; height: 1.9rem; border-radius: 50%; background: var(--nuit); color: #fff; font-weight: 700; margin-bottom: .5rem; }
        .etapes strong { display: block; color: var(--nuit); font-size: 1.05rem; margin-bottom: .2rem; }
        @media (max-width: 680px) {
            .barre { grid-template-columns: 1fr; } .barre select { border-right: none; border-bottom: 1px solid var(--trait); }
            .barre button.bouton { padding: .9rem; } .etapes { grid-template-columns: 1fr; }
        }
    </style>

    <section class="accueil">
        <h1>On vous a contacté ? Vérifiez avant de répondre.</h1>
        <p class="chapeau">Un numéro, une adresse e-mail ou un site vous paraît suspect ? Voyez si d'autres personnes l'ont déjà signalé.</p>

        <form id="recherche" class="barre" role="search">
            <label for="type" class="visuellement-cache" style="position:absolute;left:-9999px">Type d'élément</label>
            <select id="type" name="type">
                <option value="TELEPHONE">Téléphone</option>
                <option value="EMAIL">E-mail</option>
                <option value="DOMAINE">Domaine</option>
                <option value="URL">Adresse web</option>
            </select>
            <label for="valeur" style="position:absolute;left:-9999px">Ce que vous voulez vérifier</label>
            <input id="valeur" name="valeur" required placeholder="079 123 45 67" autocomplete="off">
            <button type="submit" class="bouton" id="bouton">Vérifier</button>
        </form>
        <p class="erreur-champ" id="erreur" role="alert" hidden></p>

        <div class="exemples">
            <span>Essayer avec</span>
            <button type="button" data-type="TELEPHONE" data-valeur="079 555 01 01">079 555 01 01</button>
            <button type="button" data-type="EMAIL" data-valeur="securite@banque-alerte-ch.info">securite@banque-alerte-ch.info</button>
            <button type="button" data-type="DOMAINE" data-valeur="wikipedia.org">wikipedia.org</button>
        </div>

        <section class="resultat" id="resultat" aria-live="polite" hidden>
            <p class="element" id="r-valeur"></p>
            <p class="constat" id="r-constat"><strong id="r-nombre"></strong> <span id="r-phrase"></span></p>
            <div id="r-bloc-categories">
                <ul class="categories" id="r-categories"></ul>
            </div>
            <p class="domaine" id="r-domaine" hidden></p>
            <p class="prudence" id="r-message"></p>
            <span id="r-date" hidden></span>
        </section>

        <ol class="etapes" aria-label="Comment fonctionne ScamShield.ch">
            <li><strong>Vous signalez</strong>Après un appel, un SMS ou un e-mail douteux, vous décrivez ce qui s'est passé.</li>
            <li><strong>Un modérateur vérifie</strong>Chaque signalement est relu avant d'être pris en compte. Personne ne valide le sien.</li>
            <li><strong>Tout le monde en profite</strong>La recherche indique combien de signalements vérifiés existent, sans jamais révéler qui les a faits.</li>
        </ol>
    </section>
@endsection

@push('scripts')
<script>
    const exemples = { TELEPHONE: '079 123 45 67', EMAIL: 'info@exemple.ch', DOMAINE: 'exemple.ch', URL: 'https://exemple.ch/page' };

    $('type').addEventListener('change', () => { $('valeur').placeholder = exemples[$('type').value]; });

    // Un clic sur un exemple remplit le formulaire et lance la vérification.
    document.querySelectorAll('.exemples button').forEach((b) => b.addEventListener('click', () => {
        $('type').value = b.dataset.type;
        $('valeur').value = b.dataset.valeur;
        $('recherche').requestSubmit();
    }));

    $('recherche').addEventListener('submit', async (evenement) => {
        evenement.preventDefault();
        $('erreur').hidden = true;
        $('bouton').disabled = true;
        try {
            // La page consomme l'API publique A01, comme n'importe quel autre client.
            const params = new URLSearchParams({ type: $('type').value, valeur: $('valeur').value });
            const { statut, donnees } = await api('/reputation?' + params);
            if (statut === 422) {
                afficherErreur(Object.values(donnees.errors || {}).flat()[0] || donnees.message);
            } else if (statut !== 200) {
                throw new Error();
            } else {
                afficherSynthese(donnees);
            }
        } catch (e) {
            // Une panne n'est jamais présentée comme « aucun signalement ».
            afficherErreur('Le service ne répond pas pour le moment. Réessayez dans un instant.');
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
        p.classList.remove('recent');
        if (!d) return;
        if (d.date_creation) {
            const recent = d.age_jours < 90;
            p.classList.toggle('recent', recent);
            p.textContent = `Le domaine ${d.nom} existe depuis le ${dateSuisse(d.date_creation)}, soit ${d.age_jours} jours.`
                + (recent ? ' C\'est très récent : les sites frauduleux sont souvent créés quelques jours avant une arnaque.' : '')
                + ' Source : registre des noms de domaine (RDAP).';
        } else {
            p.textContent = `La date de création du domaine ${d.nom} n'est pas publiée par son registre. Source : RDAP.`;
        }
    }

    function afficherSynthese(s) {
        const n = s.nombre_signalements_valides;
        $('r-valeur').textContent = s.element.valeur;
        $('r-nombre').textContent = n > 0 ? n : '';
        $('r-phrase').textContent = n === 0
            ? 'Aucun signalement vérifié pour l\'instant.'
            : (n === 1 ? 'signalement vérifié par un modérateur' : 'signalements vérifiés par un modérateur')
              + `, le plus récent pour un contact du ${dateSuisse(s.dernier_signalement_valide)}.`;
        $('r-date').textContent = dateSuisse(s.dernier_signalement_valide);
        $('r-categories').replaceChildren(...s.categories_principales.map((c) => {
            const li = document.createElement('li');
            li.textContent = c.nombre > 1 ? `${c.libelle} (${c.nombre})` : c.libelle;
            return li;
        }));
        $('r-bloc-categories').hidden = s.categories_principales.length === 0;
        afficherDomaine(s.domaine);
        $('r-message').textContent = s.message;
        // On relance l'animation d'apparition à chaque nouvelle recherche.
        $('resultat').hidden = true;
        void $('resultat').offsetWidth;
        $('resultat').hidden = false;
    }
</script>
@endpush
