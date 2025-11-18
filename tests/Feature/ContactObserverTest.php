<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

        $payload = [
            'name' => 'Marcos',
            'email' => 'm@a.com',
            'phone' => '+55 (11) 99999-1234',
        ];

        $response = $this->postJson('/api/contacts', $payload)
            ->assertCreated()
            ->json()['data'];

        $this->assertEquals('5511999991234', $response['phone']);
    }

    /** @test */
    public function created_contact_is_logged_in_contact_channel()
    {
        $this->auth();

        $email = 'ana+' . uniqid() . '@example.com';

        $this->postJson('/api/contacts', [
            'name' => 'Ana',
            'email' => $email,
            'phone' => '11999990000',
        ])->assertCreated();

        $handler = $this->contactLogHandler;

        $records = $handler->getRecords();

        $this->assertNotEmpty($records, 'Nenhum registro de log foi capturado.');

        $contact = Contact::first();

        $hasMessage = collect($records)->contains(fn ($r) =>
            isset($r['message']) && str_contains($r['message'], 'Contact created')
        );

        $hasContext = collect($records)->contains(function ($r) use ($contact, $email) {
            return isset($r['context']['id'], $r['context']['email'])
                && (string)$r['context']['id'] === (string)$contact->id
                && $r['context']['email'] === $email;
        });

        $this->assertTrue(
            $hasMessage || $hasContext,
            "Nenhuma mensagem ou contexto correspondente encontrado no log."
        );
    }
}
