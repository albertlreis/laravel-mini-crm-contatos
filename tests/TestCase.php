<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Passport\Passport;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // Evita Passport tentar serializar/validar token inexistente
        Passport::withoutCookieSerialization();

        // Usa Passport, mas sem validar tokens reais
        config([
            'auth.guards.api.driver' => 'passport',
        ]);
    }
}
