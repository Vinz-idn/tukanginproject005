<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\WorkerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceRequestManagementController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $requests = ServiceRequest::query()
            ->with(['customer', 'workerProfile.user', 'serviceCategory'])
            ->when($status !== '', function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.requests.index', [
            'requests' => $requests,
            'selectedStatus' => $status,
            'requestStatuses' => ServiceRequest::statuses(),
            'workerOptions' => WorkerProfile::query()->with('user')->orderByDesc('is_featured')->get(),
            'categoryOptions' => ServiceCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', ServiceRequest::statuses())],
            'worker_profile_id' => ['nullable', 'exists:worker_profiles,id'],
        ]);

        $serviceRequest->update($validated);

        return redirect()->back()->with('status', 'Permintaan layanan berhasil diperbarui.');
    }
}
