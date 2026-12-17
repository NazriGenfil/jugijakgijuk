<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function download(User $user, Ticket $ticket): bool
    {
        return $user->isStaff() || $ticket->seat->booking->user_id === $user->id;
    }
}
