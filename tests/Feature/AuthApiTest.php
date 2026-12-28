<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        User::factory()->mahasiswa('202401001')->create([
            'name' => 'Budi Santoso',
            'email' => '202401001@student.harkatnegeri.ac.id',
        ]);
    }

    private function attemptLogin(string $password = 'password', string $email = '202401001@student.harkatnegeri.ac.id')
    {
        return $this->postJson('/api/v1/auth/login', [
            'email' => $email,
            'password' => $password,
            'device_name' => 'postman',
        ]);
    }

    public function test_login_returns_bearer_token_and_hides_password(): void
    {
        $this->attemptLogin()
            ->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.role', 'mahasiswa')
            ->assertJsonPath('user.nim', '202401001')
            ->assertJsonStructure([
                'token_type',
                'access_token',
                'expires_at',
                'user' => ['id', 'name', 'email', 'role', 'nim'],
            ])
            ->assertJsonMissingPath('user.password');
    }

    public function test_wrong_password_and_unknown_email_return_uniform_422_message(): void
    {
        $wrongPassword = $this->attemptLogin('salah')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);

        $unknownEmail = $this->attemptLogin('password', 'tidak-ada@harkatnegeri.ac.id')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);

        $this->assertSame(
            $wrongPassword->json('errors.email'),
            $unknownEmail->json('errors.email'),
        );
    }

    public function test_sixth_login_attempt_in_a_minute_is_throttled(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->attemptLogin('salah')->assertStatus(422);
        }

        $this->attemptLogin('salah')
            ->assertStatus(429)
            ->assertHeader('Retry-After')
            ->assertJsonPath('code', 'TOO_MANY_REQUESTS');
    }

    public function test_profile_requires_token(): void
    {
        $this->getJson('/api/v1/me')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'UNAUTHENTICATED');
    }

    public function test_profile_returns_authenticated_user_without_sensitive_fields(): void
    {
        $token = (string) $this->attemptLogin()->json('access_token');

        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.email', '202401001@student.harkatnegeri.ac.id')
            ->assertJsonPath('data.role', 'mahasiswa')
            ->assertJsonMissingPath('data.password');
    }

    public function test_logout_revokes_current_token(): void
    {
        $token = (string) $this->attemptLogin()->json('access_token');

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertNoContent();

        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertUnauthorized()
            ->assertJsonPath('code', 'UNAUTHENTICATED');
    }

    public function test_role_cannot_be_mass_assigned(): void
    {
        $user = User::query()->create([
            'name' => 'Pengguna Biasa',
            'email' => 'mass-assign@harkatnegeri.ac.id',
            'password' => 'password',
            'role' => 'admin',
            'nim' => '202401099',
        ])->fresh();

        $this->assertSame(User::ROLE_MAHASISWA, $user->role);
    }
}
