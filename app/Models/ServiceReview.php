<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceReview extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceReviewFactory> */
    use HasFactory;

    public const DIRECTION_CUSTOMER_TO_WORKER = 'customer_to_worker';

    public const DIRECTION_WORKER_TO_CUSTOMER = 'worker_to_customer';

    protected $fillable = [
        'service_request_id',
        'worker_profile_id',
        'customer_id',
        'reviewer_id',
        'direction',
        'rating',
        'quality_rating',
        'communication_rating',
        'timeliness_rating',
        'attitude_rating',
        'comment',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    public function workerProfile(): BelongsTo
    {
        return $this->belongsTo(WorkerProfile::class);
    }
}
