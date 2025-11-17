<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->user()->id),
                Rule::unique('employees', 'email')->ignore($this->user()->employee?->id),
            ],
            'phone' => ['nullable', 'string', 'max:255'],
            'internal_extension' => ['nullable', 'string', 'max:255'],
            'linkedin' => ['nullable', 'string', 'max:255'],
            'facebook' => ['nullable', 'string', 'max:255'],
            'twitter' => ['nullable', 'string', 'max:255'],
            'github' => ['nullable', 'string', 'max:255'],
            'personal_website' => ['nullable', 'string', 'max:255'],
            'languages' => ['nullable', 'string', 'max:255'],
            'mentoring_interest' => ['nullable', 'string', 'max:5000'],
            'availability_for_sharing' => ['boolean'],
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'ስም አስፈላጊ ነው።',
            'last_name.required' => 'የአባት ስም አስፈላጊ ነው።',
            'email.required' => 'ኢሜይል አድራሻ አስፈላጊ ነው።',
            'email.email' => 'ትክክለኛ ኢሜይል አድራሻ ያስገቡ።',
            'email.unique' => 'ይህ ኢሜይል አድራሻ ቀደም ሲል ተወስዷል።',
        ];
    }
}
