<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UnifiedAuthVerificationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_redirects_unauthenticated_admin_access_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
    }

    /** @test */
    public function it_redirects_admin_to_dashboard_after_login(): void
    {
        User::query()->create([
            'name' => 'Admin User',
            'email' => 'admin-test-'.uniqid().'@example.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post('/login', [
            'email' => User::latest()->first()->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    /** @test */
    public function it_redirects_admin_login_route_to_unified_login(): void
    {
        $response = $this->get('/admin/login');

        $response->assertRedirect('/login');
    }

    /** @test */
    public function it_redirects_normal_user_to_home_after_login(): void
    {
        User::query()->create([
            'name' => 'Normal User',
            'email' => 'user-test-'.uniqid().'@example.com',
            'role' => 'user',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post('/login', [
            'email' => User::latest()->first()->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
    }
}
