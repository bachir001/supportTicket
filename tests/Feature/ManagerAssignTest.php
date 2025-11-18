<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\TicketAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagerAssignTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_assign_ticket_and_see_assignment_history(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $employee = User::factory()->create(['role' => 'employee']);
        $client = User::factory()->create(['role' => 'client']);

        $ticket = Ticket::create([
            'title' => 'Cannot access VPN',
            'body' => 'VPN client fails to connect.',
            'client_id' => $client->id,
            'status' => 'new',
        ]);

        $this->actingAs($manager)
            ->post("/tickets/{$ticket->id}/assign", [
                'assigned_to' => $employee->id,
                'note' => 'Handle ASAP',
            ])->assertRedirect();

        $ticket->refresh();
        $this->assertEquals('assigned', $ticket->status);
        $this->assertEquals($employee->id, $ticket->current_assignee_id);

        $this->assertDatabaseHas('ticket_assignments', [
            'ticket_id' => $ticket->id,
            'assigned_by' => $manager->id,
            'assigned_to' => $employee->id,
            'note' => 'Handle ASAP',
        ]);

        $this->get(route('tickets.show', $ticket))
            ->assertStatus(200)
            ->assertSee('Assignment History')
            ->assertSee('Handle ASAP');
    }
}
