<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Candidate;

class CandidatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPanitia();
    }

    public function view(User $user, Candidate $candidate): bool
    {
        return $user->isAdmin() || $user->isPanitia();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Candidate $candidate): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Candidate $candidate): bool
    {
        return $user->isAdmin();
    }
}
