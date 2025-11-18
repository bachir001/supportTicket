<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketPhoto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'manager') {
            $query = Ticket::with(['client','currentAssignee']);
        } elseif ($user->role === 'employee') {
            $query = Ticket::with(['client','currentAssignee'])->where('current_assignee_id', $user->id);
        } else {
            $query = Ticket::with(['client','currentAssignee'])->where('client_id', $user->id);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($q = $request->query('q')) {
            $query->where(function($w) use ($q) {
                $w->where('title', 'like', "%$q%")
                  ->orWhere('body', 'like', "%$q%");
            });
        }

        $sort = $request->query('sort', 'latest');
        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $tickets = $query->paginate(20)->withQueryString();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $this->authorize('create', Ticket::class);
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Ticket::class);

        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'body' => ['required','string'],
            'photos' => ['sometimes','array','max:3'],
            'photos.*' => ['sometimes','image','max:3072'],
        ]);

        $ticket = Ticket::create([
            'title' => $data['title'],
            'body' => $data['body'],
            'client_id' => Auth::id(),
            'status' => 'new',
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('tickets/'.$ticket->id, 'public');
                TicketPhoto::create([
                    'ticket_id' => $ticket->id,
                    'path' => $path,
                    'uploaded_by' => Auth::id(),
                ]);
            }
        }

        return redirect()->route('tickets.show', $ticket)->with('status', 'Ticket created.');
    }

    public function show(Ticket $ticket)
    {
        $this->authorize('view', $ticket);

        $ticket->load([
            'client',
            'currentAssignee',
            'assignments.assignedBy',
            'assignments.assignedTo',
            'photos',
            'comments.user',
            'comments.children.user',
        ]);

        $employees = [];
        if (Auth::user()->role === 'manager') {
            $employees = User::where('role', 'employee')->orderBy('name')->get();
        }

        return view('tickets.show', compact('ticket', 'employees'));
    }

    public function edit(Ticket $ticket)
    {
        $this->authorize('update', $ticket);
        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $user = Auth::user();

        if (in_array($user->role, ['manager','employee']) && is_null($ticket->current_assignee_id)) {
            return back()->withErrors(['status' => 'Assign this ticket to an employee before changing status.']);
        }

        if ($user->role === 'manager') {
            $data = $request->validate([
                'status' => ['required','in:assigned,in_progress,awaiting_client,resolved,closed'],
            ]);
            $allowed = ['status'];
        } elseif ($user->role === 'employee') {
            $data = $request->validate([
                'status' => ['required','in:assigned,in_progress,awaiting_client,resolved,closed'],
            ]);
            $allowed = ['status'];
        } else { // client
            $data = $request->validate([
                'title' => ['required','string','max:255'],
                'body' => ['required','string'],
            ]);
            $allowed = ['title','body'];
        }

        $ticket->update(collect($data)->only($allowed)->toArray());

        return redirect()->route('tickets.show', $ticket)->with('status', 'Ticket updated.');
    }

    public function destroy(Ticket $ticket)
    {
        $this->authorize('delete', $ticket);
        $ticket->delete();
        return redirect()->route('tickets.index')->with('status', 'Ticket deleted.');
    }
}
