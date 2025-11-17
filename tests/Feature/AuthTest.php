<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;
use Laravel\Passport\Passport;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_register()
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => '123456',
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('users', ['email' => 'alice@example.com']);
    }

    /** @test */
    public function user_can_login_and_receive_access_token()
    {
        User::factory()->create([
            'email' => 'login@test.com',
            'password' => Hash::make('123456'),
        ]);

        // 🔥 Importante: mocka toda chamada HTTP para oauth/token
        Http::fake([
            '*' => Http::response([
                'token_type'    => 'Bearer',
                'expires_in'    => 3600,
                'access_token'  => 'mock-token-123',
                'refresh_token' => 'mock-refresh-123',
            ], 200),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'login@test.com',
            'password' => '123456',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'token_type',
                'expires_in',
                'access_token',
                'refresh_token',
            ]);
    }

    /** @test */
    public function cannot_access_routes_without_authentication()
    {
        $this->getJson('/api/contacts')->assertStatus(401);
    }

    /** @test */
    public function authenticated_user_can_access_protected_route()
    {
        $user = User::factory()->create();
        Passport::actingAs($user);

        $res = $this->getJson('/api/auth/me');

        $res->assertOk()
            ->assertJson(['email' => $user->email]);
    }

    /** @test */
    public function authenticated_user_can_logout()
    {
        $user = User::factory()->create();
        Passport::actingAs($user); // Sem token real

        $res = $this->postJson('/api/auth/logout');

        $res->assertOk()
            ->assertJson(['message' => 'Logged out']);
    }
}
