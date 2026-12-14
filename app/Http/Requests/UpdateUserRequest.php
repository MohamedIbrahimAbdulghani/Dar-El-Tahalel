<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validates staff user update requests, including soft-deleted collision checks.
 */
class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('users.edit') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var User|null $targetUser */
        $targetUser = $this->route('user');
        $ignoreId = $targetUser?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($ignoreId)->whereNull('deleted_at'),
            ],
            'phone' => [
                'required',
                'string',
                'max:30',
                Rule::unique('users', 'phone')->ignore($ignoreId)->whereNull('deleted_at'),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['sometimes', 'boolean'],
            'role' => ['required', Rule::enum(UserRole::class)],
        ];
    }

    /**
     * Configure the validator to explicitly reject soft-deleted email or phone matches.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $email = $this->input('email');
            if (is_string($email) && $email !== '' && User::onlyTrashed()->where('email', $email)->exists()) {
                $validator->errors()->add('email', __('ui.users.validation.email_soft_deleted'));
            }

            $phone = $this->input('phone');
            if (is_string($phone) && $phone !== '' && User::onlyTrashed()->where('phone', $phone)->exists()) {
                $validator->errors()->add('phone', __('ui.users.validation.phone_soft_deleted'));
            }
        });
    }

    /**
     * Get custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('ui.users.validation.name_required'),
            'email.required' => __('ui.users.validation.email_required'),
            'email.email' => __('ui.users.validation.email_invalid'),
            'email.unique' => __('ui.users.validation.email_unique'),
            'phone.required' => __('ui.users.validation.phone_required'),
            'phone.unique' => __('ui.users.validation.phone_unique'),
            'password.min' => __('ui.users.validation.password_min'),
            'role.required' => __('ui.users.validation.role_required'),
        ];
    }
}
