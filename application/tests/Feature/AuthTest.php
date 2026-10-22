<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Comptes et sessions (F03) : TA04 inscription, TA05 connexion.
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function inscription(array $modifications = []): array
    {
        return array_merge([
            'name' => 'Léa Exemple',
            'email' => 'lea@exemple.ch',
            'password' => 'MotDePasse2026',
            'password_confirmation' => 'MotDePasse2026',
        ], $modifications);
    }

    public function test_un_compte_est_cree_avec_des_donnees_valides(): void
    {
        $reponse = $this->postJson('/api/comptes', $this->inscription());

        $reponse->assertCreated()
            ->assertJsonPath('utilisateur.email', 'lea@exemple.ch')
            ->assertJsonMissingPath('utilisateur.password');
        $this->assertDatabaseHas('users', ['email' => 'lea@exemple.ch']);
    }

    public function test_le_mot_de_passe_est_stocke_chiffre(): void
    {
        $this->postJson('/api/comptes', $this->inscription());

        $this->assertNotSame('MotDePasse2026', User::first()->password);
    }

    public function test_un_e_mail_deja_utilise_est_refuse(): void
    {
        $this->postJson('/api/comptes', $this->inscription());

        $this->postJson('/api/comptes', $this->inscription(['email' => 'LEA@exemple.ch']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
        $this->assertSame(1, User::count());
    }

    public function test_les_donnees_invalides_sont_refusees_avec_un_message_en_francais(): void
    {
        $this->postJson('/api/comptes', $this->inscription(['name' => '', 'password_confirmation' => 'Autre']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'password'])
            ->assertJsonPath('errors.name.0', 'Le champ nom est obligatoire.');
        $this->assertSame(0, User::count());
    }

    public function test_la_connexion_remet_un_jeton_et_les_roles(): void
    {
        $this->seed();
        $utilisateur = User::factory()->create(['email' => 'mod@exemple.ch', 'password' => 'MotDePasse2026']);
        $utilisateur->roles()->attach(Role::where('code', Role::MODERATEUR)->first());

        $this->postJson('/api/session', ['email' => 'mod@exemple.ch', 'password' => 'MotDePasse2026'])
            ->assertOk()
            ->assertJsonStructure(['jeton', 'utilisateur' => ['id', 'name', 'email', 'roles']])
            ->assertJsonPath('utilisateur.roles', [Role::MODERATEUR]);
    }

    public function test_de_mauvais_identifiants_sont_refuses(): void
    {
        User::factory()->create(['email' => 'lea@exemple.ch', 'password' => 'MotDePasse2026']);

        $this->postJson('/api/session', ['email' => 'lea@exemple.ch', 'password' => 'Mauvais'])
            ->assertUnauthorized()
            ->assertJsonMissingPath('jeton');
    }

    public function test_le_jeton_donne_acces_aux_routes_protegees_puis_est_invalide_a_la_deconnexion(): void
    {
        User::factory()->create(['email' => 'lea@exemple.ch', 'password' => 'MotDePasse2026']);
        $jeton = $this->postJson('/api/session', ['email' => 'lea@exemple.ch', 'password' => 'MotDePasse2026'])->json('jeton');

        $this->withToken($jeton)->deleteJson('/api/session')->assertNoContent();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_une_route_protegee_refuse_l_acces_sans_jeton(): void
    {
        $this->deleteJson('/api/session')->assertUnauthorized();
    }
}
