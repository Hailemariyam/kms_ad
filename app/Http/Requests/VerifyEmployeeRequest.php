<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Public access
    }

    public function rules(): array
    {
        return [
            'employee_code' => 'required|string|min:3|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_code.required' => 'የሰራተኛ ኮድ ያስፈልጋል።',
            'employee_code.min' => 'የሰራተኛ ኮድ ቢያንስ 3 ቁምፊ መሆን አለበት።',
            'employee_code.max' => 'የሰራተኛ ኮድ ከ20 ቁምፊ የመብለጥ የለበትም።',
        ];
    }
}
