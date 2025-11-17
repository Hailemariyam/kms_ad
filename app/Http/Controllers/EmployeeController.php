<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Actions\Employee\CreateEmployeeAction;
use App\Actions\Employee\StoreEmployeeAction;
use App\Actions\Employee\EditEmployeeAction;
use App\Actions\Employee\UpdateEmployeeAction;
use App\Actions\Employee\DestroyEmployeeAction;
use App\Actions\Employee\BulkDestroyEmployeeAction;
use App\Actions\Employee\GetEmployeesIndexAction;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeCollection;
use App\Models\Department;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class EmployeeController extends Controller
{
    public function index(Request $request, GetEmployeesIndexAction $action)
    {
        $data = $action->getIndexData($request);

        if (!$data['success']) {
            return Inertia::render('Employees/Index', [
                'employees' => new EmployeeCollection(collect()),
                'error' => $data['error'],
            ]);
        }

        $employeesCollection = new EmployeeCollection($data['employees']);

        return Inertia::render('Employees/Index', [
            'employees' => $employeesCollection,
        ]);
    }

    public function create(CreateEmployeeAction $action)
    {
        $departments = Department::all();
        $user = auth()->user();
        $userRole = $user ? $user->getRoleNames()->first() : null;
        $data = $action->execute();
        return Inertia::render('Employees/Create', [
            'departments' => $departments,
        ]);
    }

    public function store(StoreEmployeeRequest $request, StoreEmployeeAction $action)
    {
       
        $profilePicture = $request->file('profile_picture') ?: $request->file('profile_picture_file');

        // Get certification images
        $certificationImages = [];
        if ($request->hasFile('certification_images')) {
            $certificationImages = $request->file('certification_images');
        }

        $result = $action->execute($request->validated(), $profilePicture, $certificationImages);

        if ($result['success']) {
            return redirect()->route('employees.index')
                ->with('success', 'Employee created successfully. Employee code has been sent to their email address.');
        }
        return redirect()->back()
            ->withInput()
            ->with('error', $result['message']);
    }

    public function edit(string $id, EditEmployeeAction $action)
    {
        // Enhanced validation to prevent image files and other invalid IDs
        if (
            !is_numeric($id) ||
            strpos($id, '.') !== false ||
            strlen($id) > 10 || // Reasonable max length for an ID
            preg_match('/[^0-9]/', $id) // Only allow digits
        ) {
            Log::warning('Invalid employee ID attempted:', [
                'id' => $id,
                'user_agent' => request()->userAgent(),
                'ip' => request()->ip(),
                'referer' => request()->header('referer')
            ]);

            // If it looks like an image request, return 404 instead of redirect
            if (preg_match('/\.(png|jpg|jpeg|gif|svg|webp)$/i', $id)) {
                abort(404, 'File not found');
            }

            return redirect()->route('employees.index')
                ->with('error', 'Invalid employee ID provided.');
        }

        // Convert to integer to ensure it's a valid ID
        $employeeId = (int) $id;
        if ($employeeId <= 0) {
            return redirect()->route('employees.index')
                ->with('error', 'Invalid employee ID provided.');
        }

        $departments = Department::all();

        $data = $action->execute($id);
        if (!$data['success']) {
            return redirect()->route('employees.index')
                ->with('error', $data['message']);
        }

        // Load all related data for comprehensive editing
        $employee = $data['employee'];
        $employee->load([
            'employeeSkills', // Changed from 'employeeSkills.skill' since we don't have skill relationship
            'experiences',
            'achievements',
            'education',
            'certifications',
            'endorsements', // Removed .skill since we simplified endorsements
            'knowledgeSharing',
            'projects'
        ]);

        return Inertia::render('Employees/Edit', array_merge($data, [
            'departments' => $departments,
            'employee' => [
                // Basic employee data
                'id' => $employee->id,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'position' => $employee->position,
                'department_id' => $employee->department_id,
                'email' => $employee->email,
                'phone' => $employee->phone,
                'internal_extension' => $employee->internal_extension,
                'profile_picture' => $employee->profile_picture,
                'date_joined' => $employee->date_joined,
                'linkedin' => $employee->linkedin,
                'facebook' => $employee->facebook,
                'twitter' => $employee->twitter,
                'github' => $employee->github,
                'personal_website' => $employee->personal_website,
                'languages' => $employee->languages,
                'mentoring_interest' => $employee->mentoring_interest,
                'availability_for_sharing' => $employee->availability_for_sharing,

                // Related data - Updated to match simplified structure
                'employee_skills' => $employee->employeeSkills->map(function ($skill) {
                    return [
                        'id' => $skill->id,
                        'skill_name' => $skill->skill_name, // Use skill_name directly
                        'proficiency_level' => $skill->proficiency_level,
                        'endorsements_count' => $skill->endorsements_count,
                    ];
                }),
                'experiences' => $employee->experiences->map(function ($exp) {
                    return [
                        'id' => $exp->id,
                        'job_title' => $exp->position, // Map DB field to form field
                        'company' => $exp->company_name,
                        'start_date' => $exp->start_date,
                        'end_date' => $exp->end_date,
                        'description' => $exp->description ?? '',
                        'responsibilities' => $exp->responsibilities ?? '',
                    ];
                }),
                'achievements' => $employee->achievements->map(function ($achievement) {
                    return [
                        'id' => $achievement->id,
                        'title' => $achievement->title,
                        'description' => $achievement->description ?? '',
                        'date_achieved' => $achievement->date_awarded, // Map DB field
                    ];
                }),
                'education' => $employee->education->map(function ($edu) {
                    return [
                        'id' => $edu->id,
                        'field_of_study' => $edu->field_of_study ?? '',
                        'institution' => $edu->institution ?? '',
                        'graduation_year' => $edu->graduation_year ?? '',
                    ];
                }),
                'certifications' => $employee->certifications->map(function ($cert) {
                    return [
                        'id' => $cert->id,
                        'certification_name' => $cert->certification_name ?? '',
                        'issuing_organization' => $cert->issuing_organization ?? '',
                        'issue_date' => $cert->issue_date ?? '',
                        'existing_image' => $cert->image ?? '',
                        'image' => null,
                    ];
                }),
                'endorsements' => $employee->endorsements->map(function ($endorsement) {
                    return [
                        'id' => $endorsement->id,
                        'skill_name' => $endorsement->skill_name, // Use skill_name directly
                        'endorsed_by' => $endorsement->endorsed_by ?? '',
                        'endorsement_date' => $endorsement->endorsement_date ?? '',
                        'endorsement_message' => $endorsement->endorsement_message ?? '', // Add message field
                    ];
                }),
                'knowledge_sharing' => $employee->knowledgeSharing->map(function ($knowledge) {
                    return [
                        'id' => $knowledge->id,
                        'document_title' => $knowledge->document_title ?? '',
                        'document_type' => $knowledge->document_type ?? '',
                        'link' => $knowledge->link ?? '',
                        'date_shared' => $knowledge->date_shared ?? '',
                    ];
                }),
                'projects' => $employee->projects->map(function ($project) {
                    return [
                        'id' => $project->id,
                        'project_name' => $project->project_name ?? '',
                        'description' => $project->description ?? '',
                        'role' => $project->role ?? '',
                        'start_date' => $project->start_date ?? '',
                        'end_date' => $project->end_date ?? '',
                        'outcome' => $project->outcome ?? '',
                    ];
                }),
            ]
        ]));
    }

    public function update(UpdateEmployeeRequest $request, string $id, UpdateEmployeeAction $action)
    {
        // Check for profile picture
        $profilePicture = $request->file('profile_picture');

        // Check if we should delete the profile picture - handle both string and boolean values
        $deleteProfilePictureRaw = $request->input('delete_profile_picture');
        $deleteProfilePicture = in_array($deleteProfilePictureRaw, ['1', 'true', true, 1], true);

        Log::info('Delete profile picture processing:', [
            'raw_value' => $deleteProfilePictureRaw,
            'processed_value' => $deleteProfilePicture
        ]);

        // Get certification images
        $certificationImages = [];
        if ($request->hasFile('certification_images')) {
            $certificationImages = $request->file('certification_images');
        }

        $result = $action->execute($id, $request->validated(), $profilePicture, $certificationImages, $deleteProfilePicture);

        if ($result['success']) {
            return redirect()->route('employees.index')
                ->with('success', $result['message']);
        }
        return redirect()->back()
            ->withInput()
            ->with('error', $result['message']);
    }

    public function destroy(string $id, DestroyEmployeeAction $action)
    {
        $result = $action->execute($id);
        return redirect()->route('employees.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function bulkDestroy(Request $request, BulkDestroyEmployeeAction $action)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:employees,id',
        ]);
        $result = $action->execute($request->input('ids'));
        return redirect()->route('employees.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }
}
