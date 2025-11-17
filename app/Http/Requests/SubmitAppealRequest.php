<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAppealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Public access
    }

    public function rules(): array
    {
        return [
            'employee_code' => 'required|string|max:50|exists:employees,employee_code',
            'appeal_title' => 'required|string|min:5|max:255',
            'appeal_description' => 'required|string|min:20|max:2000',
            'email' => 'required|email|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_code.required' => 'የሰራተኛ ኮድ ያስፈልጋል።',
            'employee_code.exists' => 'የሰራተኛ ኮድ አልተገኘም።',
            'employee_code.max' => 'የሰራተኛ ኮድ ከ50 ቁምፊ የመብለጥ የለበትም።',
            'appeal_title.required' => 'የአቤቱታ ርዕስ ያስፈልጋል።',
            'appeal_title.min' => 'የአቤቱታ ርዕስ ቢያንስ 5 ቁምፊ መሆን አለበት።',
            'appeal_title.max' => 'የአቤቱታ ርዕስ ከ255 ቁምፊ የመብለጥ የለበትም።',
            'appeal_description.required' => 'የአቤቱታ ዝርዝር ያስፈልጋል።',
            'appeal_description.min' => 'የአቤቱታ ዝርዝር ቢያንስ 20 ቁምፊ መሆን አለበት።',
            'appeal_description.max' => 'የአቤቱታ ዝርዝር ከ2000 ቁምፊ የመብለጥ የለበትም።',
            'email.required' => 'የኢሜል አድራሻ ያስፈልጋል።',
            'email.email' => 'ትክክለኛ የኢሜል አድራሻ ያስገቡ።',
            'email.max' => 'የኢሜል አድራሻ ከ255 ቁምፊ የመብለጥ የለበትም።',
        ];
    }
}
