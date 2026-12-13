<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketComment;
use Illuminate\Support\Facades\Auth;

class ReporterController extends Controller
{
    public function activity()
    {
        $user = Auth::user();
        abort_if(! $user->isReporter(), 403);

        $activities = TicketComment::with(['user', 'ticket'])
            ->whereHas('ticket', fn ($q) => $q->where('user_id', $user->id))
            ->latest('id')
            ->paginate(15);

        $myTicketCount = Ticket::where('user_id', $user->id)->count();
        $resolvedCount = Ticket::where('user_id', $user->id)->where('Status', 'Resolved')->count();

        return view('reporter.activity', compact('activities', 'myTicketCount', 'resolvedCount'));
    }

    public function guide()
    {
        $user = Auth::user();
        abort_if(! $user->isReporter(), 403);

        $categories = Category::orderBy('name')->pluck('name');

        return view('reporter.guide', compact('categories'));
    }
}
