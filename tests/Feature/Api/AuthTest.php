<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private array $default = [
        'nomor_identitas' => '362458302101',
        'nama' => 'Admin Test',
        'email' => 'admin@test.com',
        'password' => 'password123',
        'role' => 'admin',
    ];

    public function test_can_login_with_valid_credentials(): void
    {
        User::factory()->create(['email' => $this->default['email'], 'password' => bcrypt($this->default['password'])]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $this->default['email'],
            'password' => $this->default['password'],
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'success', 'message',
                'data' => ['token', 'token_type', 'user' => ['id', 'email', 'role']],
            ]);
    }

    public function test_cannot_login_with_wrong_password(): void
    {
        User::factory()->create(['email' => $this->default['email'], 'password' => bcrypt($this->default['password'])]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $this->default['email'],
            'password' => 'salah',
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('success', false);
    }

    public function test_cannot_login_with_unregistered_email(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => '不存在@test.com',
            'password' => 'password123',
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('success', false);
    }

    public function test_can_get_authenticated_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/auth/me');

        $response->assertOk()
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.role', $user->role);
    }

    public function test_cannot_get_me_without_auth(): void
    {
        $response = $this->getJson('/api/v1/auth/me');

        $response->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    public function test_can_logout(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('device')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/auth/logout');

        $response->assertOk()
            ->assertJsonPath('success', true);

        // token harus terhapus dari database
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_can_logout_all_tokens(): void
    {
        $user = User::factory()->create();
        $user->createToken('device1');
        $user->createToken('device2');

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/auth/logout-all')
            ->assertOk();

        $this->assertCount(0, $user->fresh()->tokens);
    }

    public function test_can_change_password(): void
    {
        $user = User::factory()->create(['password' => bcrypt('oldpassword')]);

        $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/auth/password', [
                'current_password' => 'oldpassword',
                'new_password' => 'newsecure123',
                'new_password_confirmation' => 'newsecure123',
            ])
            ->assertOk();

        $this->assertTrue(Hash::check('newsecure123', $user->fresh()->password));
    }

    public function test_cannot_change_password_with_wrong_current(): void
    {
        $user = User::factory()->create(['password' => bcrypt('correctpassword')]);

        $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/auth/password', [
                'current_password' => 'wrongpassword',
                'new_password' => 'newsecure123',
                'new_password_confirmation' => 'newsecure123',
            ])
            ->assertUnprocessable();
    }
}
