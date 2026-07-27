<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RegisterUserByAdminTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function validUserPayload(): array
    {
        return [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
        ];
    }

    public function test_authentication(): void
    {
        $this->postJson('/api/admin/user', $this->validUserPayload())
            ->assertUnauthorized();
    }

    public function test_authorization(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/admin/user', $this->validUserPayload())
            ->assertForbidden()
            ->assertJson(['message' => 'Access denied']);
    }

    public function test_validation(): void
    {
        Sanctum::actingAs(User::whereEmail('admin@gmail.com')->first());

        $this->postJson('/api/admin/user')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['first_name', 'last_name', 'email', 'password']);
    }

    public function test_an_admin_can_register_new_user(): void
    {
        Sanctum::actingAs(User::whereEmail('admin@gmail.com')->first());

        $payload = $this->validUserPayload();

        $response = $this->postJson('/api/admin/user', $payload);

        $response->assertOk()
            ->assertJson([
                'message' => 'user created successfully',
            ]);

        $this->assertDatabaseHas('users', [
            'email' => $payload['email'],
            'first_name' => $payload['first_name'],
            'last_name' => $payload['last_name'],
        ]);
    }
}
