<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_required_data(): void
    {
        $this->postJson('/auth/api/register', [])->assertJsonFragment([
            'name' => ['O nome é obrigatório.'],
            'email' => ['O email é obrigatório.'],
            'password' => ['A senha é obrigatório.'],
        ]);
    }

    public function test_validation_data_type(): void
    {
        $this->postJson(
            '/auth/api/register',
            ['name' => 9, 'email' => 9, 'password' => 9, 'password_confirmation' => 9]
        )->assertJsonFragment([
            'name' => [
                'Dado inválido para o nome.',
                'Utilize no mínimo 3 caracteres para o nome.'
            ],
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

    public function test_validation_name_and_email_max_length(): void
    {
        $this->postJson('/auth/api/register', [
            'name' => str_repeat('a', 121),
            'email' => str_repeat('a', 81) . '@example.com',
            'password' => 'password',
            'password_confirmation' => 'password'
        ])->assertJsonFragment([
            'name' => ['Utilize no máximo 120 caracteres para o nome.'],
            'email' => ['Utilize no máximo 80 caracteres para o email.'],
        ]);
    }

    public function test_validation_password_confirmation(): void
    {
        $this->postJson('/auth/api/register', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password',
            'password_confirmation' => 'otherpass'
        ])->assertJsonFragment([
            'password' => ['Combinação de senhas inválida.'],
        ]);
    }

    public function test_validation_existing_user_email(): void
    {
        $existingUser = User::factory()->create(['email' => 'used@example.com']);
        $this->postJson('/auth/api/register', [
            'name' => 'Maria Silva',
            'email' => $existingUser->email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertJsonFragment([
            'email' => ['O email informado já está em uso.'],
        ]);
    }

    public function test_user_can_register_and_password_is_hashed(): void
    {
        $this->postJson('/auth/api/register', [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertOk()
            ->assertJsonPath('redirect', route('auth.login'));

        $user = User::where('email', 'maria@example.com')->firstOrFail();
        $this->assertSame('Maria Silva', $user->name);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertGuest();
    }
}
