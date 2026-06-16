<?php

use App\Mail\RegistrationWelcomeMail;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Support\Facades\Mail;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertSuccessful();
});

test('customers can register and are redirected to their dashboard', function () {
    Mail::fake();
    $initialSessionId = session()->getId();

    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'phone_number' => '08123456789',
        'user_type' => 'customer',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    expect(session()->getId())->not->toBe($initialSessionId);
    $response->assertRedirect(route('dashboard.customer', absolute: false));
    $response->assertSessionHas('status', 'Akun berhasil dibuat dan kamu sudah login.');
    Mail::assertSent(RegistrationWelcomeMail::class);
});

test('workers can register and receive an empty worker profile', function () {
    Mail::fake();

    $response = $this->post('/register', [
        'name' => 'Worker User',
        'email' => 'worker@example.com',
        'phone_number' => '08129876543',
        'user_type' => 'worker',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard.worker', absolute: false));
    $this->assertDatabaseHas('worker_profiles', [
        'verification_status' => 'pending',
    ]);
    $response->assertSessionHas('status', 'Akun berhasil dibuat. Profil tukang kamu masih menunggu verifikasi admin sebelum tampil di direktori publik.');
    Mail::assertSent(RegistrationWelcomeMail::class);
});

test('newly registered workers remain visible in admin screens while hidden from the public directory until verified', function () {
    Mail::fake();

    $admin = User::factory()->admin()->create();

    $this->post('/register', [
        'name' => 'Worker User',
        'email' => 'worker@example.com',
        'phone_number' => '08129876543',
        'user_type' => 'worker',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $worker = User::query()->where('email', 'worker@example.com')->firstOrFail();
    $workerProfile = WorkerProfile::query()->where('user_id', $worker->id)->firstOrFail();

    $this->assertDatabaseHas('worker_profiles', [
        'id' => $workerProfile->id,
        'verification_status' => WorkerProfile::STATUS_PENDING,
    ]);

    $this->actingAs($admin)
        ->get(route('dashboard.admin'))
        ->assertSuccessful()
        ->assertSee('Worker User')
        ->assertSee('worker@example.com');

    $this->actingAs($admin)
        ->get(route('admin.workers.index'))
        ->assertSuccessful()
        ->assertSee('Worker User')
        ->assertSee('Pending');

    $this->get(route('workers.index'))
        ->assertSuccessful()
        ->assertDontSee('Worker User');
});
