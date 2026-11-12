<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\DecisionModeration;
use App\Models\Element;
use App\Models\Role;
use App\Models\Signalement;
use App\Models\User;
use App\Services\NormaliseurElement;
use Illuminate\Database\Seeder;

/**
 * Données de démonstration : trois comptes pour les rôles, quelques déclarants
 * et des signalements dans tous les statuts.
 *
 * Tout est inventé : les numéros, adresses et sites n'appartiennent à personne.
 *
 * Lancement : php artisan db:seed --class=DemoSeeder
 * On peut le relancer sans créer de doublons.
 */
class DemoSeeder extends Seeder
{
    public const MOT_DE_PASSE = 'Demo2026!';

    private NormaliseurElement $normaliseur;

    private User $moderateur;

    public function run(NormaliseurElement $normaliseur): void
    {
        $this->normaliseur = $normaliseur;

        // Les trois comptes qu'on utilise pendant la démonstration
        $utilisateur = $this->compte('Utilisatrice Démo', 'utilisatrice@demo.ch');
        $this->moderateur = $this->compte('Modérateur Démo', 'moderateur@demo.ch', [Role::MODERATEUR]);
        $this->compte('Administratrice Démo', 'admin@demo.ch', [Role::ADMINISTRATEUR]);

        // Des déclarants « ordinaires », pour que plusieurs personnes signalent le même élément
        $lea = $this->compte('Léa Rossier', 'lea.rossier@demo.ch');
        $marc = $this->compte('Marc Chappuis', 'marc.chappuis@demo.ch');
        $nadia = $this->compte('Nadia Ferreira', 'nadia.ferreira@demo.ch');
        $paul = $this->compte('Paul Girardin', 'paul.girardin@demo.ch');

        // Faux support technique : le cas le plus signalé
        $this->signaler($lea, 'TELEPHONE', '079 555 01 01', 'FAUX_SUPPORT', '2026-10-05', 'APPEL', 'INSTALLATION_LOGICIEL', 'Support Microsoft',
            'On m\'a appelée pour un « virus » sur mon ordinateur et on m\'a demandé d\'installer un logiciel de prise en main à distance.', Signalement::VALIDE, 'Récit cohérent et typique du faux support.');
        $this->signaler($marc, 'TELEPHONE', '0041 79 555 01 01', 'FAUX_SUPPORT', '2026-10-12', 'APPEL', 'INSTALLATION_LOGICIEL', 'Service technique Windows',
            'Même scénario : licence soi-disant expirée, puis demande d\'installer AnyDesk.', Signalement::VALIDE, 'Concorde avec un signalement déjà validé.');
        $this->signaler($nadia, 'TELEPHONE', '+41 79 555 01 01', 'FAUX_SUPPORT', '2026-11-02', 'APPEL', 'ARGENT', 'Support informatique',
            'Après l\'installation du logiciel, on m\'a demandé de payer 299 francs pour « réparer » l\'ordinateur.', Signalement::VALIDE, 'Demande d\'argent après prise de contrôle : comportement clairement suspect.');
        $this->signaler($utilisateur, 'TELEPHONE', '079 555 01 01', 'FAUX_SUPPORT', '2026-11-09', 'APPEL', 'INSTALLATION_LOGICIEL', null,
            'Appel insistant, accent difficile à comprendre, on voulait que j\'ouvre un site pour « vérifier mon ordinateur ».', Signalement::EN_ATTENTE);

        // Faux policier
        $this->signaler($paul, 'TELEPHONE', '079 555 01 02', 'FAUSSE_AUTORITE', '2026-10-20', 'APPEL', 'ARGENT', 'Police cantonale',
            'Un « policier » m\'a dit qu\'une bande cambriolait le quartier et qu\'il fallait mettre mon argent en sécurité chez eux.', Signalement::VALIDE, 'Scénario connu du faux policier ; demande d\'argent explicite.');
        $this->signaler($lea, 'TELEPHONE', '079 555 01 02', 'FAUSSE_AUTORITE', '2026-10-28', 'APPEL', 'DONNEES_PERSONNELLES', 'Police judiciaire',
            'On m\'a demandé mes coordonnées bancaires pour « protéger » mon compte.', Signalement::VALIDE, 'Même numéro, même mode opératoire.');

        // Faux proche (ligne fixe)
        $this->signaler($marc, 'TELEPHONE', '022 555 01 03', 'FAUX_PROCHE', '2026-10-15', 'APPEL', 'ARGENT', 'Mon petit-fils',
            'Une voix jeune se faisant passer pour mon petit-fils, qui aurait eu un accident et aurait besoin d\'argent tout de suite.', Signalement::VALIDE, 'Arnaque au faux proche, urgence et demande d\'argent.');
        $this->signaler($paul, 'TELEPHONE', '022 555 01 03', 'FAUX_PROCHE', '2026-10-30', 'SMS', 'AUTRE', null,
            'Message bizarre.', Signalement::REJETE, 'Description trop vague pour établir un comportement suspect.');

        // Hameçonnage par e-mail
        $this->signaler($nadia, 'EMAIL', 'Securite@Banque-Alerte-CH.info', 'HAMECONNAGE', '2026-10-08', 'EMAIL', 'IDENTIFIANTS', 'Ma banque',
            'E-mail annonçant le blocage de mon compte, avec un lien pour « confirmer mon identité ».', Signalement::VALIDE, 'Hameçonnage classique : urgence et demande d\'identifiants.');
        $this->signaler($lea, 'EMAIL', 'securite@banque-alerte-ch.info', 'HAMECONNAGE', '2026-10-25', 'EMAIL', 'CLIC_LIEN', 'Service clients',
            'Même expéditeur, cette fois avec une pièce jointe « facture ».', Signalement::VALIDE, 'Même adresse que le signalement précédent.');

        // Faux colis
        $this->signaler($utilisateur, 'URL', 'https://colis-suivi-livraison.info/payer', 'FAUX_COLIS', '2026-11-04', 'SMS', 'ARGENT', 'La Poste',
            'SMS disant qu\'un colis était bloqué et qu\'il fallait payer 2 francs de frais de douane sur ce lien.', Signalement::VALIDE, 'Faux colis typique, petit montant pour récupérer la carte.');
        $this->signaler($marc, 'EMAIL', 'livraison@colis-suivi-livraison.info', 'FAUX_COLIS', '2026-11-06', 'EMAIL', 'CLIC_LIEN', 'Service de livraison',
            'Avis de livraison manquée avec un lien vers le même site que les SMS.', Signalement::EN_ATTENTE);

        // Faux remboursement et faux investissement
        $this->signaler($paul, 'DOMAINE', 'www.twint-remboursement.info', 'HAMECONNAGE', '2026-10-18', 'SITE_WEB', 'CODE_SECURITE', 'TWINT',
            'Site promettant un remboursement : il demandait le code reçu par SMS.', Signalement::VALIDE, 'Demande d\'un code de sécurité, aucun service légitime ne le fait.');
        $this->signaler($nadia, 'DOMAINE', 'invest-crypto-suisse.info', 'INVESTISSEMENT', '2026-10-22', 'SITE_WEB', 'ARGENT', 'Conseiller financier',
            'Plateforme promettant 20 % par mois ; le conseiller insistait pour un premier versement.', Signalement::VALIDE, 'Rendement irréaliste et pression au versement.');
        $this->signaler($lea, 'DOMAINE', 'invest-crypto-suisse.info', 'INVESTISSEMENT', '2026-11-08', 'APPEL', 'ARGENT', 'Conseiller financier',
            'Rappel du même « conseiller » pour un deuxième versement.', Signalement::EN_ATTENTE);

        // Faux gain : rejeté
        $this->signaler($marc, 'EMAIL', 'gagnant@loterie-prix-suisse.info', 'FAUX_GAIN', '2026-10-10', 'EMAIL', 'AUTRE', null,
            'J\'ai reçu un e-mail.', Signalement::REJETE, 'Le récit ne décrit aucune demande ni aucun comportement.');

        // Signalement du modérateur lui-même : il ne doit jamais apparaître dans sa propre file
        $this->signaler($this->moderateur, 'TELEPHONE', '079 555 01 04', 'EXTORSION', '2026-11-10', 'SMS', 'ARGENT', null,
            'SMS menaçant de publier des photos si je ne paie pas en cryptomonnaie.', Signalement::EN_ATTENTE);
    }

    /** Crée le compte s'il n'existe pas encore et lui attribue les rôles demandés. */
    private function compte(string $nom, string $email, array $roles = []): User
    {
        $compte = User::firstOrCreate(['email' => $email], ['name' => $nom, 'password' => self::MOT_DE_PASSE]);

        if ($roles !== []) {
            $compte->roles()->syncWithoutDetaching(Role::whereIn('code', $roles)->pluck('id'));
        }

        return $compte;
    }

    /**
     * Enregistre un signalement et, s'il est validé ou rejeté, la décision qui va avec.
     * Si le même incident existe déjà (relance du seeder), on ne fait rien.
     */
    private function signaler(User $declarant, string $type, string $saisie, string $categorie, string $dateContact, string $canal,
        string $nature, ?string $identite, string $description, string $statut, ?string $justification = null): void
    {
        $element = Element::firstOrCreate([
            'type' => $type,
            'valeur_normalisee' => $this->normaliseur->normaliser($type, $saisie),
        ]);

        $existe = Signalement::where('user_id', $declarant->id)
            ->where('element_id', $element->id)
            ->whereDate('date_contact', $dateContact)
            ->exists();

        if ($existe) {
            return;
        }

        $signalement = Signalement::create([
            'user_id' => $declarant->id,
            'element_id' => $element->id,
            'categorie_id' => Categorie::where('code', $categorie)->value('id'),
            'date_contact' => $dateContact,
            'canal' => $canal,
            'identite_pretendue' => $identite,
            'nature_demande' => $nature,
            'description' => $description,
        ]);

        if ($statut !== Signalement::EN_ATTENTE) {
            DecisionModeration::create([
                'signalement_id' => $signalement->id,
                'moderateur_id' => $this->moderateur->id,
                'ancien_statut' => Signalement::EN_ATTENTE,
                'nouveau_statut' => $statut,
                'justification' => $justification,
            ]);
            $signalement->statut = $statut;
            $signalement->save();
        }
    }
}
