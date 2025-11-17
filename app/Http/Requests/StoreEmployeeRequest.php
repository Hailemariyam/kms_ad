<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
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
            // Basic employee fields - removed employee_code validation
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'email' => 'required|email|unique:employees,email|max:255',
            'phone' => 'nullable|string|max:255',
            'internal_extension' => 'nullable|string|max:255',
            'profile_picture' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'date_joined' => 'nullable|date',
            'linkedin' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'github' => 'nullable|string|max:255',
            'personal_website' => 'nullable|string|max:255',
            'languages' => 'nullable|string|max:255',
            'mentoring_interest' => 'nullable|string|max:5000',
            'availability_for_sharing' => 'boolean',

            // Employee Skills - matching StoreEmployeeSkillRequest
            'employee_skills' => 'nullable|array',
            'employee_skills.*.skill_id' => 'nullable|exists:skills,id',
            'employee_skills.*.proficiency_level' => 'nullable|in:Beginner,Intermediate,Advanced,Expert',
            'employee_skills.*.endorsements_count' => 'nullable|integer|min:0',

            // Experiences - matching StoreExperienceRequest  
            'experiences' => 'nullable|array',
            'experiences.*.job_title' => 'nullable|string|max:255', // Maps to position in DB
            'experiences.*.company' => 'nullable|string|max:255', // Maps to company_name in DB
            'experiences.*.start_date' => 'nullable|date',
            'experiences.*.end_date' => 'nullable|date|after_or_equal:experiences.*.start_date',
            'experiences.*.description' => 'nullable|string|max:5000',
            'experiences.*.responsibilities' => 'nullable|string|max:5000',

            // Achievements - matching StoreAchievementRequest
            'achievements' => 'nullable|array',
            'achievements.*.title' => 'nullable|string|max:255',
            'achievements.*.description' => 'nullable|string|max:5000',
            'achievements.*.date_achieved' => 'nullable|date|before_or_equal:today', // Use date_achieved to match frontend

            // Education - matching StoreEducationRequest
            'education' => 'nullable|array',
            'education.*.field_of_study' => 'nullable|string|max:255',
            'education.*.institution' => 'nullable|string|max:255',
            'education.*.graduation_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 10),

            // Certifications - matching StoreCertificationRequest
            'certifications' => 'nullable|array',
            'certifications.*.certification_name' => 'nullable|string|max:255',
            'certifications.*.issuing_organization' => 'nullable|string|max:255',
            'certifications.*.issue_date' => 'nullable|date',
            'certification_images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',

            // Endorsements - For employee create, we allow name input instead of employee_id
            'endorsements' => 'nullable|array',
            'endorsements.*.skill_id' => 'nullable|exists:skills,id',
            'endorsements.*.endorsed_by' => 'nullable|string|max:255', // Name instead of employee_id for create
            'endorsements.*.endorsement_date' => 'nullable|date|before_or_equal:today',

            // Knowledge Sharing - matching StoreKnowledgeSharingRequest  
            'knowledge_sharing' => 'nullable|array',
            'knowledge_sharing.*.document_title' => 'nullable|string|max:255',
            'knowledge_sharing.*.document_type' => 'nullable|string|max:100',
            'knowledge_sharing.*.link' => 'nullable|string|max:500|url',
            'knowledge_sharing.*.date_shared' => 'nullable|date',

            // Projects - matching StoreProjectRequest
            'projects' => 'nullable|array',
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

        $data = [];
        foreach ($jsonFields as $field) {
            if ($this->has($field)) {
                $value = $this->input($field);
                if (is_string($value)) {
                    $decoded = json_decode($value, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data[$field] = $decoded;
                    } else {
                        // If JSON decode fails, keep original value for validation to catch the error
                        $data[$field] = $value;
                    }
                } else {
                    // Already an array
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

            // Employee Skills validation messages
            'employee_skills.*.proficiency_level.in' => 'የክህሎት ደረጃ መሆን አለበት: Beginner, Intermediate, Advanced, Expert',

            // Experience validation messages
            'experiences.*.end_date.after_or_equal' => 'የመጨረሻ ቀን ከጀመሩበት ቀን በኋላ መሆን አለበት',

            // Achievement validation messages
            'achievements.*.date_achieved.before_or_equal' => 'የስኬት ቀን ወደፊት መሆን አይችልም',

            // Education validation messages
            'education.*.graduation_year.integer' => 'የጨረሱበት ዓመት ቁጥር መሆን አለበት',
            'education.*.graduation_year.max' => 'የጨረሱበት ዓመት ከወደፊት 10 ዓመት በላይ መሆን አይችልም',
            'education.*.graduation_year.min' => 'የጨረሱበት ዓመት ከ1900 በኋላ መሆን አለበት',

            // Certification validation messages
            'certification_images.*.image' => 'የምስክር ወረቀት ምስል ትክክለኛ ምስል መሆን አለበት',
            'certification_images.*.max' => 'የምስክር ወረቀት ምስል ከ2MB ያነስ መሆን አለበት',

            // Endorsement validation messages
            'endorsements.*.endorsement_date.before_or_equal' => 'የማረጋገጫ ቀን ወደፊት መሆን አይችልም',

            // Knowledge Sharing validation messages
            'knowledge_sharing.*.link.url' => 'እባክዎ ትክክለኛ ዩአርኤል ይሙሉ',
            'knowledge_sharing.*.document_type.max' => 'የእውቀት ዓይነት ከ100 ቃላት በታች መሆን አለበት',

            // Project validation messages
            'projects.*.end_date.after_or_equal' => 'የፕሮጀክት የመጨረሻ ቀን ከጀመሩበት ቀን በኋላ መሆን አለበት',
        ];
    }
}
