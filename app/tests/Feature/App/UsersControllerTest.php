<?php

namespace Tests\Feature\App;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsersControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_a_user(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(
                '/app/users',
                [
                    'name' => 'Maria Silva',
                    'email' => 'maria@example.com',
                    'active' => true
                ]
            )
            ->assertCreated();

        $this->assertDatabaseHas(
            'users',
            ['email' => 'maria@example.com', 'name' => 'Maria Silva']
        );
    }

    public function test_authenticated_user_can_update_a_user(): void
    {
        $actor = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($actor)
            ->putJson(
                "/app/users/{$user->id}",
                [
                    'name' => 'Nome atualizado',
                    'email' => $user->email,
                    'active' => true
                ]
            )
            ->assertOk()
            ->assertJsonPath('name', 'Nome atualizado')
            ->assertJsonPath('active', true);
    }

    public function test_authenticated_user_can_soft_delete_a_user(): void
    {
        $actor = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($actor)
            ->deleteJson("/app/users/{$user->id}")
            ->assertOk();

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_validation_required_fields(): void
    {
        $actor = User::factory()->create();
        $this->actingAs($actor)
            ->postJson('/app/users', [])
            ->assertJsonFragment([
                'name' => ['O nome é obrigatório.'],
                'email' => ['O email é obrigatório.'],
                'active' => ['O status é obrigatório.'],
            ]);
    }

    public function test_validation_data_type(): void
    {
        $actor = User::factory()->create();
        $this->actingAs($actor)
            ->postJson('/app/users', ['name' => 9, 'email' => 9, 'active' => 9])
            ->assertJsonFragment([
                'name' => [
                    'O nome deve ser um texto válido.',
                    'O nome deve ter no mínimo 2 caracteres.'
                ],
                'email' => [
                    'Informe um endereço de email válido.',
                    'O email deve ser um texto válido.'
                ],
                'active' => ['O status não é um dado válido.'],
            ]);
    }

    public function test_validation_max_length(): void
    {
        $actor = User::factory()->create();
        $this->actingAs($actor)
            ->postJson(
                '/app/users',
                [
                    'name' => str_repeat('a', 121),
                    'email' => str_repeat('a', 81) . '@example.com'
                ]
            )
            ->assertJsonFragment([
                'name' => ['O nome deve ter no máximo 120 caracteres.'],
                'email' => ['O email deve ter no máximo 80 caracteres.'],
            ]);
    }

    public function test_validation_existing_email(): void
    {
        $actor = User::factory()->create();
        $existing = User::factory()->create(['email' => 'existing@example.com']);
        $this->actingAs($actor)
            ->postJson('/app/users', [
                'name' => $existing->name,
                'email' => $existing->email,
                'active' => $existing->active
            ])
            ->assertUnprocessable()
            ->assertJsonFragment(['email' => ['O email informado já está em uso.']]);
    }
}
