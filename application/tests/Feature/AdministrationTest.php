<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Gestion des rôles (UC08, A10, A11) : TA17.
 */
class AdministrationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $lea;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::factory()->create(['name' => 'Administratrice']);
        $this->admin->roles()->attach(Role::where('code', Role::ADMINISTRATEUR)->value('id'));
        $this->lea = User::factory()->create(['name' => 'Léa']);
    }

    private function modifier(User $qui, User $compte, array $roles)
    {
        Sanctum::actingAs($qui);

        return $this->patchJson("/api/administration/utilisateurs/{$compte->id}/roles", ['roles' => $roles]);
    }

    public function test_l_administratrice_voit_la_liste_des_comptes_avec_leurs_roles(): void
    {
        Sanctum::actingAs($this->admin);

        $comptes = $this->getJson('/api/administration/utilisateurs')->assertOk()->json('utilisateurs');

        $this->assertCount(2, $comptes);
        $this->assertSame(['ADMINISTRATEUR'], collect($comptes)->firstWhere('id', $this->admin->id)['roles']);
        $this->assertArrayNotHasKey('password', $comptes[0]);
    }

    public function test_nommer_quelqu_un_moderateur_lui_donne_acces_a_la_moderation(): void
    {
        $this->modifier($this->admin, $this->lea, ['MODERATEUR'])->assertOk()->assertJsonPath('roles', ['MODERATEUR']);

        $this->assertTrue($this->lea->fresh()->hasRole(Role::MODERATEUR));
        Sanctum::actingAs($this->lea->fresh());
        $this->getJson('/api/moderation/signalements')->assertOk();
    }

    public function test_retirer_le_role_ferme_l_acces_a_la_moderation(): void
    {
        $this->lea->roles()->attach(Role::where('code', Role::MODERATEUR)->value('id'));

        $this->modifier($this->admin, $this->lea, [])->assertOk()->assertJsonPath('roles', []);

        Sanctum::actingAs($this->lea->fresh());
        $this->getJson('/api/moderation/signalements')->assertForbidden();
    }

    public function test_l_administratrice_peut_cumuler_avec_le_role_de_moderateur(): void
    {
        $this->modifier($this->admin, $this->admin, ['ADMINISTRATEUR', 'MODERATEUR'])
            ->assertOk()
            ->assertJsonPath('roles', ['ADMINISTRATEUR', 'MODERATEUR']);
    }

    public function test_l_administratrice_ne_peut_pas_retirer_son_propre_role(): void
    {
        $this->modifier($this->admin, $this->admin, ['MODERATEUR'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('roles');

        $this->assertTrue($this->admin->fresh()->hasRole(Role::ADMINISTRATEUR));
    }

    public function test_sans_le_role_d_administrateur_l_acces_est_refuse_meme_pour_un_moderateur(): void
    {
        $moderateur = User::factory()->create();
        $moderateur->roles()->attach(Role::where('code', Role::MODERATEUR)->value('id'));

        foreach ([$this->lea, $moderateur] as $compte) {
            Sanctum::actingAs($compte);
            $this->getJson('/api/administration/utilisateurs')->assertForbidden();
            $this->modifier($compte, $compte, ['ADMINISTRATEUR'])->assertForbidden();
        }

        $this->assertFalse($moderateur->fresh()->hasRole(Role::ADMINISTRATEUR));
    }

    public function test_un_role_inconnu_ou_un_compte_inconnu_sont_refuses(): void
    {
        $this->modifier($this->admin, $this->lea, ['SUPER_ADMIN'])->assertUnprocessable()->assertJsonValidationErrors('roles.0');

        Sanctum::actingAs($this->admin);
        $this->patchJson('/api/administration/utilisateurs/9999/roles', ['roles' => []])->assertNotFound();
    }

    public function test_la_gestion_des_roles_exige_d_etre_connecte(): void
    {
        $this->getJson('/api/administration/utilisateurs')->assertUnauthorized();
    }
}