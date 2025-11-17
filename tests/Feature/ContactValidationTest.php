<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use Tests\TestCase;

class ContactValidationTest extends TestCase
{
    use RefreshDatabase;

    private function auth()
    {
        Passport::actingAs(User::factory()->create());
    }

    /** @test */
    public function cannot_create_contact_with_invalid_data()
    {
        $this->auth();

        $response = $this->postJson('/api/contacts', [
            'name' => '',
            'email' => 'invalid-email',
            'phone' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone']);
    }

    /** @test */
    public function cannot_create_contact_with_duplicate_email()
    {
        $this->auth();

        Contact::factory()->create(['email' => 'x@example.com']);

        $response = $this->postJson('/api/contacts', [
            'name' => 'Ana',
            'email' => 'x@example.com',
            'phone' => '11999990000',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function cannot_update_contact_with_duplicate_email()
    {
        $this->auth();

        $c1 = Contact::factory()->create(['email' => 'a@example.com']);
        $c2 = Contact::factory()->create(['email' => 'b@example.com']);

        $response = $this->putJson("/api/contacts/{$c2->id}", [
            'email' => 'a@example.com',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }
}
