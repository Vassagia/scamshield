@extends('layouts.app')

@section('titre', 'Signaler une tentative d\'arnaque')

@section('contenu')
    <h1>Signaler une tentative d'arnaque</h1>
    <div id="message" hidden></div>

    {{-- Visiteur non connecté : on montre le formulaire, mais on explique qu'il faut un compte pour l'envoyer. --}}
    <div class="bandeau-compte" id="bandeau-compte" hidden>
        <p><strong>Pour envoyer un signalement, il faut un compte.</strong> Il vous permet de suivre ce que deviennent vos signalements. Vérifier un contact, en revanche, reste ouvert à tous.</p>
        <p class="actions">
            <a class="lien-bouton" href="/connexion?suite=/signaler">Se connecter</a>
            <a class="lien-bouton secondaire" href="/connexion?suite=/signaler#form-inscription">Créer un compte</a>
        </p>
    </div>

    <section class="carte">
        <form id="form-signalement" novalidate>
            <fieldset id="champs" style="border:none;margin:0;padding:0;min-width:0">
            <div class="grille-2">
                <div class="champ">
                    <label for="type">Type d'élément</label>
                    <select id="type" name="element.type">
                        <option value="TELEPHONE">Téléphone</option>
                        <option value="EMAIL">E-mail</option>
                        <option value="DOMAINE">Domaine</option>
                        <option value="URL">URL</option>
                    </select>
                </div>
                <div class="champ">
                    <label for="valeur">Élément</label>
                    <input id="valeur" name="element.valeur" placeholder="079 123 45 67">
                    <p class="aide">Le numéro, l'adresse e-mail, le domaine ou l'URL complète.</p>
                </div>
                <div class="champ">
                    <label for="date_contact">Date du contact</label>
                    <input id="date_contact" name="date_contact" type="date" max="{{ now()->toDateString() }}">
                </div>
                <div class="champ">
                    <label for="canal">Canal</label>
                    <select id="canal" name="canal">
                        @foreach ($canaux as $code => $libelle)
                            <option value="{{ $code }}">{{ $libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="champ">
                    <label for="categorie">Catégorie</label>
                    <select id="categorie" name="categorie">
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie->code }}">{{ $categorie->libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="champ">
                    <label for="nature_demande">Ce que la personne cherchait à obtenir</label>
                    <select id="nature_demande" name="nature_demande">
                        @foreach ($natures as $code => $libelle)
                            <option value="{{ $code }}">{{ $libelle }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="champ">
                <label for="identite_pretendue">Identité prétendue <span class="aide">(facultatif)</span></label>
                <input id="identite_pretendue" name="identite_pretendue" placeholder="Par exemple : « Police cantonale », « Support Microsoft »">
            </div>
            <div class="champ">
                <label for="description">Ce qui s'est passé</label>
                <textarea id="description" name="description" maxlength="2000"></textarea>
                <p class="aide">2 000 caractères au plus. Aucun fichier à joindre.</p>
            </div>
            <button class="bouton" type="submit" id="envoyer">Envoyer le signalement</button>
            </fieldset>
        </form>
    </section>
@endsection

@push('scripts')
<script>
    // La page reste visible pour tout le monde ; sans compte, le formulaire est grisé
    // et un bandeau explique comment continuer. L'API refuse de toute façon un dépôt sans jeton.
    if (!session.jeton()) {
        $('bandeau-compte').hidden = false;
        $('champs').disabled = true;
    }

    $('date_contact').value = new Date().toISOString().slice(0, 10);

    $('form-signalement').addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.target;
        const champ = (nom) => form.querySelector(`[name="${nom}"]`).value;
        const signalement = {
            element: { type: champ('element.type'), valeur: champ('element.valeur') },
            date_contact: champ('date_contact'),
            canal: champ('canal'),
            categorie: champ('categorie'),
            identite_pretendue: champ('identite_pretendue') || null,
            nature_demande: champ('nature_demande'),
            description: champ('description'),
        };

        $('envoyer').disabled = true;
        const { statut, donnees } = await api('/signalements', { method: 'POST', body: JSON.stringify(signalement) });
        $('envoyer').disabled = false;

        afficherErreurs(form, statut === 422 ? donnees.errors : {});
        if (statut === 201) {
            form.reset();
            $('date_contact').value = new Date().toISOString().slice(0, 10);
            afficherMessage('message', 'succes', `Merci, votre signalement est enregistré et attend la modération. <a href="/mes-signalements">Voir mes signalements</a>`);
            window.scrollTo(0, 0);
        }
    });
</script>
@endpush
