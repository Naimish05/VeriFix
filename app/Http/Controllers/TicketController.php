<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TicketController extends Controller{

    public function index(Request $request){

        $user = Auth::user();
        $query = Ticket::with(['user', 'assignee', 'comments.user'])->latest('id');

        if ($user->isReporter()) {
            $query->where('user_id', $user->id);
        } elseif ($request->boolean('assigned_to_me')) {
            $query->where('assigned_to', $user->id);
        }

        if ($request->filled('search')) {
            $query->where('Title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('Status')) {
            $query->where('Status', $request->Status);
        }

        if ($request->filled('Priority')) {
            $query->where('Priority', $request->Priority);
        }

        if ($request->filled('Category')) {
            $query->where('Category', $request->Category);
        }

        $tickets = $query->paginate(10)->withQueryString();

        $stats = $this->getTicketStats($user);

        $categories = Category::orderBy('name')->pluck('name');
        $developers = $user->isAdmin()
            ? User::whereIn('role', ['developer', 'admin'])->orderBy('name')->get(['id', 'name', 'role'])
            : collect();

        if ($request->ajax() || $request->boolean('partial')) {
            return view('tickets.partials.table', compact('tickets'));
        }

        return view('tickets.index', compact('tickets', 'stats', 'categories', 'developers'));
    }


    public function create(){

        $categories = Category::orderBy('name')->pluck('name');

        return view('tickets.create', compact('categories'));
    }
    
    public function store(Request $request){

        $request->validate([
            'Title' => 'required|string|max:255',
            'Description' => 'required|string',
            'Category' => ['required', 'string', Rule::exists('categories', 'name')],
            'Priority' => 'required|string|in:Low,Medium,High',
        ]);

        Ticket::create([
            'user_id' => Auth::id(),
            'Title' => $request->Title,
            'Description' => $request->Description,
            'Category' => $request->Category,
            'Priority' => $request->Priority,
            'Status' => 'Open'
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Ticket Created Successfully!',
                'stats' => $this->getTicketStats(Auth::user()),
            ]);
        }

        return redirect()->route('tickets.index')->with('success', 'Ticket Created Successfully!');
    }
    
    public function show(Ticket $ticket)
    {
        $this->authorizeTicketAccess($ticket);

        $ticket->load(['user', 'assignee', 'comments.user']);

        return view('tickets.show', compact('ticket'));
    }

    public function storeComment(Request $request, Ticket $ticket)
    {
        $this->authorizeTicketAccess($ticket);

        $request->validate([
            'comment' => 'required|string|max:2000',
        ]);

        $comment = TicketComment::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            $comment->load('user');

            return response()->json([
                'comment' => [
                    'id' => $comment->id,
                    'author' => $comment->user->name,
                    'role' => ucfirst($comment->user->role ?? 'reporter'),
                    'comment' => $comment->comment,
                    'time' => $comment->created_at?->diffForHumans() ?? 'Just now',
                ],
            ]);
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Comment Added Successfully!');
    }

    public function edit(Ticket $ticket){

        $this->authorizeEdit($ticket);

        $categories = Category::orderBy('name')->pluck('name');
        $developers = Auth::user()->isAdmin()
            ? User::whereIn('role', ['developer', 'admin'])->orderBy('name')->get(['id', 'name', 'role'])
            : collect();

        return view('tickets.edit', compact('ticket', 'categories', 'developers'));
    }

    public function update(Request $request, Ticket $ticket){

        $this->authorizeEdit($ticket);

        $oldStatus = $ticket->Status;
        $oldPriority = $ticket->Priority;
        $oldAssignedTo = $ticket->assigned_to;

        if (Auth::user()->isDeveloper()) {
            $request->validate([
                'Status' => 'required|string|in:Open,In Progress,Resolved',
            ]);

            $ticket->update($request->only(['Status']));
            $this->recordChangeHistory($ticket, $oldStatus, $oldPriority, $oldAssignedTo);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Ticket Status Updated Successfully!',
                    'stats' => $this->getTicketStats(Auth::user()),
                ]);
            }

            return redirect()->route('tickets.index')->with('success', 'Ticket Status Updated Successfully!');
        }

        $rules = [
            'Title' => 'required|string|max:255',
            'Description' => 'required|string',
            'Category' => ['required', 'string', Rule::exists('categories', 'name')],
            'Priority' => 'required|string|in:Low,Medium,High',
            'Status' => 'required|string|in:Open,In Progress,Resolved',
        ];

        $fields = ['Title', 'Description', 'Category', 'Priority', 'Status'];

        if (Auth::user()->isAdmin()) {
            $rules['assigned_to'] = 'nullable|exists:users,id';
            $fields[] = 'assigned_to';
        }

        $request->validate($rules);

        $ticket->update($request->only($fields));
        $this->recordChangeHistory($ticket, $oldStatus, $oldPriority, $oldAssignedTo);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Ticket Updated Successfully!',
                'stats' => $this->getTicketStats(Auth::user()),
            ]);
        }

        return redirect()->route('tickets.index')->with('success', 'Ticket Updated Successfully!');
    }
    
    public function destroy(Request $request, Ticket $ticket){

        $this->authorizeDelete($ticket);

        $ticket->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Ticket Deleted Successfully!',
                'stats' => $this->getTicketStats(Auth::user()),
            ]);
        }

        return redirect()->route('tickets.index')->with('success', 'Ticket Deleted Successfully!');
    }

    private function getTicketStats(User $user): array
    {
        $baseStatsQuery = Ticket::query()->when($user->isReporter(), fn ($q) => $q->where('user_id', $user->id));

        return [
            'total' => (clone $baseStatsQuery)->count(),
            'open' => (clone $baseStatsQuery)->where('Status', 'Open')->count(),
            'in_progress' => (clone $baseStatsQuery)->where('Status', 'In Progress')->count(),
            'resolved' => (clone $baseStatsQuery)->where('Status', 'Resolved')->count(),
        ];
    }

    private function authorizeTicketAccess(Ticket $ticket): void
    {
        $user = Auth::user();

        if ($user->isAdmin() || $user->isDeveloper()) {
            return;
        }

        abort_if(! $user->isReporter() || $ticket->user_id !== $user->id, 403);
    }

    private function authorizeEdit(Ticket $ticket): void
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isDeveloper()) {
            abort_if($ticket->assigned_to !== $user->id, 403);

            return;
        }

        abort_if(! $user->isReporter() || $ticket->user_id !== $user->id, 403);
    }

    private function authorizeDelete(Ticket $ticket): void
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return;
        }

        abort_if(! $user->isReporter() || $ticket->user_id !== $user->id, 403);
    }

    private function recordChangeHistory(Ticket $ticket, string $oldStatus, string $oldPriority, ?int $oldAssignedTo): void
    {
        $changes = [];

        if ($oldStatus !== $ticket->Status) {
            $changes[] = "Changed Status from \"{$oldStatus}\" to \"{$ticket->Status}\".";
        }

        if ($oldPriority !== $ticket->Priority) {
            $changes[] = "Changed Priority from \"{$oldPriority}\" to \"{$ticket->Priority}\".";
        }

        if ($oldAssignedTo !== $ticket->assigned_to) {
            $oldName = $oldAssignedTo ? (User::find($oldAssignedTo)?->name ?? 'Unknown') : 'Unassigned';
            $newName = $ticket->assigned_to ? (User::find($ticket->assigned_to)?->name ?? 'Unknown') : 'Unassigned';
            $changes[] = "Changed Assignee from {$oldName} to {$newName}.";
        }

        if ($changes !== []) {
            TicketComment::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'comment' => implode(' ', $changes),
            ]);
        }
    }

}