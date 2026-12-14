<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\HomeVisitStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates dashboard home visit booking creation requests.
 */
class StoreHomeVisitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('home-visits.create') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'uuid', 'exists:customers,id'],
            'staff_id' => ['nullable', 'uuid', 'exists:users,id'],
            'address' => ['required', 'string', 'max:1000'],
            'scheduled_at' => ['required', 'date'],
            'status' => ['required', Rule::enum(HomeVisitStatus::class)],
            'notes' => ['nullable', 'string', 'max:2000'],
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['uuid', 'exists:services,id'],
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => __('ui.home_visits.validation.customer_required'),
            'customer_id.uuid' => __('ui.home_visits.validation.customer_invalid'),
            'customer_id.exists' => __('ui.home_visits.validation.customer_invalid'),
            'staff_id.uuid' => __('ui.home_visits.validation.staff_invalid'),
            'staff_id.exists' => __('ui.home_visits.validation.staff_invalid'),
            'address.required' => __('ui.home_visits.validation.address_required'),
            'scheduled_at.required' => __('ui.home_visits.validation.scheduled_at_required'),
            'scheduled_at.date' => __('ui.home_visits.validation.scheduled_at_invalid'),
            'status.required' => __('ui.home_visits.validation.status_required'),
            'service_ids.required' => __('ui.home_visits.validation.services_required'),
            'service_ids.min' => __('ui.home_visits.validation.services_required'),
            'service_ids.*.exists' => __('ui.home_visits.validation.services_invalid'),
        ];
    }
}
