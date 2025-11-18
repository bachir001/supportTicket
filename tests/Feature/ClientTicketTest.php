<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientTicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_create_ticket_and_see_it(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($client)
            ->get(route('tickets.create'))
            ->assertStatus(200);

        $response = $this->post(route('tickets.store'), [
            'title' => 'Printer not working',
            'body' => 'The printer shows error code E04.',
        ]);

        $response->assertRedirect();
        $ticket = Ticket::first();
        $this->assertNotNull($ticket);

        $this->get(route('tickets.index'))
            ->assertStatus(200)
            ->assertSee('Printer not working');

        $this->get(route('tickets.show', $ticket))
            ->assertStatus(200)
            ->assertSee('The printer shows error code E04.');
    }
}
