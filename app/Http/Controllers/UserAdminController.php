<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAdminController extends Controller
{
    public function index()
    {
        $me = Auth::user();
        if ($me->role !== 'manager') {
            abort(403);
        }

        $users = User::orderBy('name')->paginate(20);
        return view('users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $me = Auth::user();
        if ($me->role !== 'manager') {
            abort(403);
        }

        if ($user->role === 'manager') {
            return back()->withErrors(['role' => 'Manager role is fixed.']);
        }

        $data = $request->validate([
            'role' => ['required','in:client,employee'],
        ]);

        $user->update(['role' => $data['role']]);

        return back()->with('status', 'Role updated.');
    }
}
