<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTicketsTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_only_view_assigned_tickets(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $employee = User::factory()->create(['role' => 'employee']);
        $otherEmployee = User::factory()->create(['role' => 'employee']);

        $assigned = Ticket::create([
            'title' => 'Assigned to employee',
            'body' => 'Body',
            'client_id' => $client->id,
            'status' => 'assigned',
            'current_assignee_id' => $employee->id,
        ]);

        $otherAssigned = Ticket::create([
            'title' => 'Assigned to other',
            'body' => 'Body',
            'client_id' => $client->id,
            'status' => 'assigned',
            'current_assignee_id' => $otherEmployee->id,
        ]);

        $unassigned = Ticket::create([
            'title' => 'Unassigned',
            'body' => 'Body',
            'client_id' => $client->id,
            'status' => 'new',
            'current_assignee_id' => null,
        ]);

        $this->actingAs($employee)
            ->get(route('tickets.index'))
            ->assertStatus(200)
            ->assertSee('Assigned to employee')
            ->assertDontSee('Assigned to other')
            ->assertDontSee('Unassigned');

        $this->actingAs($employee)
            ->get(route('tickets.show', $assigned))
            ->assertStatus(200);

        $this->actingAs($employee)
            ->get(route('tickets.show', $otherAssigned))
            ->assertForbidden();

        $this->actingAs($employee)
            ->get(route('tickets.show', $unassigned))
            ->assertForbidden();
    }
}
