<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Computed;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone_number', 'photo_path', 'password', 'user_type', 'customer_rating', 'customer_rating_count', 'otp_token', 'otp_expires_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const TYPE_ADMIN = 'admin';

    public const TYPE_CUSTOMER = 'customer';

    public const TYPE_WORKER = 'worker';

    /**
     * @return list<string>
     */
    public static function availableTypes(): array
    {
        return [
            self::TYPE_CUSTOMER,
            self::TYPE_WORKER,
            self::TYPE_ADMIN,
        ];
    }

    public function customerServiceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class, 'customer_id');
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    public function customerReviews(): HasMany
    {
        return $this->hasMany(ServiceReview::class, 'customer_id');
    }

    public function writtenReviews(): HasMany
    {
        return $this->hasMany(ServiceReview::class, 'reviewer_id');
    }

    public function workerProfile(): HasOne
    {
        return $this->hasOne(WorkerProfile::class);
    }

    public function isAdmin(): bool
    {
        return $this->user_type === self::TYPE_ADMIN;
    }

    public function isCustomer(): bool
    {
        return $this->user_type === self::TYPE_CUSTOMER;
    }

    public function isWorker(): bool
    {
        return $this->user_type === self::TYPE_WORKER;
    }

    public function dashboardRoute(): string
    {
        return match ($this->user_type) {
            self::TYPE_ADMIN => route('dashboard.admin'),
            self::TYPE_WORKER => route('dashboard.worker'),
            default => route('dashboard.customer'),
        };
    }

    #[Computed]
    public function readableType(): string
    {
        return match ($this->user_type) {
            self::TYPE_ADMIN => 'Admin',
            self::TYPE_WORKER => 'Tukang',
            default => 'Pelanggan',
        };
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'customer_rating' => 'decimal:1',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
