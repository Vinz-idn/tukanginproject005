<?php

namespace App\Policies;

use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\WorkerProfile;

class ServiceRequestPolicy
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
        return $user->isCustomer() || $user->isWorker();
    }

    public function view(User $user, ServiceRequest $serviceRequest): bool
    {
        return $serviceRequest->customer_id === $user->id
            || $serviceRequest->workerProfile?->user_id === $user->id
            || ($user->isWorker() && $this->isClaimable($serviceRequest));
    }

    public function create(User $user): bool
    {
        return $user->isCustomer();
    }

    public function update(User $user, ServiceRequest $serviceRequest): bool
    {
        return $serviceRequest->workerProfile?->user_id === $user->id
            || $serviceRequest->customer_id === $user->id;
    }

    public function claim(User $user, ServiceRequest $serviceRequest): bool
    {
        return $user->isWorker()
            && $this->hasVerifiedWorkerProfile($user)
            && $this->isClaimable($serviceRequest);
    }

    public function delete(User $user, ServiceRequest $serviceRequest): bool
    {
        return false;
    }

    private function isClaimable(ServiceRequest $serviceRequest): bool
    {
        return $serviceRequest->worker_profile_id === null
            && in_array($serviceRequest->status, [ServiceRequest::STATUS_SUBMITTED, ServiceRequest::STATUS_REVIEWED], true);
    }

    private function hasVerifiedWorkerProfile(User $user): bool
    {
        return $user->workerProfile?->verification_status === WorkerProfile::STATUS_VERIFIED;
    }
}
