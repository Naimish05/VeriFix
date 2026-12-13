<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        abort_if(! Auth::user()->isAdmin(), 403);

        $query = User::withCount('tickets')->latest('id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(10)->withQueryString();
        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'developers' => User::where('role', 'developer')->count(),
            'reporters' => User::where('role', 'reporter')->count(),
        ];

        if ($request->ajax() || $request->boolean('partial')) {
            return view('users.partials.table', compact('users'));
        }

        return view('users.index', compact('users', 'stats'));
    }

    public function updateRole(Request $request, User $user)
    {
        abort_if(! Auth::user()->isAdmin(), 403);

        if ($user->id === Auth::id()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['message' => 'You cannot change your own role.'], 422);
            }

            return redirect()->route('users.index')->with('error', 'You cannot change your own role.');
        }

        $request->validate([
            'role' => 'required|string|in:admin,developer,reporter',
        ]);

        $user->update([
            'role' => $request->role,
        ]);

        $message = "Updated {$user->name}'s role to " . ucfirst($request->role) . '.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'stats' => [
                    'total' => User::count(),
                    'admins' => User::where('role', 'admin')->count(),
                    'developers' => User::where('role', 'developer')->count(),
                    'reporters' => User::where('role', 'reporter')->count(),
                ],
            ]);
        }

        return redirect()->route('users.index')->with('success', $message);
    }
}
