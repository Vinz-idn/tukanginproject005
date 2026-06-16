<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterUserRequest;
use App\Mail\RegistrationWelcomeMail;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Throwable;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone_number' => $validated['phone_number'] ?? null,
                'user_type' => $validated['user_type'],
                'password' => Hash::make($validated['password']),
            ]);

            if ($user->isWorker()) {
                WorkerProfile::create([
                    'user_id' => $user->id,
                    'verification_status' => WorkerProfile::STATUS_PENDING,
                ]);
                \Illuminate\Support\Facades\Log::info('Worker profile created with PENDING status for User ID: ' . $user->id);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        try {
            Mail::to($user)->send(new RegistrationWelcomeMail($user));
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->intended($user->dashboardRoute())
            ->with('status', 'Akun berhasil dibuat dan kamu sudah login.');
    }
}
