<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class AssignmentController extends Controller
{
    public function assign(Request $request, Ticket $ticket)
    {
        $this->authorize('assign', $ticket);

        $data = $request->validate([
            'assigned_to' => ['required','exists:users,id'],
            'note' => ['nullable','string']
        ]);

        $assignee = User::findOrFail($data['assigned_to']);
        if ($assignee->role !== 'employee') {
            return back()->withErrors(['assigned_to' => 'Assignee must be an employee.']);
        }

        if ($ticket->current_assignee_id === $assignee->id) {
            return back()->withErrors(['assigned_to' => 'Ticket is already assigned to this employee.']);
        }

        $payload = [
            'ticket_id' => $ticket->id,
            'note' => $data['note'] ?? null,
        ];
        if (Schema::hasColumn('ticket_assignments', 'assigned_by')) {
            $payload['assigned_by'] = Auth::id();
        }
        if (Schema::hasColumn('ticket_assignments', 'assigned_by_id')) {
            $payload['assigned_by_id'] = Auth::id();
        }
        if (Schema::hasColumn('ticket_assignments', 'assigned_to')) {
            $payload['assigned_to'] = $assignee->id;
        }
        if (Schema::hasColumn('ticket_assignments', 'assigned_to_id')) {
            $payload['assigned_to_id'] = $assignee->id;
        }

        TicketAssignment::create($payload);

        $ticket->update([
            'current_assignee_id' => $assignee->id,
            'status' => 'assigned',
        ]);

        return back()->with('status', 'Ticket assigned.');
    }
}
