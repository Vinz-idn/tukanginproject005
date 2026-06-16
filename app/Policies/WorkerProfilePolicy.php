<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WorkerProfile;

class WorkerProfilePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isWorker();
    }

    public function view(User $user, WorkerProfile $workerProfile): bool
    {
        return $workerProfile->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isWorker();
    }

    public function update(User $user, WorkerProfile $workerProfile): bool
    {
        return $workerProfile->user_id === $user->id;
    }

    public function delete(User $user, WorkerProfile $workerProfile): bool
    {
        return false;
    }
}
