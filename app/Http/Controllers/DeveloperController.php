<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeveloperController extends Controller
{
    public function assigned(Request $request)
    {
        $user = Auth::user();
        abort_if(! $user->isDeveloper(), 403);

        $query = Ticket::with('user')
            ->where('assigned_to', $user->id)
            ->latest('id');

        if ($request->filled('Status')) {
            $query->where('Status', $request->Status);
        }

        $tickets = $query->get();
        $stats = [
            'total' => Ticket::where('assigned_to', $user->id)->count(),
            'open' => Ticket::where('assigned_to', $user->id)->where('Status', 'Open')->count(),
            'in_progress' => Ticket::where('assigned_to', $user->id)->where('Status', 'In Progress')->count(),
            'resolved' => Ticket::where('assigned_to', $user->id)->where('Status', 'Resolved')->count(),
        ];

        if ($request->ajax() || $request->boolean('partial')) {
            return view('developer.partials.assigned-table', compact('tickets'));
        }

        return view('developer.assigned', compact('tickets', 'stats'));
    }

    public function board()
    {
        $user = Auth::user();
        abort_if(! $user->isDeveloper(), 403);

        $tickets = Ticket::with(['user', 'assignee'])->latest('id')->get();

        $columns = [
            'Open' => $tickets->where('Status', 'Open')->values(),
            'In Progress' => $tickets->where('Status', 'In Progress')->values(),
            'Resolved' => $tickets->where('Status', 'Resolved')->values(),
        ];

        return view('developer.board', compact('columns'));
    }
}
