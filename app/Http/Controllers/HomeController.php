<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\WorkerProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->string('search')->toString();
        $location = $request->string('location')->toString();
        $category = $request->integer('category');

        $categories = ServiceCategory::query()
            ->active()
            ->withCount('workerProfiles')
            ->orderBy('name')
            ->get();

        $featuredWorkers = WorkerProfile::query()
            ->with(['serviceOfferings.serviceCategory', 'user', 'serviceCategory'])
            ->verified()
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('user', function ($userQuery) use ($search): void {
                    $userQuery->where('name', 'like', '%'.$search.'%');
                });
            })
            ->when($location !== '', function ($query) use ($location): void {
                $query->where('service_area', 'like', '%'.$location.'%');
            })
            ->when($category > 0, function ($query) use ($category): void {
                $query->where('service_category_id', $category);
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->take(6)
            ->get();

        return view('home', [
            'categories' => $categories,
            'featuredWorkers' => $featuredWorkers,
            'filters' => [
                'search' => $search,
                'location' => $location,
                'category' => $category,
            ],
        ]);
    }
}
