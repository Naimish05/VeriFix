<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin() || $user->isDeveloper()) {
            return true;
        }

        return $user->isReporter() && (int) $ticket->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isDeveloper()) {
            return (int) $ticket->assigned_to === (int) $user->id;
        }

        return $user->isReporter() && (int) $ticket->user_id === (int) $user->id;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isReporter() && (int) $ticket->user_id === (int) $user->id;
    }

    public function comment(User $user, Ticket $ticket): bool
    {
        return $this->view($user, $ticket);
    }

    public function reopen(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isReporter() && (int) $ticket->user_id === (int) $user->id;
    }
}
