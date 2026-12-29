<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class ResetPasswordControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_required_fields(): void
    {
        $this->postJson('/auth/api/reset-password', [])
            ->assertJsonFragment([
                'token' => ['O token é obrigatório.'],
                'email' => ['O email é obrigatório.'],
                'password' => ['A senha é obrigatório.'],
            ]);
    }

    public function test_validation_data_type(): void
    {
        $this->postJson('/auth/api/reset-password', [
            'token' => 9,
            'email' => 9,
            'password' => 9,
            'password_confirmation' => 9,
        ])->assertJsonFragment([
            'token' => ['Dado inválido para token.'],
            'email' => [
                'Dado inválido para email.',
                'O email informado não é um endereço de email válido.'
            ],
            'password' => [
                'Dado inválido para senha.',
                'Utilize no mínimo 8 caracteres para a senha.'
            ],
        ]);
    }

    public function test_validation_nonexistent_email(): void
    {
        $user = User::factory()->create(['email' => 'maria@example.com']);

        $this->postJson('/auth/api/reset-password', [
            'token' => Password::createToken($user),
            'email' => 'nonexistentemail@example.com',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertJsonFragment([
            'email' => ['O email informado não existe na base de dados.'],
        ]);
    }

    public function test_validation_password_confirmation(): void
    {
        $user = User::factory()->create(['email' => 'maria@example.com']);

        $this->postJson('/auth/api/reset-password', [
            'email' => $user->email,
            'token' => Password::createToken($user),
            'password' => 'new-password',
            'password_confirmation' => 'other-password',
        ])->assertJsonFragment([
            'password' => ['Combinação de senhas inválida.'],
        ]);
    }

    public function test_user_can_reset_password_with_a_valid_token(): void
    {
        $user = User::factory()->create(['email' => 'maria@example.com']);

        $this->postJson('/auth/api/reset-password', [
            'email' => $user->email,
            'token' => Password::createToken($user),
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
            ->assertOk()
            ->assertJsonPath('redirect', route('auth.login'));

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_password_reset_rejects_invalid_token(): void
    {
        $user = User::factory()->create(['email' => 'maria@example.com']);

        $this->postJson('/auth/api/reset-password', [
            'email' => $user->email,
            'token' => 'invalid-token',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('errors.general', 'Não foi possível redefinir a senha.');
    }
}
