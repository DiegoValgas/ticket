<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ForgotPasswordControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_required_fields(): void
    {
        $this->postJson('/auth/api/forgot-password', [])
            ->assertJsonFragment([
                'email' => ['O email é obrigatório.']
            ]);
    }

    public function test_validation_data_type(): void
    {
        $this->postJson('/auth/api/forgot-password', ['email' => 9])
            ->assertJsonFragment([
                'email' => [
                    'Dado inválido para email.',
                    'O email informado não é um endereço de email válido.'
                ]
            ]);
    }

    public function test_validation_nonexistent_email(): void
    {
        $this->postJson(
            '/auth/api/forgot-password',
            ['email' => 'nonexistentemail@example.com']
        )->assertJsonFragment([
            'email' => ['O email informado não existe na base de dados.']
        ]);
    }

    public function test_user_can_request_a_password_recovery_email(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'maria@example.com']);

        $this->postJson('/auth/api/forgot-password', ['email' => $user->email])
            ->assertOk()
            ->assertJsonPath('success', 'Email de recuperação enviado.');

        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }
}
