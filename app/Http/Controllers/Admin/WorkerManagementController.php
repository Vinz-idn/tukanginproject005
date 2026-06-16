<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWorkerProfileRequest;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class WorkerManagementController extends Controller
{
    public function index(): View
    {
        return view('admin.workers.index', [
            'workers' => WorkerProfile::query()
                ->with(['user', 'serviceCategory'])
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.workers.create', [
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreWorkerProfileRequest $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'user_type' => User::TYPE_WORKER,
            'password' => Hash::make($validated['password']),
        ]);

        WorkerProfile::create([
            ...$request->validated(),
            'user_id' => $user->id,
            'verification_status' => $request->input('verification_status', WorkerProfile::STATUS_VERIFIED),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.workers.index')->with('status', 'Profil tukang berhasil dibuat.');
    }

    public function edit(WorkerProfile $workerProfile): View
    {
        $workerProfile->load(['user', 'serviceCategory']);

        return view('admin.workers.edit', [
            'workerProfile' => $workerProfile,
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function update(StoreWorkerProfileRequest $request, WorkerProfile $workerProfile): RedirectResponse
    {
        $validatedUser = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$workerProfile->user_id],
        ]);

        $workerProfile->update([
            ...$request->validated(),
            'verification_status' => $request->input('verification_status', WorkerProfile::STATUS_PENDING),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $workerProfile->user->update([
            'name' => $validatedUser['name'],
            'email' => $validatedUser['email'],
        ]);

        return redirect()->route('admin.workers.index')->with('status', 'Profil tukang berhasil diperbarui.');
    }

    public function destroy(WorkerProfile $workerProfile): RedirectResponse
    {
        $workerProfile->user()->delete();

        return redirect()->route('admin.workers.index')->with('status', 'Profil tukang berhasil dihapus.');
    }

    public function verify(WorkerProfile $workerProfile): RedirectResponse
    {
        $workerProfile->update([
            'verification_status' => WorkerProfile::STATUS_VERIFIED,
        ]);

        return back()->with('status', 'Tukang berhasil diverifikasi dan sekarang tampil di publik.');
    }
}
