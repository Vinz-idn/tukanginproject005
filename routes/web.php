<?php

use App\Http\Controllers\Admin\ServiceCategoryManagementController;
use App\Http\Controllers\Admin\ServiceRequestManagementController;
use App\Http\Controllers\Admin\WorkerManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceCategoryController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\ServiceReviewController;
use App\Http\Controllers\UserAddressController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkerDirectoryController;
use App\Http\Controllers\WorkerGalleryController;
use App\Http\Controllers\WorkerProfileController;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('index');
Route::get('/tukang', [WorkerDirectoryController::class, 'index'])->name('workers.index');
Route::get('/tukang/{workerProfile}', [WorkerDirectoryController::class, 'show'])->name('workers.show');
Route::get('/kategori', [ServiceCategoryController::class, 'index'])->name('categories.index');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('/profile/addresses', UserAddressController::class)
        ->parameters(['addresses' => 'userAddress'])
        ->only(['store', 'update', 'destroy'])
        ->names('profile.addresses');
    Route::get('/permintaan-layanan/{serviceRequest}', [ServiceRequestController::class, 'show'])->name('service-requests.show');
    Route::patch('/permintaan-layanan/{serviceRequest}/status', [ServiceRequestController::class, 'update'])->name('service-requests.update');
    Route::post('/permintaan-layanan/{serviceRequest}/review', [ServiceReviewController::class, 'store'])->name('service-reviews.store');
    Route::post('/permintaan-layanan/{serviceRequest}/pay', [PaymentController::class, 'create'])->name('payments.create');
});

Route::middleware(['auth', 'role:'.User::TYPE_CUSTOMER])->group(function () {
    Route::get('/dashboard/customer', [DashboardController::class, 'customer'])->name('dashboard.customer');
    Route::get('/request-layanan', [ServiceRequestController::class, 'create'])->name('service-requests.create');
    Route::post('/request-layanan', [ServiceRequestController::class, 'store'])->name('service-requests.store');
});

Route::middleware(['auth', 'role:'.User::TYPE_WORKER])->group(function () {
    Route::get('/dashboard/worker', [DashboardController::class, 'worker'])->name('dashboard.worker');
    Route::get('/dashboard/worker/request-terbuka', [DashboardController::class, 'workerOpenRequests'])->name('dashboard.worker.open-requests');
    Route::get('/dashboard/worker/profile', [WorkerProfileController::class, 'edit'])->name('worker-profile.edit');
    Route::patch('/dashboard/worker/profile', [WorkerProfileController::class, 'update'])->name('worker-profile.update');
    Route::post('/dashboard/worker/requests/{serviceRequest}/claim', [ServiceRequestController::class, 'claim'])->name('worker-requests.claim');
    Route::patch('/dashboard/worker/requests/{serviceRequest}', [ServiceRequestController::class, 'update'])->name('worker-requests.update');
    Route::post('/dashboard/worker/gallery', [WorkerGalleryController::class, 'store'])->name('worker-gallery.store');
    Route::patch('/dashboard/worker/gallery/{workerGallery}', [WorkerGalleryController::class, 'update'])->name('worker-gallery.update');
    Route::delete('/dashboard/worker/gallery/{workerGallery}', [WorkerGalleryController::class, 'destroy'])->name('worker-gallery.destroy');
});

Route::middleware(['auth', 'role:'.User::TYPE_ADMIN])->prefix('/dashboard/admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('categories', ServiceCategoryManagementController::class)
        ->parameters(['categories' => 'serviceCategory'])
        ->except(['show', 'create']);
    Route::resource('workers', WorkerManagementController::class)
        ->parameters(['workers' => 'workerProfile'])
        ->except(['show']);
    Route::patch('workers/{workerProfile}/verify', [WorkerManagementController::class, 'verify'])->name('workers.verify');
    Route::resource('requests', ServiceRequestManagementController::class)
        ->parameters(['requests' => 'serviceRequest'])
        ->only(['index', 'update']);
});

Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->middleware(['auth', 'role:'.User::TYPE_ADMIN])->name('dashboard.admin');
Route::post('/payments/notifications/midtrans', [PaymentController::class, 'notification'])
    ->withoutMiddleware([ValidateCsrfToken::class])
    ->name('payments.notifications.midtrans');

require __DIR__.'/auth.php';
