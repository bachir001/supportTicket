<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketAssignment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Ticket::class);

        $user = Auth::user();
        if ($user->role === 'manager') {
            $statuses = ['new','assigned','in_progress','awaiting_client','resolved','closed'];
            $counts = [];
            foreach ($statuses as $status) {
                $counts[$status] = Ticket::where('status', $status)->count();
            }

            $recentAssignments = TicketAssignment::with(['ticket','assignedBy','assignedTo'])
                ->orderByDesc('created_at')
                ->take(10)
                ->get();

            return view('dashboard', [
                'mode' => 'manager',
                'counts' => $counts,
                'recentAssignments' => $recentAssignments,
            ]);
        } elseif ($user->role === 'employee') {
            $statuses = ['new','assigned','in_progress','awaiting_client','resolved','closed'];
            $counts = [];
            foreach ($statuses as $status) {
                $counts[$status] = Ticket::where('current_assignee_id', $user->id)
                    ->where('status', $status)
                    ->count();
            }
            return view('dashboard', [
                'mode' => 'employee',
                'counts' => $counts,
            ]);
        } else {
            $statuses = ['new','assigned','in_progress','awaiting_client','resolved','closed'];
            $counts = [];
            foreach ($statuses as $status) {
                $counts[$status] = Ticket::where('client_id', $user->id)
                    ->where('status', $status)
                    ->count();
            }
            return view('dashboard', [
                'mode' => 'client',
                'counts' => $counts,
            ]);
        }
    }
}
