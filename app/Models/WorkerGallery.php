<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkerGallery extends Model
{
    /** @use HasFactory<\Database\Factories\WorkerGalleryFactory> */
    use HasFactory;

    protected $fillable = [
        'worker_profile_id',
        'image_path',
        'title',
        'description',
    ];

    public function workerProfile(): BelongsTo
    {
        return $this->belongsTo(WorkerProfile::class);
    }
}
