@extends('layouts.app')

@section('titre', 'Examiner un signalement')

@section('contenu')
    {{-- Espace personnel : sans compte, on part vers la connexion avant que la page ne s'affiche (pas de clignotement). --}}
    <script>if (!localStorage.getItem('scamshield.jeton')) location.replace('/connexion?suite=' + encodeURIComponent(location.pathname));</script>
    <p><a href="/moderation">Retour à la file des signalements</a></p>
    <h1>Examiner le signalement n° {{ $id }}</h1>
    <div id="message" hidden></div>

    <div class="grille-2" id="examen" hidden>
        <section class="carte">
            <h2 style="margin-top:0">Ce qui a été déclaré</h2>
            <dl id="signalement"></dl>
        </section>

        <section class="carte">
            <h2 style="margin-top:0">Décision</h2>
            <p class="aide" style="margin-top:0">Avant de décider, vérifiez que :</p>
            <ul style="margin:.3rem 0 1rem;padding-left:1.2rem">
                <li>les informations sont complètes et cohérentes ;</li>
                <li>le comportement décrit est objectivement suspect ;</li>
                <li>l'élément correspond bien au contact décrit ;</li>
                <li>ce n'est ni un doublon ni un abus.</li>
            </ul>
            <form id="form-decision" novalidate>
                <div class="champ">
                    <label for="justification">Justification</label>
                    <textarea id="justification" name="justification" maxlength="2000" placeholder="Pourquoi je valide ou je rejette ce signalement"></textarea>
                </div>
                <div style="display:flex;gap:.6rem">
                    <button class="bouton" type="submit" data-statut="VALIDE">Valider</button>
                    <button class="bouton secondaire" type="submit" data-statut="REJETE">Rejeter</button>
                </div>
                <p class="aide">Une décision est définitive. Pour corriger une erreur, on enregistre une nouvelle décision ; la précédente reste dans l'historique.</p>
            </form>
        </section>
    </div>

    <section class="carte" id="bloc-historique" hidden>
        <h2 style="margin-top:0">Historique des décisions</h2>
        <p class="aide" id="historique-vide" style="margin:0">Aucune décision pour l'instant.</p>
        <table id="historique" hidden>
            <thead><tr><th>Date</th><th>Modérateur</th><th>Changement</th><th>Justification</th></tr></thead>
            <tbody></tbody>
        </table>
    </section>
@endsection

@push('scripts')
<script>
    exigerConnexion();
    const ID = {{ $id }};
    let statutChoisi = null;

    async function charger() {
        const { statut, donnees: s } = await api('/moderation/signalements/' + ID);
        if (statut === 403) {
            const message = s?.message?.includes('propre')
                ? 'Vous êtes l\'auteur de ce signalement : un autre modérateur doit s\'en charger.'
                : 'Cette page est réservée aux modérateurs. Votre compte n\'a pas ce rôle.';
            afficherMessage('message', 'erreur', message);
            return;
        }
        if (statut === 404) {
            afficherMessage('message', 'erreur', 'Ce signalement n\'existe pas.');
            return;
        }
        if (statut !== 200) return;

        $('signalement').innerHTML = `
            <dt>Élément</dt><dd class="valeur">${echapper(s.element.valeur)}</dd>
            <dt>Statut actuel</dt><dd>${badgeStatut(s.statut)}</dd>
            <dt>Date du contact</dt><dd>${dateSuisse(s.date_contact)}</dd>
            <dt>Canal</dt><dd>${LIBELLES_CANAL[s.canal] || s.canal}</dd>
            <dt>Catégorie</dt><dd>${echapper(s.categorie.libelle)}</dd>
            <dt>Demande</dt><dd>${LIBELLES_NATURE[s.nature_demande] || s.nature_demande}</dd>
            <dt>Identité prétendue</dt><dd>${echapper(s.identite_pretendue) || '—'}</dd>
            <dt>Ce qui s'est passé</dt><dd>${echapper(s.description)}</dd>
            <dt>Déposé le</dt><dd>${dateSuisse(s.depose_le)}</dd>`;

        // Historique des décisions (3.9) : toutes les décisions, de la plus ancienne à la plus récente.
        const lignes = s.decisions.map((d) => `
            <tr>
                <td>${new Date(d.created_at).toLocaleString('fr-CH')}</td>
                <td>n° ${d.moderateur_id}</td>
                <td>${badgeStatut(d.ancien_statut)} → ${badgeStatut(d.nouveau_statut)}</td>
                <td>${echapper(d.justification)}</td>
            </tr>`).join('');
        $('historique').querySelector('tbody').innerHTML = lignes;
        $('historique').hidden = s.decisions.length === 0;
        $('historique-vide').hidden = s.decisions.length > 0;

        $('examen').hidden = false;
        $('bloc-historique').hidden = false;
    }

    document.querySelectorAll('#form-decision button').forEach((b) => b.addEventListener('click', () => statutChoisi = b.dataset.statut));

    $('form-decision').addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.target;
        const { statut, donnees } = await api(`/moderation/signalements/${ID}/decisions`, {
            method: 'POST',
            body: JSON.stringify({ nouveau_statut: statutChoisi, justification: $('justification').value }),
        });
        afficherErreurs(form, statut === 422 ? donnees.errors : {});
        if (statut === 201) {
            $('justification').value = '';
            afficherMessage('message', 'succes', `Décision enregistrée : le signalement est maintenant « ${LIBELLES_STATUT[donnees.nouveau_statut]} ». <a href="/moderation">Retour à la file</a>`);
            await charger();
            window.scrollTo(0, 0);
        }
    });

    charger();
</script>
@endpush
