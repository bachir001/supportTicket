<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $this->authorize('comment', $ticket);

        $data = $request->validate([
            'body' => ['required','string'],
            'internal' => ['sometimes','boolean'],
            'parent_id' => ['sometimes','nullable','integer'],
        ]);

        $user = Auth::user();
        $internal = in_array($user->role, ['employee','manager']) && (bool)($data['internal'] ?? false);

        $parentId = $data['parent_id'] ?? null;
        if ($parentId) {
            $parent = TicketComment::where('id', $parentId)->where('ticket_id', $ticket->id)->first();
            if (!$parent) {
                $parentId = null; // ignore invalid parent
            }
            if ($parent && $parent->internal) {
                $internal = true;
            }
        }

        TicketComment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'body' => $data['body'],
            'internal' => $internal,
            'parent_id' => $parentId,
        ]);

        return back()->with('status', 'Comment added.');
    }

    public function update(Request $request, Ticket $ticket, TicketComment $comment)
    {
        // Ensure comment belongs to ticket
        if ($comment->ticket_id !== $ticket->id) {
            abort(404);
        }

        $user = Auth::user();
        if (!($user->id === $comment->user_id || $user->role === 'manager')) {
            abort(403);
        }

        $data = $request->validate([
            'body' => ['required','string'],
            'internal' => ['sometimes','boolean'],
        ]);

        $internal = $comment->internal;
        if (in_array($user->role, ['employee','manager'])) {
            $internal = (bool)($data['internal'] ?? false);
        }
        if ($comment->parent_id) {
            $parent = TicketComment::find($comment->parent_id);
            if ($parent && $parent->internal) {
                $internal = true;
            }
        }

        $comment->update([
            'body' => $data['body'],
            'internal' => $internal,
        ]);

        return back()->with('status', 'Comment updated.');
    }

    public function destroy(Ticket $ticket, TicketComment $comment)
    {
        if ($comment->ticket_id !== $ticket->id) {
            abort(404);
        }

        $user = Auth::user();
        if (!($user->id === $comment->user_id || $user->role === 'manager')) {
            abort(403);
        }

        $comment->delete();

        return back()->with('status', 'Comment deleted.');
    }
}
