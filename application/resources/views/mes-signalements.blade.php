@extends('layouts.app')

@section('titre', 'Mes signalements')

@section('contenu')
    {{-- Espace personnel : sans compte, on part vers la connexion avant que la page ne s'affiche (pas de clignotement). --}}
    <script>if (!localStorage.getItem('scamshield.jeton')) location.replace('/connexion?suite=' + encodeURIComponent(location.pathname));</script>
    <h1>Mes signalements</h1>

    <section class="carte" id="liste-vide" hidden>
        <p style="margin:0">Vous n'avez encore rien signalé. <a href="/signaler">Signaler une tentative d'arnaque</a></p>
    </section>

    <section class="carte" id="bloc-liste" hidden style="padding:0;overflow-x:auto">
        <table class="fiches">
            <thead><tr><th>Élément</th><th>Catégorie</th><th>Date du contact</th><th>Statut</th></tr></thead>
            <tbody id="liste"></tbody>
        </table>
    </section>
    <p class="aide">Cliquez sur une ligne pour revoir ce que vous avez déclaré.</p>

    <section class="carte" id="detail" hidden>
        <h2 style="margin-top:0">Détail du signalement</h2>
        <dl id="detail-contenu"></dl>
    </section>
@endsection

@push('scripts')
<script>
    exigerConnexion();
    const CATEGORIES = @json($libellesCategories);

    async function chargerListe() {
        const { statut, donnees } = await api('/mes-signalements');
        if (statut !== 200) return;
        const signalements = donnees.signalements;
        $('liste-vide').hidden = signalements.length > 0;
        $('bloc-liste').hidden = signalements.length === 0;
        $('liste').innerHTML = signalements.map((s) => `
            <tr class="cliquable" data-id="${s.id}">
                <td class="valeur" data-label="Élément">${echapper(s.element.valeur)}</td>
                <td data-label="Catégorie">${echapper(CATEGORIES[s.categorie] || s.categorie)}</td>
                <td data-label="Date du contact">${dateSuisse(s.date_contact)}</td>
                <td data-label="Statut">${badgeStatut(s.statut)}</td>
            </tr>`).join('');
        document.querySelectorAll('#liste tr').forEach((ligne) => ligne.addEventListener('click', () => afficherDetail(ligne.dataset.id)));
    }

    async function afficherDetail(id) {
        const { statut, donnees: s } = await api('/mes-signalements/' + id);
        if (statut !== 200) return;
        $('detail-contenu').innerHTML = `
            <dt>Élément</dt><dd class="valeur">${echapper(s.element.valeur)}</dd>
            <dt>Statut</dt><dd>${badgeStatut(s.statut)}</dd>
            <dt>Date du contact</dt><dd>${dateSuisse(s.date_contact)}</dd>
            <dt>Canal</dt><dd>${LIBELLES_CANAL[s.canal] || s.canal}</dd>
            <dt>Catégorie</dt><dd>${echapper(s.categorie.libelle)}</dd>
            <dt>Demande</dt><dd>${LIBELLES_NATURE[s.nature_demande] || s.nature_demande}</dd>
            <dt>Identité prétendue</dt><dd>${echapper(s.identite_pretendue) || '—'}</dd>
            <dt>Ce qui s'est passé</dt><dd>${echapper(s.description)}</dd>
            <dt>Déposé le</dt><dd>${dateSuisse(s.depose_le)}</dd>`;
        $('detail').hidden = false;
        $('detail').scrollIntoView({ behavior: 'smooth' });
    }

    chargerListe();
</script>
@endpush
