<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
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
        $employeeId = is_object($this->route('employee')) ? $this->route('employee')->id : $this->route('employee');

        return [
            // Basic employee fields
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'position' => 'sometimes|required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('employees')->ignore($employeeId),
                'max:255'
            ],
            'phone' => 'nullable|string|max:255',
            'internal_extension' => 'nullable|string|max:255',
            'profile_picture' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'delete_profile_picture' => 'nullable|in:0,1,true,false',
            'date_joined' => 'nullable|date',
            'linkedin' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'github' => 'nullable|string|max:255',
            'personal_website' => 'nullable|string|max:255',
            'languages' => 'nullable|string|max:255',
            'mentoring_interest' => 'nullable|string|max:5000',
            'availability_for_sharing' => 'required|in:0,1,true,false', // Accept string representations

            // Employee Skills - same validation as StoreEmployeeRequest
            'employee_skills' => 'nullable|array',
            'employee_skills.*.id' => 'nullable|integer|exists:employee_skills,id',
            'employee_skills.*.skill_id' => 'nullable|exists:skills,id',
            'employee_skills.*.proficiency_level' => 'nullable|in:Beginner,Intermediate,Advanced,Expert',
            'employee_skills.*.endorsements_count' => 'nullable|integer|min:0',

            // Experiences
            'experiences' => 'nullable|array',
            'experiences.*.id' => 'nullable|integer|exists:experiences,id',
            'experiences.*.job_title' => 'nullable|string|max:255',
            'experiences.*.company' => 'nullable|string|max:255',
            'experiences.*.start_date' => 'nullable|date',
            'experiences.*.end_date' => 'nullable|date|after_or_equal:experiences.*.start_date',
            'experiences.*.responsibilities' => 'nullable|string|max:5000',

            // Achievements
            'achievements' => 'nullable|array',
            'achievements.*.id' => 'nullable|integer|exists:achievements,id',
            'achievements.*.title' => 'nullable|string|max:255',
            'achievements.*.description' => 'nullable|string|max:5000',
            'achievements.*.date_achieved' => 'nullable|date|before_or_equal:today',

            // Education
            'education' => 'nullable|array',
            'education.*.id' => 'nullable|integer|exists:education,id',
            'education.*.field_of_study' => 'nullable|string|max:255',
            'education.*.institution' => 'nullable|string|max:255',
            'education.*.graduation_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 10),

            // Certifications
            'certifications' => 'nullable|array',
            'certifications.*.id' => 'nullable|integer|exists:certifications,id',
            'certifications.*.certification_name' => 'nullable|string|max:255',
            'certifications.*.issuing_organization' => 'nullable|string|max:255',
            'certifications.*.issue_date' => 'nullable|date',
            'certification_images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',

            // Endorsements
            'endorsements' => 'nullable|array',
            'endorsements.*.id' => 'nullable|integer|exists:endorsements,id',
            'endorsements.*.skill_id' => 'nullable|exists:skills,id',
            'endorsements.*.endorsed_by' => 'nullable|string|max:255',
            'endorsements.*.endorsement_date' => 'nullable|date|before_or_equal:today',

            // Knowledge Sharing - Fix the table name here
            'knowledge_sharing' => 'nullable|array',
            'knowledge_sharing.*.id' => 'nullable|integer|exists:knowledge_sharings,id', // Changed from knowledge_sharing to knowledge_sharings
            'knowledge_sharing.*.document_title' => 'nullable|string|max:255',
            'knowledge_sharing.*.document_type' => 'nullable|string|max:100',
            'knowledge_sharing.*.link' => 'nullable|string|max:500|url',
            'knowledge_sharing.*.date_shared' => 'nullable|date',

            // Projects
            'projects' => 'nullable|array',
            'projects.*.id' => 'nullable|integer|exists:projects,id',
            'projects.*.project_name' => 'nullable|string|max:255',
            'projects.*.description' => 'nullable|string|max:5000',
            'projects.*.role' => 'nullable|string|max:255',
            'projects.*.start_date' => 'nullable|date',
            'projects.*.end_date' => 'nullable|date|after_or_equal:projects.*.start_date',
            'projects.*.outcome' => 'nullable|string|max:5000',
        ];
    }

    protected function prepareForValidation()
    {
        // Add comprehensive logging for debugging
        \Log::info('🔍 UpdateEmployeeRequest - Raw request data:', [
            'delete_profile_picture' => $this->input('delete_profile_picture'),
            'availability_for_sharing' => $this->input('availability_for_sharing'),
            'has_delete_flag' => $this->has('delete_profile_picture'),
            'all_keys' => array_keys($this->all())
        ]);

        // Convert string boolean values to proper format
        $data = [];

        // Handle availability_for_sharing conversion
        if ($this->has('availability_for_sharing')) {
            $value = $this->input('availability_for_sharing');
            if (is_string($value)) {
                $data['availability_for_sharing'] = in_array($value, ['1', 'true'], true) ? '1' : '0';
            }
        }

        // Convert JSON strings to arrays for validation
        $jsonFields = [
            'employee_skills',
            'experiences',
            'achievements',
            'education',
            'certifications',
            'endorsements',
            'knowledge_sharing',
            'projects'
        ];

        foreach ($jsonFields as $field) {
            if ($this->has($field)) {
                $value = $this->input($field);
                if (is_string($value)) {
                    $decoded = json_decode($value, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data[$field] = $decoded;
                    } else {
                        $data[$field] = $value;
                    }
                } else {
                    $data[$field] = $value;
                }
            }
        }

        if (!empty($data)) {
            $this->merge($data);
        }
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'ስም ያስገቡ',
            'last_name.required' => 'የአባት ስም ያስገቡ',
            'position.required' => 'የሥራ ሃላፊነት ያስገቡ',
            'email.required' => 'ኢሜይል ያስገቡ',
            'email.email' => 'የተሳሳተ ኢሜል',
            'email.unique' => 'ይህ ኢሜይል አስቀድሞ ተመዝግቧል',
            'department_id.exists' => 'የተመረጠው የስራ ክፍል አልተገኘም',
            'profile_picture.image' => 'የፕሮፋይል ምስል ትክክለኛ ምስል መሆን አለበት',
            'profile_picture.max' => 'የፕሮፋይል ምስል ከ2MB ያነስ መሆን አለበት',

            // Related data validation messages (same as StoreEmployeeRequest)
            'employee_skills.*.proficiency_level.in' => 'የክህሎት ደረጃ መሆን አለበት: Beginner, Intermediate, Advanced, Expert',
            'experiences.*.end_date.after_or_equal' => 'የመጨረሻ ቀን ከጀመሩበት ቀን በኋላ መሆን አለበት',
            'achievements.*.date_achieved.before_or_equal' => 'የስኬት ቀን ወደፊት መሆን አይችልም',
            'education.*.graduation_year.max' => 'የጨረሱበት ዓመት ከወደፊት 10 ዓመት በላይ መሆን አይችልም',
            'education.*.graduation_year.min' => 'የጨረሱበት ዓመት ከ1900 በኋላ መሆን አለበት',
            'endorsements.*.endorsement_date.before_or_equal' => 'የማረጋገጫ ቀን ወደፊት መሆን አይችልም',
            'knowledge_sharing.*.link.url' => 'እባክዎ ትክክለኛ ዩአርኤል ይሙሉ',
            'projects.*.end_date.after_or_equal' => 'የፕሮጀክት የመጨረሻ ቀን ከጀመሩበት ቀን በኋላ መሆን አለበት',
        ];
    }
}
