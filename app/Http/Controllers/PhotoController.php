<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $user = Auth::user();
        if (!($user->role === 'client' && $ticket->client_id === $user->id)) {
            abort(403);
        }

        $request->validate([
            'photos' => ['required','array'],
            'photos.*' => ['required','image','max:3072'],
        ]);

        $existing = $ticket->photos()->count();
        $incoming = is_array($request->file('photos')) ? count($request->file('photos')) : 0;
        if ($existing + $incoming > 3) {
            return back()->withErrors(['photos' => 'You can upload up to 3 images per ticket.'])->withInput();
        }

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

        return back()->with('status', 'Photos uploaded.');
    }

    public function destroy(Ticket $ticket, TicketPhoto $photo)
    {
        $user = Auth::user();
        if (!($user->role === 'client' && $ticket->client_id === $user->id)) {
            abort(403);
        }

        if ($photo->ticket_id !== $ticket->id) {
            abort(404);
        }

        if ($photo->path) {
            Storage::disk('public')->delete($photo->path);
        }

        $photo->delete();

        return back()->with('status', 'Photo removed.');
    }
}
