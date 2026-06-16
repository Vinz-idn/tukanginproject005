<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use Illuminate\View\View;

class ServiceCategoryController extends Controller
{
    public function index(): View
    {
        return view('categories.index', [
            'categories' => ServiceCategory::query()
                ->active()
                ->withCount('workerProfiles')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
