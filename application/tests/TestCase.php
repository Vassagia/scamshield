<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Aucun test ne doit appeler un vrai service sur Internet : les appels non simulés échouent.
        \Illuminate\Support\Facades\Http::preventStrayRequests();
    }

    //
}
