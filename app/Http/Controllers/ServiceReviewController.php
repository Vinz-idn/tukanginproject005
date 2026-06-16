<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceReviewRequest;
use App\Models\ServiceRequest;
use App\Models\ServiceReview;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Http\RedirectResponse;

class ServiceReviewController extends Controller
{
    public function store(StoreServiceReviewRequest $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $serviceRequest->loadMissing(['customer', 'workerProfile.user']);

        abort_unless($serviceRequest->status === ServiceRequest::STATUS_COMPLETED, 403);

        $validated = $request->validated();
        $user = $request->user();

        if (
            $validated['direction'] === ServiceReview::DIRECTION_CUSTOMER_TO_WORKER
            && ($serviceRequest->customer_id !== $user->id || $serviceRequest->workerProfile === null)
        ) {
            abort(403);
        }

        if (
            $validated['direction'] === ServiceReview::DIRECTION_WORKER_TO_CUSTOMER
            && $serviceRequest->workerProfile?->user_id !== $user->id
        ) {
            abort(403);
        }

        ServiceReview::updateOrCreate(
            [
                'service_request_id' => $serviceRequest->id,
                'direction' => $validated['direction'],
            ],
            [
                'worker_profile_id' => $serviceRequest->worker_profile_id,
                'customer_id' => $serviceRequest->customer_id,
                'reviewer_id' => $user->id,
                'rating' => $validated['rating'],
                'quality_rating' => $validated['quality_rating'] ?? null,
                'communication_rating' => $validated['communication_rating'] ?? null,
                'timeliness_rating' => $validated['timeliness_rating'] ?? null,
                'attitude_rating' => $validated['attitude_rating'] ?? null,
                'comment' => $validated['comment'] ?? null,
            ],
        );

        if ($validated['direction'] === ServiceReview::DIRECTION_CUSTOMER_TO_WORKER) {
            $this->refreshWorkerRating($serviceRequest->workerProfile);
        }

        if ($validated['direction'] === ServiceReview::DIRECTION_WORKER_TO_CUSTOMER) {
            $this->refreshCustomerRating($serviceRequest->customer);
        }

        return back()->with('status', 'Review berhasil disimpan.');
    }

    private function refreshCustomerRating(User $customer): void
    {
        $customer->update([
            'customer_rating' => ServiceReview::query()
                ->where('direction', ServiceReview::DIRECTION_WORKER_TO_CUSTOMER)
                ->where('customer_id', $customer->id)
                ->avg('rating') ?? 5.0,
            'customer_rating_count' => ServiceReview::query()
                ->where('direction', ServiceReview::DIRECTION_WORKER_TO_CUSTOMER)
                ->where('customer_id', $customer->id)
                ->count(),
        ]);
    }

    private function refreshWorkerRating(?WorkerProfile $workerProfile): void
    {
        if ($workerProfile === null) {
            return;
        }

        $workerProfile->update([
            'rating' => ServiceReview::query()
                ->where('direction', ServiceReview::DIRECTION_CUSTOMER_TO_WORKER)
                ->where('worker_profile_id', $workerProfile->id)
                ->avg('rating') ?? 5.0,
            'rating_count' => ServiceReview::query()
                ->where('direction', ServiceReview::DIRECTION_CUSTOMER_TO_WORKER)
                ->where('worker_profile_id', $workerProfile->id)
                ->count(),
        ]);
    }
}
