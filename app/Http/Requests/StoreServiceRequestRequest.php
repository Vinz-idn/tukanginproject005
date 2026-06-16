<?php

namespace App\Http\Requests;

use App\Models\ServiceRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'worker_profile_id' => ['nullable', 'exists:worker_profiles,id'],
            'user_address_id' => ['nullable', 'exists:user_addresses,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'location' => [Rule::requiredIf(! $this->filled('user_address_id')), 'nullable', 'string', 'max:255'],
            'service_date' => ['nullable', 'date', 'after_or_equal:today'],
            'budget_estimate' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['required', Rule::in(ServiceRequest::paymentMethods())],
            'status' => ['sometimes', Rule::in(ServiceRequest::statuses())],
        ];
    }
}
