<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequestRequest;
use App\Http\Requests\UpdateServiceRequestStatusRequest;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\ServiceReview;
use App\Models\UserAddress;
use App\Models\WorkerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    public function create(Request $request): View
    {
        Gate::authorize('create', ServiceRequest::class);

        $selectedWorker = null;

        if ($request->filled('worker')) {
            $selectedWorker = WorkerProfile::query()
                ->with(['user', 'serviceCategory'])
                ->findOrFail($request->integer('worker'));
        }

        return view('requests.create', [
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
            'addresses' => $request->user()->addresses()->orderByDesc('is_primary')->orderBy('label')->get(),
            'paymentMethods' => ServiceRequest::paymentMethods(),
            'selectedWorker' => $selectedWorker,
        ]);
    }

    public function store(StoreServiceRequestRequest $request): RedirectResponse
    {
        Gate::authorize('create', ServiceRequest::class);

        $validated = $request->validated();
        $address = null;

        if (isset($validated['user_address_id'])) {
            $address = UserAddress::query()
                ->whereKey($validated['user_address_id'])
                ->where('user_id', $request->user()->id)
                ->firstOrFail();

            $validated['location'] = $validated['location'] ?: $address->full_address.', '.$address->city;
        }

        $serviceRequest = ServiceRequest::create([
            ...$validated,
            'customer_id' => $request->user()->id,
            'payment_status' => ServiceRequest::PAYMENT_STATUS_PENDING,
            'status' => ServiceRequest::STATUS_SUBMITTED,
        ]);

        return redirect()
            ->route('service-requests.show', $serviceRequest)
            ->with('status', 'Permintaan layanan berhasil dikirim.');
    }

    public function show(ServiceRequest $serviceRequest): View
    {
        $this->authorize('view', $serviceRequest);

        $serviceRequest->load([
            'customer',
            'serviceCategory',
            'serviceReviews.reviewer',
            'userAddress',
            'workerProfile.serviceOfferings.serviceCategory',
            'workerProfile.user',
        ]);

        return view('requests.show', [
            'serviceRequest' => $serviceRequest,
            'existingCustomerReview' => $serviceRequest->serviceReviews->firstWhere('direction', ServiceReview::DIRECTION_CUSTOMER_TO_WORKER),
            'existingWorkerReview' => $serviceRequest->serviceReviews->firstWhere('direction', ServiceReview::DIRECTION_WORKER_TO_CUSTOMER),
            'requestStatuses' => ServiceRequest::statuses(),
        ]);
    }

    public function update(UpdateServiceRequestStatusRequest $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->authorize('update', $serviceRequest);

        $validated = $request->validated();
        $user = $request->user();

        if ($user->isCustomer() && $serviceRequest->customer_id === $user->id) {
            abort_unless($validated['status'] === ServiceRequest::STATUS_CANCELLED, 403);
        }

        $payload = [
            'status' => $validated['status'],
        ];

        if (in_array($validated['status'], [ServiceRequest::STATUS_CANCELLED, ServiceRequest::STATUS_REJECTED], true)) {
            $payload['cancellation_reason'] = $validated['cancellation_reason'] ?? 'Permintaan dibatalkan.';
            $payload['cancelled_by'] = $user->id;
        }

        if (isset($validated['payment_status'])) {
            $payload['payment_status'] = $validated['payment_status'];
        }

        $serviceRequest->update($payload);

        return redirect()
            ->back()
            ->with('status', 'Status permintaan berhasil diperbarui.');
    }

    public function claim(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->authorize('claim', $serviceRequest);

        $workerProfile = $request->user()->workerProfile()->firstOrFail();

        $claimed = ServiceRequest::query()
            ->whereKey($serviceRequest->id)
            ->whereNull('worker_profile_id')
            ->whereIn('status', [ServiceRequest::STATUS_SUBMITTED, ServiceRequest::STATUS_REVIEWED])
            ->update([
                'worker_profile_id' => $workerProfile->id,
                'status' => ServiceRequest::STATUS_ASSIGNED,
            ]);

        abort_unless($claimed === 1, 409, 'Request ini sudah diambil tukang lain.');

        return redirect()
            ->route('service-requests.show', $serviceRequest)
            ->with('status', 'Request berhasil kamu ambil.');
    }
}
