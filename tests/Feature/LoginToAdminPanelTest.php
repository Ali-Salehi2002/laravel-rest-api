<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginToAdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_validation(): void
    {        
        $this->post('/api/admin/login')->assertStatus(422);
    }
    
    /**
     * A basic feature test example.
     */
    public function test_an_admin_can_login_to_admin_panel_with_correct_data(): void
    {        
        $response = $this->post('/api/admin/login', [
            'email' => 'admin@gmail.com',
            'password' => '12345678',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['token']);
    }

    public function test_an_admin_cannot_login_to_admin_panel_with_wrong_data(): void
    {        
        $response = $this->post('/api/admin/login', [
            'email' => 'admin@gmail.com',
            'password' => '123',
        ]);

        $response->assertStatus(401);
    }
}
