<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Log\Logger;
use Laravel\Passport\Passport;
use Monolog\Handler\TestHandler;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected TestHandler $contactLogHandler;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::withoutCookieSerialization();
        config(['auth.guards.api.driver' => 'passport']);

        $this->contactLogHandler = new TestHandler();
        $handler = $this->contactLogHandler; // captura para o closure

        $this->app['log']->extend('contact', function () use ($handler) {
            $logger = new \Monolog\Logger('contact');
            $logger->pushHandler($handler);

            return new Logger($logger);
        });

        config([
            'logging.channels.contact' => [
                'driver' => 'contact',
            ],
        ]);
    }
}
