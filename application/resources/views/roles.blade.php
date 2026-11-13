@extends('layouts.app')

@section('titre', 'Rôles des comptes')

@section('contenu')
    {{-- Espace d'administration : sans compte, on part vers la connexion avant que la page ne s'affiche. --}}
    <script>if (!localStorage.getItem('scamshield.jeton')) location.replace('/connexion?suite=' + encodeURIComponent(location.pathname));</script>
    <style>
        .role-oui { font-weight: 700; color: var(--nuit); }
        .actions-roles { display: flex; gap: .5rem; flex-wrap: wrap; justify-content: flex-end; }
        .actions-roles button { font: inherit; font-size: .9rem; font-weight: 700; border-radius: 8px; padding: .4rem .8rem; cursor: pointer; background: #fff; color: var(--ardoise); border: 1px solid #b9c4d1; }
        .actions-roles button:hover { border-color: var(--ardoise); }
        .actions-roles button.retirer { color: var(--erreur); }
        .vous { font-size: .85rem; color: var(--discret); }
    </style>

    <h1>Rôles des comptes</h1>
    <p class="aide" style="margin:-.5rem 0 1.1rem;max-width:68ch">Vous pouvez nommer une personne modératrice, ou lui retirer ce rôle. Être administratrice ne donne pas le droit de modérer : pour cela, il faut aussi le rôle de modérateur. Votre propre rôle d'administratrice ne peut pas être retiré.</p>
    <div id="message" hidden></div>

    <section class="carte" id="bloc-comptes" hidden style="padding:0;overflow-x:auto">
        <table class="fiches">
            <thead><tr><th>Nom</th><th>E-mail</th><th>Rôles</th><th></th></tr></thead>
            <tbody id="comptes"></tbody>
        </table>
    </section>
@endsection

@push('scripts')
<script>
    const LIBELLES_ROLE = { ADMINISTRATEUR: 'Administration', MODERATEUR: 'Modération' };
    let comptes = [];

    async function charger() {
        const { statut, donnees } = await api('/administration/utilisateurs');
        if (statut === 403) {
            afficherMessage('message', 'erreur', 'Cette page est réservée aux administrateurs. Votre compte n\'a pas ce rôle.');
            return;
        }
        if (statut !== 200) return;
        comptes = donnees.utilisateurs;
        const moi = session.utilisateur()?.id;
        $('comptes').innerHTML = comptes.map((c) => {
            const estModerateur = c.roles.includes('MODERATEUR');
            const roles = c.roles.length ? c.roles.map((r) => `<span class="role-oui">${LIBELLES_ROLE[r] || r}</span>`).join(', ') : '—';
            return `
            <tr>
                <td data-label="Nom">${echapper(c.name)} ${c.id === moi ? '<span class="vous">(vous)</span>' : ''}</td>
                <td data-label="E-mail">${echapper(c.email)}</td>
                <td data-label="Rôles">${roles}</td>
                <td><div class="actions-roles">
                    <button type="button" class="${estModerateur ? 'retirer' : ''}" data-id="${c.id}" data-action="${estModerateur ? 'retirer' : 'nommer'}">
                        ${estModerateur ? 'Retirer la modération' : 'Nommer modérateur'}
                    </button>
                </div></td>
            </tr>`;
        }).join('');
        document.querySelectorAll('#comptes button').forEach((b) => b.addEventListener('click', () => changerModeration(Number(b.dataset.id), b.dataset.action)));
        $('bloc-comptes').hidden = false;
    }

    // On envoie la liste complète des rôles du compte, avec ou sans celui de modérateur.
    async function changerModeration(id, action) {
        const compte = comptes.find((c) => c.id === id);
        const autres = compte.roles.filter((r) => r !== 'MODERATEUR');
        const roles = action === 'nommer' ? [...autres, 'MODERATEUR'] : autres;
        const { statut, donnees } = await api(`/administration/utilisateurs/${id}/roles`, { method: 'PATCH', body: JSON.stringify({ roles }) });
        if (statut === 200) {
            afficherMessage('message', 'succes', action === 'nommer'
                ? `${echapper(compte.name)} a maintenant le rôle de modérateur. L'onglet « Modération » apparaîtra à sa prochaine connexion.`
                : `${echapper(compte.name)} n'a plus le rôle de modérateur.`);
            // Si l'administratrice change ses propres rôles, on met à jour le menu tout de suite.
            if (id === session.utilisateur()?.id) {
                session.ouvrir(session.jeton(), { ...session.utilisateur(), roles: donnees.roles });
                document.querySelectorAll('[data-moderateur]').forEach((e) => e.hidden = !session.estModerateur());
            }
            charger();
        } else if (statut === 422) {
            afficherMessage('message', 'erreur', Object.values(donnees.errors).flat()[0]);
        }
    }

    charger();
</script>
@endpush
