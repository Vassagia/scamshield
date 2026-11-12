@extends('layouts.app')

@section('titre', 'Signalements à examiner')

@section('contenu')
    {{-- Espace personnel : sans compte, on part vers la connexion avant que la page ne s'affiche (pas de clignotement). --}}
    <script>if (!localStorage.getItem('scamshield.jeton')) location.replace('/connexion?suite=' + encodeURIComponent(location.pathname));</script>
    <h1>Signalements à examiner</h1>
    <div id="message" hidden></div>

    <section class="carte" id="file-vide" hidden>
        <p style="margin:0">Aucun signalement à traiter pour le moment.</p>
    </section>

    <section class="carte" id="bloc-file" hidden style="padding:0;overflow-x:auto">
        <table class="fiches">
            <thead><tr><th>Élément</th><th>Catégorie</th><th>Date du contact</th><th></th></tr></thead>
            <tbody id="file"></tbody>
        </table>
    </section>
    <p class="aide">Les plus anciens d'abord. Vos propres signalements n'apparaissent jamais ici : un autre modérateur s'en charge.</p>
@endsection

@push('scripts')
<script>
    exigerConnexion();
    const CATEGORIES = @json($libellesCategories);

    (async function chargerFile() {
        const { statut, donnees } = await api('/moderation/signalements');
        if (statut === 403) {
            afficherMessage('message', 'erreur', 'Cette page est réservée aux modérateurs. Votre compte n\'a pas ce rôle.');
            return;
        }
        if (statut !== 200) return;
        const file = donnees.signalements;
        $('file-vide').hidden = file.length > 0;
        $('bloc-file').hidden = file.length === 0;
        $('file').innerHTML = file.map((s) => `
            <tr>
                <td class="valeur" data-label="Élément">${echapper(s.element.valeur)}</td>
                <td data-label="Catégorie">${echapper(CATEGORIES[s.categorie] || s.categorie)}</td>
                <td data-label="Date du contact">${dateSuisse(s.date_contact)}</td>
                <td><a href="/moderation/${s.id}">Examiner</a></td>
            </tr>`).join('');
    })();
</script>
@endpush
