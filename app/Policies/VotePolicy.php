<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vote;

class VotePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPanitia();
    }

    public function view(User $user, Vote $vote): bool
    {
        return $user->isAdmin() || $user->isPanitia();
    }

    public function create(User $user): bool
    {
        return false; // Voting hanya via Livewire component
    }

    public function update(User $user, Vote $vote): bool
    {
        return false; // Vote tidak bisa diubah
    }

    public function delete(User $user, Vote $vote): bool
    {
        return $user->isAdmin(); // Hanya admin bisa hapus (untuk reset)
    }
}
