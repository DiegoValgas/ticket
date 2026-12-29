<?php

namespace Tests\Feature\App;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_and_read_a_ticket(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/app/tickets', [
            'title' => 'Ingresso pista',
            'description' => 'Acesso à pista do evento.',
            'price' => 125.50,
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('tickets', [
            'title' => 'Ingresso pista',
            'price' => 12550,
        ]);

        $ticket = Ticket::firstOrFail();
        $this->actingAs($user)->getJson("/app/tickets/{$ticket->id}")
            ->assertOk()
            ->assertJsonPath('price', 125.5);
    }

    public function test_authenticated_user_can_update_and_delete_a_ticket(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::create([
            'title' => 'Original', 'description' => 'Descrição', 'price' => 10,
        ]);

        $this->actingAs($user)->putJson("/app/tickets/{$ticket->id}", [
            'title' => 'Atualizado', 'description' => 'Nova descrição', 'price' => 20.75,
        ])->assertOk()->assertJsonPath('price', 20.75);

        $this->actingAs($user)->deleteJson("/app/tickets/{$ticket->id}")->assertOk();
        $this->assertSoftDeleted('tickets', ['id' => $ticket->id]);
        $this->actingAs($user)->getJson('/app/tickets')
            ->assertOk()
            ->assertJsonCount(0, 'data');
        $this->actingAs($user)->getJson("/app/tickets/{$ticket->id}")->assertNotFound();
    }

    public function test_ticket_validation_returns_field_errors(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/app/tickets', [])
            ->assertUnprocessable()
            ->assertJsonFragment([
                'title' => ['O título é obrigatório.'],
                'description' => ['A descrição é obrigatória.'],
                'price' => ['O valor é obrigatório.'],
            ]);
    }

    public function test_guest_cannot_access_ticket_operations(): void
    {
        $this->getJson('/app/tickets')->assertUnauthorized();
        $this->postJson('/app/tickets', [])->assertUnauthorized();
    }

    public function test_authenticated_user_can_access_ticket_without_owner_link(): void
    {
        $ticket = Ticket::create([
            'title' => 'Privado', 'description' => 'Descrição', 'price' => 25,
        ]);

        $this->actingAs(User::factory()->create())
            ->getJson("/app/tickets/{$ticket->id}")
            ->assertOk();
    }
}
