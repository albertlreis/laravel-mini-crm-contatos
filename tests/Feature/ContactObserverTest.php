<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TestCase;

class ContactObserverTest extends TestCase
{
    use RefreshDatabase;

    private function auth()
    {
        Passport::actingAs(User::factory()->create());
    }

    /** @test */
    public function phone_is_normalized_by_observer()
    {
        $this->auth();

        $response = $this->postJson('/api/contacts', [
            'name' => 'Marcos',
            'email' => 'm@a.com',
            'phone' => '+55 (11) 99999-1234',
        ])->assertCreated();

        $contact = Contact::first();

        $this->assertEquals('5511999991234', $contact->phone);
    }

    /** @test */
    public function observer_logs_creation_event()
    {
        $this->auth();

        Storage::fake('logs');
        Log::spy();

        $this->postJson('/api/contacts', [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'phone' => '11999990000',
        ])->assertCreated();

        Log::shouldHaveReceived('info')
            ->once();
    }
}
