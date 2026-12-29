<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_required_fields(): void
    {
        $this->postJson('/auth/api/login', [])
            ->assertJsonFragment([
                'email' => ['O email é obrigatório.'],
                'password' => ['A senha é obrigatório.'],
            ]);
    }

    public function test_validation_data_type(): void
    {
        $this->postJson('/auth/api/login', [
            'email' => 9,
            'password' => 9,
        ])->assertJsonFragment([
            'email' => ['O email informado não é um endereço de email válido.'],
            'password' => [
                'A senha deve conter 8 ou mais caracteres.',
                'Dado inválido para senha.'
            ],
        ]);
    }

    public function test_validation_nonexistent_email(): void
    {
        $this->postJson('/auth/api/login', [
            'email' => 'nonexistentemail@example.com',
            'password' => 'password',
        ])->assertJsonFragment([
            'email' => ['Nenhuma conta foi encontrada para este email.'],
        ]);
    }

    public function test_user_can_log_in_and_access_is_logged(): void
    {
        $password = 'password123';
        $user = User::factory()->create([
            'email' => 'maria@example.com',
            'password' => $password,
            'active' => true,
        ]);

        $this->postJson('/auth/api/login', [
            'email' => $user->email,
            'password' => $password,
            'remember' => true,
        ])
            ->assertOk()
            ->assertJsonPath('redirect', route('app.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('access_log', ['user_id' => $user->id]);
    }

    public function test_login_rejects_invalid_credentials_and_inactive_users(): void
    {
        $password = 'password123';
        $inactiveUser = User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => $password,
        ]);

        $this->postJson(
            '/auth/api/login',
            ['email' => $inactiveUser->email, 'password' => $password]
        )
            ->assertUnprocessable()
            ->assertJsonPath(
                'errors.general',
                'Seu usuário precisa estar ativo para acessar o sistema.'
            );

        $activeUser = User::factory()->create(['active' => true]);
        $this->postJson(
            '/auth/api/login',
            ['email' => $activeUser->email, 'password' => 'wrongpass']
        )
            ->assertUnprocessable()
            ->assertJsonPath('errors.general', 'E-mail ou senha inválidos.');
    }
}
