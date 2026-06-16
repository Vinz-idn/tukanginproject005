<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkerGalleryRequest;
use App\Models\WorkerGallery;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;

class WorkerGalleryController extends Controller
{
    public function __construct(private ImageUploadService $imageUploadService) {}

    public function store(StoreWorkerGalleryRequest $request): RedirectResponse
    {
        $workerProfile = $request->user()->workerProfile()->firstOrFail();

        $workerProfile->galleries()->create([
            'image_path' => $this->imageUploadService->store($request->file('image'), 'worker-galleries'),
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
        ]);

        return redirect()->route('worker-profile.edit')->with('status', 'Galeri kerja berhasil ditambahkan.');
    }

    public function update(StoreWorkerGalleryRequest $request, WorkerGallery $workerGallery): RedirectResponse
    {
        $workerGallery->loadMissing('workerProfile');
        abort_unless($workerGallery->workerProfile->user_id === $request->user()->id, 404);

        $payload = [
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
        ];

        if ($request->hasFile('image')) {
            $this->imageUploadService->delete($workerGallery->image_path);
            $payload['image_path'] = $this->imageUploadService->store($request->file('image'), 'worker-galleries');
        }

        $workerGallery->update($payload);

        return redirect()->route('worker-profile.edit')->with('status', 'Galeri kerja berhasil diperbarui.');
    }

    public function destroy(WorkerGallery $workerGallery): RedirectResponse
    {
        $workerGallery->loadMissing('workerProfile');
        abort_unless($workerGallery->workerProfile->user_id === request()->user()->id, 404);

        $this->imageUploadService->delete($workerGallery->image_path);
        $workerGallery->delete();

        return redirect()->route('worker-profile.edit')->with('status', 'Galeri kerja berhasil dihapus.');
    }
}
