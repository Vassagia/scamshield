@extends('layouts.app')

@section('titre', 'Vérifier un contact suspect')

@section('contenu')
    <section class="carte">
        <h1>Vérifier un contact suspect</h1>
        <p class="aide" style="margin-top:-.5rem;margin-bottom:1rem">Numéro, adresse e-mail, domaine ou site : voyez s'il a déjà été signalé.</p>
        <form id="recherche" class="grille-recherche" style="display:grid;grid-template-columns:170px 1fr auto;gap:.6rem;align-items:end">
            <div>
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="TELEPHONE">Téléphone</option>
                    <option value="EMAIL">E-mail</option>
                    <option value="DOMAINE">Domaine</option>
                    <option value="URL">URL</option>
                </select>
            </div>
            <div>
                <label for="valeur">Valeur</label>
                <input id="valeur" name="valeur" required placeholder="079 123 45 67">
            </div>
            <button type="submit" class="bouton" id="bouton">Rechercher</button>
        </form>
        <p class="aide">La recherche est anonyme et ne crée aucune donnée. Les signalements individuels ne sont jamais affichés.</p>
        <p class="erreur-champ" id="erreur" role="alert" hidden></p>
    </section>

    <section class="carte" id="resultat" aria-live="polite" hidden>
        <h2 style="margin-top:0">Synthèse</h2>
        <p class="valeur" id="r-valeur" style="font-size:1.15rem"></p>
        <div class="grille-2" style="margin:1rem 0">
            <div>
                <p class="aide" style="margin:0">SIGNALEMENTS VALIDÉS</p>
                <div id="r-nombre" style="font-size:2.2rem;font-weight:700;color:var(--accent);line-height:1.1"></div>
            </div>
            <div>
                <p class="aide" style="margin:0">DERNIER SIGNALEMENT VALIDÉ</p>
                <div id="r-date" style="font-size:1.1rem"></div>
            </div>
        </div>
        <div id="r-bloc-categories">
            <p class="aide" style="margin:0">CATÉGORIES PRINCIPALES</p>
            <ul id="r-categories" style="margin:.3rem 0 0"></ul>
        </div>
        <p id="r-domaine" class="aide" hidden></p>
        <p class="prudence" id="r-message" style="margin-top:1rem"></p>
    </section>
@endsection

@push('scripts')
<script>
    const exemples = { TELEPHONE: '079 123 45 67', EMAIL: 'info@exemple.ch', DOMAINE: 'exemple.ch', URL: 'https://exemple.ch/page' };

    $('type').addEventListener('change', () => { $('valeur').placeholder = exemples[$('type').value]; });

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
            const recent = d.age_jours < 90 ? ' — domaine très récent' : '';
            p.textContent = `Le domaine ${d.nom} a été créé le ${dateSuisse(d.date_creation)}, il y a ${d.age_jours} jours${recent} (source : RDAP).`;
        } else {
            p.textContent = `Date de création du domaine ${d.nom} non disponible : le registre ne la publie pas ou ne connaît pas ce domaine (source : RDAP).`;
        }
    }

    function afficherSynthese(s) {
        $('r-valeur').textContent = s.element.valeur;
        $('r-nombre').textContent = s.nombre_signalements_valides;
        $('r-date').textContent = dateSuisse(s.dernier_signalement_valide);
        $('r-categories').replaceChildren(...s.categories_principales.map((c) => {
            const li = document.createElement('li');
            li.textContent = `${c.libelle} (${c.nombre})`;
            return li;
        }));
        $('r-bloc-categories').hidden = s.categories_principales.length === 0;
        afficherDomaine(s.domaine);
        $('r-message').textContent = s.message;
        $('resultat').hidden = false;
    }
</script>
@endpush
