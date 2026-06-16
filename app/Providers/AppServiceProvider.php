<?php

namespace App\Providers;

use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\WorkerProfile;
use App\Policies\ServiceRequestPolicy;
use App\Policies\WorkerProfilePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(WorkerProfile::class, WorkerProfilePolicy::class);
        Gate::policy(ServiceRequest::class, ServiceRequestPolicy::class);
        Gate::define('access-admin', fn (User $user): bool => $user->isAdmin());

        Model::preventLazyLoading(! app()->isProduction());
    }
}
