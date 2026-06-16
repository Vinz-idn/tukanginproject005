<?php

use App\Mail\PasswordResetCodeMail;
use App\Models\PasswordResetCode;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

test('reset password link screen can be rendered', function () {
    $response = $this->get('/forgot-password');

    $response->assertStatus(200);
});

test('reset password link can be requested', function () {
    Mail::fake();

    $user = User::factory()->create();

    $this->post('/forgot-password', ['email' => $user->email]);

    Mail::assertSent(PasswordResetCodeMail::class);
    expect(PasswordResetCode::query()->where('email', $user->email)->exists())->toBeTrue();
});

test('reset password screen can be rendered', function () {
    $response = $this->get('/reset-password');

    $response->assertStatus(200);
});

test('password can be reset with valid token', function () {
    Mail::fake();

    $user = User::factory()->create();

    $this->post('/forgot-password', ['email' => $user->email]);

    $code = PasswordResetCode::query()->where('email', $user->email)->value('code');

    $response = $this->post('/reset-password', [
        'email' => $user->email,
        'code' => $code,
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('login'));
});
