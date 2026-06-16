<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkerProfileRequest;
use App\Models\ServiceCategory;
use App\Models\WorkerProfile;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkerProfileController extends Controller
{
    public function __construct(private ImageUploadService $imageUploadService) {}

    public function edit(Request $request): View
    {
        $workerProfile = $request->user()->workerProfile()->with('galleries')->firstOrFail();
        $this->authorize('update', $workerProfile);

        return view('worker-profile.edit', [
            'workerProfile' => $workerProfile,
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function update(StoreWorkerProfileRequest $request): RedirectResponse
    {
        $workerProfile = $request->user()->workerProfile()->firstOrFail();
        $this->authorize('update', $workerProfile);

        $workerProfile->update([
            ...$request->safe()->except('photo'),
            'verification_status' => $workerProfile->verification_status,
            'is_featured' => $workerProfile->is_featured,
        ]);

        if ($request->hasFile('photo')) {
            $this->imageUploadService->delete($workerProfile->photo_path);

            $workerProfile->update([
                'photo_path' => $this->imageUploadService->store($request->file('photo'), 'worker-photos'),
            ]);
        }

        return redirect()
            ->route('worker-profile.edit')
            ->with('status', 'Profil tukang berhasil diperbarui.');
    }
}
