<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['manager','employee','client']);
    }

    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->role === 'manager') return true;
        if ($user->role === 'client') return $ticket->client_id === $user->id; // allow read-only view in any status
        if ($user->role === 'employee') return $ticket->current_assignee_id === $user->id;
        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'client';
    }

    public function update(User $user, Ticket $ticket): bool
    {
        if ($user->role === 'manager') return true;
        if ($user->role === 'client') return $ticket->client_id === $user->id && in_array($ticket->status, ['new','awaiting_client']);
        if ($user->role === 'employee') return $ticket->current_assignee_id === $user->id;
        return false;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        if ($user->role === 'manager') return true;
        if ($user->role === 'client') {
            return $ticket->client_id === $user->id
                && is_null($ticket->current_assignee_id)
                && $ticket->status === 'new';
        }
        return false;
    }

    public function assign(User $user, Ticket $ticket): bool
    {
        return $user->role === 'manager';
    }

    public function comment(User $user, Ticket $ticket): bool
    {
        if ($user->role === 'manager') return true;
        if ($user->role === 'employee') return $ticket->current_assignee_id === $user->id;
        if ($user->role === 'client') return $ticket->client_id === $user->id && in_array($ticket->status, ['new','assigned','awaiting_client']);
        return false;
    }
}
