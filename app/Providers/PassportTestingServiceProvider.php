<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Client;
use Laravel\Passport\Passport;

class PassportTestingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Evita Passport tentar carregar rotas reais de OAuth durante testes
        Passport::actingAsClient(
            Client::factory()->make()
        );
    }
}
