<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketComment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isReporter = $user->isReporter();

        $baseTicketQuery = Ticket::query()->when($isReporter, fn ($q) => $q->where('user_id', $user->id));

        $total = (clone $baseTicketQuery)->count();
        $resolved = (clone $baseTicketQuery)->where('Status', 'Resolved')->count();
        $stats = [
            'total' => $total,
            'open' => (clone $baseTicketQuery)->where('Status', 'Open')->count(),
            'in_progress' => (clone $baseTicketQuery)->where('Status', 'In Progress')->count(),
            'resolved' => $resolved,
        ];

        $resolutionRate = $total > 0 ? round(($resolved / $total) * 100) : 0;
        $highPriorityOpen = (clone $baseTicketQuery)
            ->where('Priority', 'High')
            ->where('Status', '!=', 'Resolved')
            ->count();
        $unassignedCount = (clone $baseTicketQuery)
            ->whereNull('assigned_to')
            ->where('Status', '!=', 'Resolved')
            ->count();

        $priorityBreakdown = collect(['High', 'Medium', 'Low'])->map(function ($priority) use ($baseTicketQuery, $total) {
            $count = (clone $baseTicketQuery)->where('Priority', $priority)->count();

            return [
                'label' => $priority,
                'count' => $count,
                'percent' => $total > 0 ? round(($count / $total) * 100) : 0,
            ];
        });

        $categoryBreakdown = (clone $baseTicketQuery)
            ->selectRaw('Category, COUNT(*) as total')
            ->groupBy('Category')
            ->orderByDesc('total')
            ->get()
            ->map(function ($row) use ($total) {
                return [
                    'label' => $row->Category,
                    'count' => (int) $row->total,
                    'percent' => $total > 0 ? round(($row->total / $total) * 100) : 0,
                ];
            });

        $recentTickets = (clone $baseTicketQuery)
            ->with(['user', 'assignee'])
            ->latest('id')
            ->take(5)
            ->get();

        $recentComments = TicketComment::with(['user', 'ticket'])
            ->when($isReporter, function ($q) use ($user) {
                $q->whereHas('ticket', fn ($tq) => $tq->where('user_id', $user->id));
            })
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'resolutionRate',
            'highPriorityOpen',
            'unassignedCount',
            'priorityBreakdown',
            'categoryBreakdown',
            'recentTickets',
            'recentComments'
        ));
    }
}
