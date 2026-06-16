<?php

namespace App\Http\Requests;

use App\Models\WorkerProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWorkerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_category_id' => ['nullable', 'exists:service_categories,id'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'service_area' => ['nullable', 'string', 'max:255'],
            'years_experience' => ['nullable', 'integer', 'min:0', 'max:60'],
            'starting_price' => ['nullable', 'integer', 'min:0'],
            'max_active_orders' => ['nullable', 'integer', 'min:1', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
            'verification_status' => ['nullable', Rule::in([
                WorkerProfile::STATUS_PENDING,
                WorkerProfile::STATUS_VERIFIED,
                WorkerProfile::STATUS_SUSPENDED,
            ])],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }
}
