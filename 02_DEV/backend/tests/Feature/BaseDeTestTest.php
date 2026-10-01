<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Garde-fou (DEC-052) : les tests s'exécutent sur MySQL, dans la base
 * dédiée scamshield_test, jamais dans la base de travail scamshield.
 */
class BaseDeTestTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_tests_utilisent_la_base_mysql_dediee(): void
    {
        $this->assertSame('mysql', DB::connection()->getDriverName());
        $this->assertSame('scamshield_test', DB::connection()->getDatabaseName());
    }

    public function test_les_seeders_remplissent_les_donnees_de_reference(): void
    {
        $this->seed();

        $this->assertDatabaseCount('roles', 2);
        $this->assertDatabaseCount('categories', 11);
        $this->assertDatabaseHas('roles', ['code' => 'MODERATEUR']);
        $this->assertDatabaseHas('categories', ['code' => 'AUTRE']);
    }
}
