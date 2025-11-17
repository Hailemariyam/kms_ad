<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeSkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'sometimes|required|exists:employees,id',
            'skill_name' => 'sometimes|required|string|max:255', // Changed from skill_id to skill_name
            'proficiency_level' => 'nullable|string|in:Beginner,Intermediate,Advanced,Expert',
            'endorsements_count' => 'nullable|integer|min:0',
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
            'proficiency_level.in' => 'የክህሎት ደረጃ መሆን አለበት: Beginner, Intermediate, Advanced, Expert',
            'endorsements_count.integer' => 'የማረጋገጫዎች ቁጥር ቁጥር መሆን አለበት',
            'endorsements_count.min' => 'የማረጋገጫዎች ቁጥር 0 ወይም ከዚያ በላይ መሆን አለበት',
        ];
    }
}
