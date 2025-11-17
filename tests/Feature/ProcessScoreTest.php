<?php

namespace Tests\Feature;

use App\Events\ContactScoreProcessed;
use App\Jobs\ProcessContactScore;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;
use Laravel\Passport\Passport;

class ProcessScoreTest extends TestCase
{
    use RefreshDatabase;

    private function authenticate()
    {
        $user = User::factory()->create();
        Passport::actingAs($user);
    }

    /** @test */
    public function dispatch_job_and_fire_event()
    {
        Event::fake([ContactScoreProcessed::class]);

        $this->authenticate();

        $c = Contact::factory()->create();

        $this->postJson("/api/contacts/{$c->id}/process-score")
            ->assertOk();

        (new ProcessContactScore($c->id))->handle();

        Event::assertDispatched(ContactScoreProcessed::class);
    }
}
