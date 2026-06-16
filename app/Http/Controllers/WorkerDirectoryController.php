<?php

namespace App\Http\Controllers;

use App\Models\ServiceReview;
use App\Models\ServiceCategory;
use App\Models\WorkerProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkerDirectoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $location = $request->string('location')->toString();
        $category = $request->integer('category');

        $workers = WorkerProfile::query()
            ->with(['serviceOfferings.serviceCategory', 'user', 'serviceCategory'])
            ->verified()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($searchQuery) use ($search): void {
                    $searchQuery
                        ->where('bio', 'like', '%'.$search.'%')
                        ->orWhere('service_area', 'like', '%'.$search.'%')
                        ->orWhereHas('user', function ($userQuery) use ($search): void {
                            $userQuery->where('name', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('serviceCategory', function ($categoryQuery) use ($search): void {
                            $categoryQuery->where('name', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('serviceOfferings', function ($offeringQuery) use ($search): void {
                            $offeringQuery
                                ->where('is_active', true)
                                ->where(function ($activeOfferingQuery) use ($search): void {
                                    $activeOfferingQuery
                                        ->where('title', 'like', '%'.$search.'%')
                                        ->orWhere('description', 'like', '%'.$search.'%');
                                });
                        });
                });
            })
            ->when($location !== '', function ($query) use ($location): void {
                $query->where('service_area', 'like', '%'.$location.'%');
            })
            ->when($category > 0, function ($query) use ($category): void {
                $query->where('service_category_id', $category);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('workers.index', [
            'workers' => $workers,
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
            'filters' => [
                'search' => $search,
                'location' => $location,
                'category' => $category,
            ],
        ]);
    }

    public function show(WorkerProfile $workerProfile): View
    {
        $workerProfile->load([
            'galleries',
            'serviceCategory',
            'serviceOfferings.serviceCategory',
            'serviceReviews.reviewer',
            'user',
        ]);

        return view('workers.show', [
            'workerProfile' => $workerProfile,
            'completedRequestsCount' => $workerProfile->serviceRequests()
                ->where('status', \App\Models\ServiceRequest::STATUS_COMPLETED)
                ->count(),
            'customerReviews' => $workerProfile->serviceReviews()
                ->where('direction', ServiceReview::DIRECTION_CUSTOMER_TO_WORKER)
                ->with('reviewer')
                ->latest()
                ->get(),
        ]);
    }
}
