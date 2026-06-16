<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return redirect()->to($request->user()->dashboardRoute());
    }

    public function admin(): View
    {
        return view('dashboard.admin', [
            'stats' => [
                'customers' => User::query()->where('user_type', User::TYPE_CUSTOMER)->count(),
                'workers' => User::query()->where('user_type', User::TYPE_WORKER)->count(),
                'requests' => ServiceRequest::query()->count(),
                'categories' => ServiceCategory::query()->count(),
            ],
            'recentRequests' => ServiceRequest::query()
                ->with(['customer', 'workerProfile.user', 'serviceCategory'])
                ->latest()
                ->take(6)
                ->get(),
            'recentWorkers' => WorkerProfile::query()
                ->with(['user', 'serviceCategory'])
                ->latest()
                ->take(6)
                ->get(),
            'recentUsers' => User::query()
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }

    public function customer(Request $request): View
    {
        $customer = $request->user();

        return view('dashboard.customer', [
            'addresses' => $customer->addresses()->orderByDesc('is_primary')->orderBy('label')->get(),
            'customer' => $customer,
            'requests' => $customer
                ->customerServiceRequests()
                ->with(['serviceCategory', 'userAddress', 'workerProfile.user'])
                ->latest()
                ->get(),
        ]);
    }

    public function worker(Request $request): View
    {
        $workerProfile = $request->user()->workerProfile()->with(['serviceCategory', 'serviceOfferings.serviceCategory'])->firstOrFail();

        $incomingRequests = ServiceRequest::query()
            ->with(['customer', 'serviceCategory', 'userAddress'])
            ->whereBelongsTo($workerProfile)
            ->latest()
            ->get();

        return view('dashboard.worker', [
            'workerProfile' => $workerProfile,
            'incomingRequests' => $incomingRequests,
            'requestStatuses' => ServiceRequest::statuses(),
        ]);
    }

    public function workerOpenRequests(Request $request): View
    {
        $workerProfile = $request->user()->workerProfile()->firstOrFail();
        $openRequestSearch = $request->string('open_request_search')->toString();
        $openRequestCategory = $request->integer('open_request_category') ?: null;

        $openRequests = ServiceRequest::query()
            ->with(['customer', 'serviceCategory', 'userAddress'])
            ->whereNull('worker_profile_id')
            ->whereIn('status', [ServiceRequest::STATUS_SUBMITTED, ServiceRequest::STATUS_REVIEWED])
            ->when($openRequestSearch !== '', function ($query) use ($openRequestSearch): void {
                $query->where(function ($query) use ($openRequestSearch): void {
                    $query
                        ->where('title', 'like', "%{$openRequestSearch}%")
                        ->orWhere('description', 'like', "%{$openRequestSearch}%")
                        ->orWhere('location', 'like', "%{$openRequestSearch}%")
                        ->orWhereHas('customer', function ($query) use ($openRequestSearch): void {
                            $query->where('name', 'like', "%{$openRequestSearch}%");
                        })
                        ->orWhereHas('serviceCategory', function ($query) use ($openRequestSearch): void {
                            $query->where('name', 'like', "%{$openRequestSearch}%");
                        });
                });
            })
            ->when($openRequestCategory, function ($query) use ($openRequestCategory): void {
                $query->where('service_category_id', $openRequestCategory);
            })
            ->latest()
            ->get();

        return view('dashboard.worker-open-requests', [
            'canClaimOpenRequests' => $workerProfile->verification_status === WorkerProfile::STATUS_VERIFIED,
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
            'openRequestFilters' => [
                'category' => $openRequestCategory,
                'search' => $openRequestSearch,
            ],
            'openRequests' => $openRequests,
            'workerProfile' => $workerProfile,
        ]);
    }
}
