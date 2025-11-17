<?php

namespace App\Actions\Employee;

use App\Models\Employee;
use App\Models\EmployeeSkill;
use App\Models\Experience;
use App\Models\Achievement;
use App\Models\Education;
use App\Models\Certification;
use App\Models\Endorsement;
use App\Models\KnowledgeSharing;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class UpdateEmployeeAction
{
    public function execute(string $id, array $data, ?UploadedFile $profilePicture = null, array $certificationImages = [], bool $deleteProfilePicture = false): array
    {
        try {
            return DB::transaction(function () use ($id, $data, $profilePicture, $certificationImages, $deleteProfilePicture) {
                Log::info('UpdateEmployeeAction - Received data:', $data);
                Log::info('UpdateEmployeeAction - Profile picture operations:', [
                    'delete_flag' => $deleteProfilePicture,
                    'has_new_picture' => !is_null($profilePicture),
                    'new_picture_name' => $profilePicture ? $profilePicture->getClientOriginalName() : null
                ]);

                $employee = Employee::findOrFail($id);
                Log::info('Current employee profile picture:', [
                    'current_picture' => $employee->profile_picture
                ]);

                // Handle profile picture operations
                if ($deleteProfilePicture) {
                    Log::info('🗑️ Deleting profile picture...');
                    // Delete existing profile picture
                    if ($employee->profile_picture) {
                        $deleted = Storage::disk('public')->delete($employee->profile_picture);
                        Log::info('Profile picture deletion result:', [
                            'file_path' => $employee->profile_picture,
                            'deleted' => $deleted
                        ]);
                    }
                    $data['profile_picture'] = null;
                    Log::info('✅ Profile picture set to null in data');
                } elseif ($profilePicture) {
                    Log::info('📁 Uploading new profile picture...');
                    // Upload new profile picture and delete old one
                    if ($employee->profile_picture) {
                        Storage::disk('public')->delete($employee->profile_picture);
                        Log::info('Old profile picture deleted:', ['file_path' => $employee->profile_picture]);
                    }
                    $data['profile_picture'] = $profilePicture->store('employees', 'public');
                    Log::info('New profile picture uploaded:', ['file_path' => $data['profile_picture']]);
                } else {
                    // Preserve existing profile picture by removing it from update data
                    unset($data['profile_picture']);
                    Log::info('Profile picture preserved (no changes)');
                }

                // Extract related data
                $employeeSkills = $data['employee_skills'] ?? [];
                $experiences = $data['experiences'] ?? [];
                $achievements = $data['achievements'] ?? [];
                $education = $data['education'] ?? [];
                $certifications = $data['certifications'] ?? [];
                $endorsements = $data['endorsements'] ?? [];
                $knowledgeSharing = $data['knowledge_sharing'] ?? [];
                $projects = $data['projects'] ?? [];

                // Remove related data from main employee data
                unset(
                    $data['employee_skills'],
                    $data['experiences'],
                    $data['achievements'],
                    $data['education'],
                    $data['certifications'],
                    $data['endorsements'],
                    $data['knowledge_sharing'],
                    $data['projects']
                );

                // Update employee basic information
                $employee->update($data);
                Log::info('Employee updated - new profile picture value:', [
                    'employee_id' => $employee->id,
                    'profile_picture' => $employee->fresh()->profile_picture
                ]);

                // Update related records
                $this->updateEmployeeSkills($employee->id, $employeeSkills);
                $this->updateExperiences($employee->id, $experiences);
                $this->updateAchievements($employee->id, $achievements);
                $this->updateEducation($employee->id, $education);
                $this->updateCertifications($employee->id, $certifications, $certificationImages);
                $this->updateEndorsements($employee->id, $endorsements);
                $this->updateKnowledgeSharing($employee->id, $knowledgeSharing);
                $this->updateProjects($employee->id, $projects);

                return [
                    'success' => true,
                    'message' => 'Employee and all related data updated successfully',
                    'employee' => $employee->fresh()
                ];
            });
        } catch (\Exception $e) {
            Log::error('UpdateEmployeeAction error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return [
                'success' => false,
                'message' => 'Failed to update employee: ' . $e->getMessage()
            ];
        }
    }

    private function updateEmployeeSkills(int $employeeId, array $skills): void
    {
        // Get existing skill IDs
        $existingIds = collect($skills)->pluck('id')->filter()->toArray();

        // Delete skills that are no longer present
        EmployeeSkill::where('employee_id', $employeeId)
            ->whereNotIn('id', $existingIds)
            ->delete();

        // Update or create skills
        foreach ($skills as $skill) {
            if (!empty($skill['skill_id'])) {
                if (isset($skill['id'])) {
                    // Update existing
                    EmployeeSkill::where('id', $skill['id'])->update([
                        'skill_id' => $skill['skill_id'],
                        'proficiency_level' => $skill['proficiency_level'] ?? '',
                        'endorsements_count' => $skill['endorsements_count'] ?? 0,
                    ]);
                } else {
                    // Create new
                    EmployeeSkill::create([
                        'employee_id' => $employeeId,
                        'skill_id' => $skill['skill_id'],
                        'proficiency_level' => $skill['proficiency_level'] ?? '',
                        'endorsements_count' => $skill['endorsements_count'] ?? 0,
                    ]);
                }
            }
        }
    }

    private function updateExperiences(int $employeeId, array $experiences): void
    {
        $existingIds = collect($experiences)->pluck('id')->filter()->toArray();

        Experience::where('employee_id', $employeeId)
            ->whereNotIn('id', $existingIds)
            ->delete();

        foreach ($experiences as $experience) {
            if (!empty($experience['job_title'])) {
                $experienceData = [
                    'position' => $experience['job_title'], // Map to DB field
                    'company_name' => $experience['company'] ?? '',
                    'start_date' => $experience['start_date'] ?: null,
                    'end_date' => $experience['end_date'] ?: null,
                    // Remove description field as it doesn't exist in the table
                    'responsibilities' => $experience['responsibilities'] ?? '',
                ];

                if (isset($experience['id'])) {
                    Experience::where('id', $experience['id'])->update($experienceData);
                } else {
                    Experience::create(array_merge($experienceData, ['employee_id' => $employeeId]));
                }
            }
        }
    }

    private function updateAchievements(int $employeeId, array $achievements): void
    {
        $existingIds = collect($achievements)->pluck('id')->filter()->toArray();

        Achievement::where('employee_id', $employeeId)
            ->whereNotIn('id', $existingIds)
            ->delete();

        foreach ($achievements as $achievement) {
            if (!empty($achievement['title'])) {
                $achievementData = [
                    'title' => $achievement['title'],
                    'description' => $achievement['description'] ?? '',
                    'date_awarded' => $achievement['date_achieved'] ?: null, // Map field name
                ];

                if (isset($achievement['id'])) {
                    Achievement::where('id', $achievement['id'])->update($achievementData);
                } else {
                    Achievement::create(array_merge($achievementData, ['employee_id' => $employeeId]));
                }
            }
        }
    }

    private function updateEducation(int $employeeId, array $educationData): void
    {
        $existingIds = collect($educationData)->pluck('id')->filter()->toArray();

        Education::where('employee_id', $employeeId)
            ->whereNotIn('id', $existingIds)
            ->delete();

        foreach ($educationData as $edu) {
            if (!empty($edu['field_of_study']) || !empty($edu['institution'])) {
                $eduData = [
                    'field_of_study' => $edu['field_of_study'] ?? '',
                    'institution' => $edu['institution'] ?? '',
                    'graduation_year' => $edu['graduation_year'] ?: null,
                ];

                if (isset($edu['id'])) {
                    Education::where('id', $edu['id'])->update($eduData);
                } else {
                    Education::create(array_merge($eduData, ['employee_id' => $employeeId]));
                }
            }
        }
    }

    private function updateCertifications(int $employeeId, array $certifications, array $certificationImages): void
    {
        $existingIds = collect($certifications)->pluck('id')->filter()->toArray();

        Certification::where('employee_id', $employeeId)
            ->whereNotIn('id', $existingIds)
            ->delete();

        foreach ($certifications as $index => $cert) {
            if (!empty($cert['certification_name'])) {
                $certData = [
                    'certification_name' => $cert['certification_name'],
                    'issuing_organization' => $cert['issuing_organization'] ?? '',
                    'issue_date' => $cert['issue_date'] ?: null,
                ];

                // Handle image upload
                if (isset($certificationImages[$index])) {
                    $certData['image'] = $certificationImages[$index]->store('certifications', 'public');
                }

                if (isset($cert['id'])) {
                    Certification::where('id', $cert['id'])->update($certData);
                } else {
                    Certification::create(array_merge($certData, ['employee_id' => $employeeId]));
                }
            }
        }
    }

    private function updateEndorsements(int $employeeId, array $endorsements): void
    {
        $existingIds = collect($endorsements)->pluck('id')->filter()->toArray();

        Endorsement::where('employee_id', $employeeId)
            ->whereNotIn('id', $existingIds)
            ->delete();

        foreach ($endorsements as $endorsement) {
            if (!empty($endorsement['skill_id'])) {
                $endorsementData = [
                    'skill_id' => $endorsement['skill_id'],
                    'endorsed_by' => $endorsement['endorsed_by'] ?? '', // Store as name for employee edit
                    'endorsement_date' => $endorsement['endorsement_date'] ?: null,
                ];

                if (isset($endorsement['id'])) {
                    Endorsement::where('id', $endorsement['id'])->update($endorsementData);
                } else {
                    Endorsement::create(array_merge($endorsementData, ['employee_id' => $employeeId]));
                }
            }
        }
    }

    private function updateKnowledgeSharing(int $employeeId, array $knowledgeSharing): void
    {
        $existingIds = collect($knowledgeSharing)->pluck('id')->filter()->toArray();

        KnowledgeSharing::where('employee_id', $employeeId)
            ->whereNotIn('id', $existingIds)
            ->delete();

        foreach ($knowledgeSharing as $knowledge) {
            if (!empty($knowledge['document_title'])) {
                $knowledgeData = [
                    'document_title' => $knowledge['document_title'],
                    'document_type' => $knowledge['document_type'] ?? '',
                    'link' => $knowledge['link'] ?? '',
                    'date_shared' => $knowledge['date_shared'] ?: null,
                ];

                if (isset($knowledge['id'])) {
                    KnowledgeSharing::where('id', $knowledge['id'])->update($knowledgeData);
                } else {
                    KnowledgeSharing::create(array_merge($knowledgeData, ['employee_id' => $employeeId]));
                }
            }
        }
    }

    private function updateProjects(int $employeeId, array $projects): void
    {
        $existingIds = collect($projects)->pluck('id')->filter()->toArray();

        Project::where('employee_id', $employeeId)
            ->whereNotIn('id', $existingIds)
            ->delete();

        foreach ($projects as $project) {
            if (!empty($project['project_name'])) {
                $projectData = [
                    'project_name' => $project['project_name'],
                    'description' => $project['description'] ?? '',
                    'role' => $project['role'] ?? '',
                    'start_date' => $project['start_date'] ?: null,
                    'end_date' => $project['end_date'] ?: null,
                    'outcome' => $project['outcome'] ?? '',
                ];

                if (isset($project['id'])) {
                    Project::where('id', $project['id'])->update($projectData);
                } else {
                    Project::create(array_merge($projectData, ['employee_id' => $employeeId]));
                }
            }
        }
    }
}
