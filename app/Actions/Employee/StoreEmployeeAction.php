<?php

namespace App\Actions\Employee;

use App\Models\Employee;
use App\Models\User;
use App\Models\EmployeeSkill;
use App\Models\Experience;
use App\Models\Achievement;
use App\Models\Education;
use App\Models\Certification;
use App\Models\Endorsement;
use App\Models\KnowledgeSharing;
use App\Models\Project;
use App\Services\EmployeeCodeGenerator;
use App\Notifications\UserAccountCreated;
use App\Notifications\EmployeeCodeAssigned;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class StoreEmployeeAction
{
    public function execute(array $data, ?UploadedFile $profilePicture = null, array $certificationImages = []): array
    {
        try {
            return DB::transaction(function () use ($data, $profilePicture, $certificationImages) {
                Log::info('🚀 StoreEmployeeAction - Starting employee creation with data:', [
                    'email' => $data['email'] ?? 'NO_EMAIL',
                    'first_name' => $data['first_name'] ?? 'NO_NAME',
                    'last_name' => $data['last_name'] ?? 'NO_LASTNAME'
                ]);

                // Check email configuration first
                $this->checkEmailConfiguration();

                // Generate employee code
                $employeeCode = EmployeeCodeGenerator::generate();
                $data['employee_code'] = $employeeCode;
                Log::info('📋 Generated employee code:', ['code' => $employeeCode]);

                // Handle profile picture upload
                if ($profilePicture) {
                    $data['profile_picture'] = $profilePicture->store('employees', 'public');
                    Log::info('📸 Profile picture uploaded:', ['path' => $data['profile_picture']]);
                }

                // Convert boolean values properly
                $data['availability_for_sharing'] = isset($data['availability_for_sharing'])
                    ? (bool) $data['availability_for_sharing']
                    : false;

                // Extract and remove related data before creating employee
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

                // Create employee
                $employee = Employee::create($data);
                Log::info('👤 Employee created successfully:', [
                    'id' => $employee->id,
                    'email' => $employee->email,
                    'employee_code' => $employee->employee_code
                ]);

                // Determine if user should have system access based on registering user's role
                $authenticatedUser = Auth::user();
                $shouldCreateUserAccount = false;
                $roleToAssign = null;

                Log::info('🔍 Checking authenticated user roles:', [
                    'user_id' => $authenticatedUser->id,
                    'user_email' => $authenticatedUser->email,
                    'all_roles' => $authenticatedUser->getRoleNames()->toArray(),
                    'has_admin_role' => $authenticatedUser->hasRole('admin'),
                    'has_head_role' => $authenticatedUser->hasRole('head'),
                    'has_employee_role' => $authenticatedUser->hasRole('employee'),
                ]);

                if ($authenticatedUser->hasRole('admin')) {
                    // Admin is registering a head - create user account
                    $shouldCreateUserAccount = true;
                    $roleToAssign = 'head';
                    Log::info('👑 Admin registering head - will create user account');
                } elseif ($authenticatedUser->hasRole('head')) {
                    // Head is registering regular employee - no user account
                    $shouldCreateUserAccount = false;
                    Log::info('👥 Head registering employee - no user account needed');
                } else {
                    // If user doesn't have admin or head role, check if they should be treated as admin
                    // This might happen during seeding or initial setup
                    if ($authenticatedUser->id === 1 || $authenticatedUser->email === 'admin@example.com') {
                        $shouldCreateUserAccount = true;
                        $roleToAssign = 'head';
                        Log::info('🔧 System admin (ID:1 or admin@example.com) registering head - will create user account');
                    } else {
                        // Default case - no user account for regular employees
                        $shouldCreateUserAccount = false;
                        Log::info('👤 Default case - no user account for regular employee');
                    }
                }

                $user = null;
                $password = null;

                // Create User account only for those who need system access
                if ($shouldCreateUserAccount) {
                    $password = Str::random(12); // Generate random password
                    Log::info('🔐 Generated password for user:', ['length' => strlen($password)]);

                    $user = User::create([
                        'email' => $employee->email,
                        'password' => Hash::make($password),
                        'email_verified_at' => now(), // Auto-verify for employees
                    ]);

                    // Link user to employee
                    $employee->update(['user_id' => $user->id]);

                    Log::info('🔗 User account created and linked:', [
                        'user_id' => $user->id,
                        'employee_id' => $employee->id,
                        'email' => $user->email
                    ]);

                    // Assign role to the user
                    if (class_exists('\Spatie\Permission\Models\Role') && $roleToAssign) {
                        try {
                            $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => $roleToAssign]);
                            $user->assignRole($role);
                            Log::info('✅ Role assigned successfully:', [
                                'role' => $role->name,
                                'assigned_by' => $authenticatedUser->email,
                                'assigned_to' => $user->email
                            ]);
                        } catch (\Exception $roleError) {
                            Log::warning('⚠️ Failed to assign role, but continuing:', ['error' => $roleError->getMessage()]);
                        }
                    }
                } else {
                    Log::info('📝 Employee created without user account - regular employee');
                }

                // Create related records
                $this->createEmployeeSkills($employee->id, $employeeSkills);
                $this->createExperiences($employee->id, $experiences);
                $this->createAchievements($employee->id, $achievements);
                $this->createEducation($employee->id, $education);
                $this->createCertifications($employee->id, $certifications, $certificationImages);
                $this->createEndorsements($employee->id, $endorsements);
                $this->createKnowledgeSharing($employee->id, $knowledgeSharing);
                $this->createProjects($employee->id, $projects);

                Log::info('📊 All related records created successfully');

                // Send notifications only if user account was created
                $emailsSent = false;
                if ($shouldCreateUserAccount && $user && $password) {
                    $emailsSent = $this->sendNotifications($employee, $user, $password);
                } else {
                    // Send only employee code notification for regular employees
                    $emailsSent = $this->sendEmployeeCodeNotification($employee);
                }

                return [
                    'success' => true,
                    'message' => $shouldCreateUserAccount
                        ? ($emailsSent
                            ? 'Employee created successfully and credentials sent via email'
                            : 'Employee created successfully but email notifications failed')
                        : ($emailsSent
                            ? 'Employee created successfully and employee code sent via email'
                            : 'Employee created successfully but email notification failed'),
                    'employee' => $employee->fresh(),
                    'employee_code' => $employeeCode,
                    'user_id' => $user ? $user->id : null,
                    'has_user_account' => $shouldCreateUserAccount,
                    'emails_sent' => $emailsSent
                ];
            });
        } catch (\Exception $e) {
            Log::error('❌ StoreEmployeeAction CRITICAL ERROR:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to create employee: ' . $e->getMessage()
            ];
        }
    }

    private function checkEmailConfiguration(): void
    {
        Log::info('📧 Checking email configuration:', [
            'mail_mailer' => config('mail.default'),
            'mail_host' => config('mail.mailers.smtp.host'),
            'mail_port' => config('mail.mailers.smtp.port'),
            'mail_username' => config('mail.mailers.smtp.username'),
            'mail_from_address' => config('mail.from.address'),
            'mail_from_name' => config('mail.from.name'),
            'app_env' => config('app.env'),
            'log_channel' => config('logging.default')
        ]);
    }

    private function sendNotifications(Employee $employee, User $user, string $password): bool
    {
        try {
            Log::info('📮 Starting notification process:', [
                'employee_email' => $employee->email,
                'employee_id' => $employee->id,
                'user_id' => $user->id
            ]);

            // Send UserAccountCreated notification SYNCHRONOUSLY
            try {
                Log::info('📤 Sending UserAccountCreated notification...');

                $userNotification = new UserAccountCreated($user, $password, $employee);

                // Send directly via Mail facade to avoid queue issues
                Mail::send('emails.credential', [
                    'email' => $user->email,
                    'password' => $password,
                    'employee' => $employee
                ], function ($message) use ($employee) {
                    $message->to($employee->email)
                        ->subject('የመለያ መረጃዎች - Account Credentials');
                });

                Log::info('✅ UserAccountCreated sent via Mail::send');
            } catch (\Exception $userNotifError) {
                Log::error('❌ UserAccountCreated notification FAILED:', [
                    'error' => $userNotifError->getMessage(),
                    'trace' => $userNotifError->getTraceAsString()
                ]);
                throw $userNotifError;
            }

            // Send EmployeeCodeAssigned notification SYNCHRONOUSLY
            try {
                Log::info('📤 Sending EmployeeCodeAssigned notification...');

                Mail::send('emails.employee-code', [
                    'employee' => $employee
                ], function ($message) use ($employee) {
                    $message->to($employee->email)
                        ->subject('የሰራተኛ መለያ ቁጥር - Employee Code Assigned');
                });

                Log::info('✅ EmployeeCodeAssigned sent via Mail::send');
            } catch (\Exception $codeNotifError) {
                Log::error('❌ EmployeeCodeAssigned notification FAILED:', [
                    'error' => $codeNotifError->getMessage(),
                    'trace' => $codeNotifError->getTraceAsString()
                ]);
                throw $codeNotifError;
            }

            Log::info('🎉 All notifications sent successfully to:', ['email' => $employee->email]);
            return true;
        } catch (\Exception $emailError) {
            Log::error('💥 COMPLETE EMAIL FAILURE:', [
                'message' => $emailError->getMessage(),
                'file' => $emailError->getFile(),
                'line' => $emailError->getLine(),
                'employee_email' => $employee->email,
                'trace' => $emailError->getTraceAsString()
            ]);

            // Log credentials to file as emergency fallback
            $this->logCredentialsToFile($employee, $user, $password);

            return false;
        }
    }

    private function logCredentialsToFile(Employee $employee, User $user, string $password): void
    {
        try {
            $credentialsLog = [
                'timestamp' => now()->toDateTimeString(),
                'employee_id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'name' => $employee->first_name . ' ' . $employee->last_name,
                'email' => $employee->email,
                'password' => $password,
                'position' => $employee->position,
                'department' => $employee->department->name ?? 'N/A'
            ];

            Storage::disk('local')->append(
                'employee_credentials.log',
                json_encode($credentialsLog, JSON_PRETTY_PRINT) . "\n" . str_repeat('-', 50) . "\n"
            );

            Log::info('💾 Credentials logged to file as fallback:', [
                'employee_email' => $employee->email,
                'file_path' => 'storage/app/employee_credentials.log'
            ]);
        } catch (\Exception $logError) {
            Log::error('💥 Even file logging failed:', ['error' => $logError->getMessage()]);
        }
    }

    private function createEmployeeSkills(int $employeeId, array $skills): void
    {
        foreach ($skills as $skill) {
            if (!empty($skill['skill_name'])) {
                EmployeeSkill::create([
                    'employee_id' => $employeeId,
                    'skill_name' => $skill['skill_name'],
                    'proficiency_level' => $skill['proficiency_level'] ?? '',
                    'endorsements_count' => $skill['endorsements_count'] ?? 0,
                ]);
            }
        }
    }

    private function createExperiences(int $employeeId, array $experiences): void
    {
        foreach ($experiences as $experience) {
            if (!empty($experience['job_title'])) {
                Experience::create([
                    'employee_id' => $employeeId,
                    'position' => $experience['job_title'],
                    'company_name' => $experience['company'] ?? '',
                    'start_date' => $experience['start_date'] ?: null,
                    'end_date' => $experience['end_date'] ?: null,
                    'description' => $experience['description'] ?? '',
                    'responsibilities' => $experience['responsibilities'] ?? '',
                ]);
            }
        }
    }

    private function createAchievements(int $employeeId, array $achievements): void
    {
        foreach ($achievements as $achievement) {
            if (!empty($achievement['title'])) {
                Achievement::create([
                    'employee_id' => $employeeId,
                    'title' => $achievement['title'],
                    'description' => $achievement['description'] ?? '',
                    'date_awarded' => $achievement['date_achieved'] ?: null,
                ]);
            }
        }
    }

    private function createEducation(int $employeeId, array $education): void
    {
        foreach ($education as $edu) {
            if (!empty($edu['field_of_study']) || !empty($edu['institution'])) {
                Education::create([
                    'employee_id' => $employeeId,
                    'field_of_study' => $edu['field_of_study'] ?? '',
                    'institution' => $edu['institution'] ?? '',
                    'graduation_year' => $edu['graduation_year'] ?? '',
                ]);
            }
        }
    }

    private function createCertifications(int $employeeId, array $certifications, array $images): void
    {
        foreach ($certifications as $index => $certification) {
            if (!empty($certification['certification_name'])) {
                $imagePath = null;
                if (isset($images[$index])) {
                    $imagePath = $images[$index]->store('certifications', 'public');
                }

                Certification::create([
                    'employee_id' => $employeeId,
                    'certification_name' => $certification['certification_name'],
                    'issuing_organization' => $certification['issuing_organization'] ?? '',
                    'issue_date' => $certification['issue_date'] ?: null,
                    'image' => $imagePath,
                ]);
            }
        }
    }

    private function createEndorsements(int $employeeId, array $endorsements): void
    {
        foreach ($endorsements as $endorsement) {
            if (!empty($endorsement['skill_name'])) {
                Endorsement::create([
                    'employee_id' => $employeeId,
                    'skill_name' => $endorsement['skill_name'],
                    'endorsed_by' => $endorsement['endorsed_by'] ?? '',
                    'endorsement_date' => $endorsement['endorsement_date'] ?: null,
                    'endorsement_message' => $endorsement['endorsement_message'] ?? '',
                ]);
            }
        }
    }

    private function createKnowledgeSharing(int $employeeId, array $knowledgeSharing): void
    {
        foreach ($knowledgeSharing as $knowledge) {
            if (!empty($knowledge['document_title'])) {
                KnowledgeSharing::create([
                    'employee_id' => $employeeId,
                    'document_title' => $knowledge['document_title'],
                    'document_type' => $knowledge['document_type'] ?? '',
                    'link' => $knowledge['link'] ?? '',
                    'date_shared' => $knowledge['date_shared'] ?: null,
                ]);
            }
        }
    }

    private function createProjects(int $employeeId, array $projects): void
    {
        foreach ($projects as $project) {
            if (!empty($project['project_name'])) {
                Project::create([
                    'employee_id' => $employeeId,
                    'project_name' => $project['project_name'],
                    'description' => $project['description'] ?? '',
                    'role' => $project['role'] ?? '',
                    'start_date' => $project['start_date'] ?: null,
                    'end_date' => $project['end_date'] ?: null,
                    'outcome' => $project['outcome'] ?? '',
                ]);
            }
        }
    }

    private function sendEmployeeCodeNotification(Employee $employee): bool
    {
        try {
            Log::info('📮 Starting employee code notification for regular employee:', [
                'employee_email' => $employee->email,
                'employee_id' => $employee->id
            ]);

            // Send only EmployeeCodeAssigned notification for regular employees
            Mail::send('emails.employee-code', [
                'employee' => $employee
            ], function ($message) use ($employee) {
                $message->to($employee->email)
                    ->subject('የሰራተኛ መለያ ቁጥር - Employee Code Assigned');
            });

            Log::info('✅ Employee code notification sent successfully to:', ['email' => $employee->email]);
            return true;
        } catch (\Exception $emailError) {
            Log::error('💥 Employee code notification failed:', [
                'message' => $emailError->getMessage(),
                'employee_email' => $employee->email,
                'trace' => $emailError->getTraceAsString()
            ]);
            return false;
        }
    }
}
