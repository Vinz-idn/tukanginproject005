<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordWithCodeRequest;
use App\Http\Requests\SendPasswordResetCodeRequest;
use App\Mail\PasswordResetCodeMail;
use App\Models\PasswordResetCode;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetCodeController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(SendPasswordResetCodeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = User::query()->where('email', $validated['email'])->first();

        if ($user === null) {
            return back()
                ->withInput($validated)
                ->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        PasswordResetCode::query()->where('email', $validated['email'])->delete();

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        PasswordResetCode::create([
            'email' => $validated['email'],
            'code' => $code,
            'expires_at' => now()->addMinutes(15),
        ]);

        Mail::to($validated['email'])->send(new PasswordResetCodeMail($code));

        return back()->with('status', 'Kode reset password sudah dikirim ke email kamu.');
    }

    public function resetForm(): View
    {
        return view('auth.reset-password');
    }

    public function reset(ResetPasswordWithCodeRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $passwordResetCode = PasswordResetCode::query()
            ->where('email', $validated['email'])
            ->where('code', $validated['code'])
            ->latest()
            ->first();

        if ($passwordResetCode === null || $passwordResetCode->expires_at->isPast()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['code' => 'Kode reset tidak valid atau sudah kedaluwarsa.']);
        }

        $user = User::query()->where('email', $validated['email'])->firstOrFail();

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        $passwordResetCode->delete();

        event(new PasswordReset($user));

        return redirect()->route('login')->with('status', 'Password berhasil diperbarui. Silakan masuk.');
    }
}
