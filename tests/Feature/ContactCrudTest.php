<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_contact(): void
    {
        $payload = ['name'=>'Ana','email'=>'ana@example.com','phone'=>'+55 (11) 99999-0000'];
        $res = $this->postJson('/api/contacts', $payload)->assertCreated();
        $res->assertJsonPath('data.email', 'ana@example.com');
    }

    public function test_can_list_contacts(): void
    {
        Contact::factory()->count(2)->create();
        $this->getJson('/api/contacts')->assertOk()->assertJsonStructure(['data']);
    }

    public function test_can_update_contact(): void
    {
        $c = Contact::factory()->create();
        $this->putJson("/api/contacts/{$c->id}", ['name'=>'Novo Nome'])->assertOk()
            ->assertJsonPath('data.name', 'Novo Nome');
    }

    public function test_can_soft_delete_contact(): void
    {
        $c = Contact::factory()->create();
        $this->deleteJson("/api/contacts/{$c->id}")->assertNoContent();
        $this->assertSoftDeleted('contacts', ['id'=>$c->id]);
    }
}
