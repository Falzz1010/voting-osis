<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Election;

class ElectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPanitia();
    }

    public function view(User $user, Election $election): bool
    {
        return $user->isAdmin() || $user->isPanitia();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Election $election): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Election $election): bool
    {
        return $user->isAdmin();
    }
}
