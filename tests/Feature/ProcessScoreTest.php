<?php

namespace Tests\Feature;

use App\Events\ContactScoreProcessed;
use App\Jobs\ProcessContactScore;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ProcessScoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_dispatch_job_and_fire_event(): void
    {
        Event::fake([ContactScoreProcessed::class]);

        $c = Contact::factory()->create();
        $this->postJson("/api/contacts/{$c->id}/process-score")->assertOk();

        // roda o job inline para teste
        (new ProcessContactScore($c))->handle();

        $c->refresh();
        $this->assertNotNull($c->processed_at);
        $this->assertGreaterThanOrEqual(0, $c->score);
        $this->assertLessThanOrEqual(100, $c->score);

        Event::assertDispatched(ContactScoreProcessed::class);
    }
}
