<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEndorsementRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'employee_id' => 'sometimes|required|exists:employees,id',
            'skill_name' => 'sometimes|required|string|max:255', // Changed from skill_id to skill_name
            'endorsed_by' => 'sometimes|required|string|max:255', // Changed from exists:employees,id to string
            'endorsement_date' => 'nullable|date|before_or_equal:today',
            'endorsement_message' => 'nullable|string|max:1000', // Added optional message field
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required' => 'ሰራተኛ አስገባ',
            'employee_id.exists' => 'የተመረጠው ሰራተኛ አልተገኘም',
            'skill_name.required' => 'ክህሎት ስም ያስገቡ',
            'skill_name.string' => 'ክህሎት ስም ጽሁፍ መሆን አለበት',
            'skill_name.max' => 'ክህሎት ስም ከ255 ቃላት በታች መሆን አለበት',
            'endorsed_by.required' => 'የማረጋገጫ ሰጪ ስም ያስገቡ',
            'endorsed_by.string' => 'የማረጋገጫ ሰጪ ስም ጽሁፍ መሆን አለበት',
            'endorsed_by.max' => 'የማረጋገጫ ሰጪ ስም ከ255 ቃላት በታች መሆን አለበት',
            'endorsement_date.date' => 'ትክክለኛ ቀን ያስገቡ',
            'endorsement_date.before_or_equal' => 'የማረጋገጫ ቀን ወደፊት መሆን አይችልም',
            'endorsement_message.string' => 'ተጨማሪ መግለጫ ጽሁፍ መሆን አለበት',
            'endorsement_message.max' => 'ተጨማሪ መግለጫ ከ1000 ቃላት በታች መሆን አለበት',
        ];
    }
}
