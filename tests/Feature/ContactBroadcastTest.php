<?php

namespace Tests\Feature;

use App\Events\ContactScoreProcessed;
use App\Jobs\ProcessContactScore;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Passport;
use Tests\TestCase;

class ContactBroadcastTest extends TestCase
{
    use RefreshDatabase;

    private function auth()
    {
        Passport::actingAs(User::factory()->create());
    }

    /** @test */
    public function event_is_broadcasted_on_correct_channel()
    {
        Event::fake();

        $this->auth();
        $contact = Contact::factory()->create();

        (new ProcessContactScore($contact->id))->handle();

        Event::assertDispatched(ContactScoreProcessed::class, function ($event) use ($contact) {
            return $event->broadcastOn()->name === "contacts.{$contact->id}";
        });
    }
}
