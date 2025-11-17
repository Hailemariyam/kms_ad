<?php

namespace App\Actions\Department;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShowHeadDepartmentAnalyticsAction
{
    /**
     * Get the authenticated user's department
     */
    private function getUserDepartment()
    {
        $user = auth()->user();

        // Get the user's employee record to find their department
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee || !$employee->department_id) {
            return null;
        }

        return $employee->department_id;
    }

    public function execute(Request $request): array
    {
        $departmentId = $this->getUserDepartment();

        if (!$departmentId) {
            return [
                'departments' => collect(),
                'statistics' => [
                    'total_departments' => 0,
                    'total_employees' => 0,
                    'departments_with_employees' => 0,
                    'departments_without_employees' => 0,
                    'average_employees_per_department' => 0,
                    'largest_department' => null,
                    'most_common_positions' => collect(),
                    'departments_by_size' => collect(),
                ],
                'error' => 'የእርስዎ የክፍል መረጃ አልተገኘም።'
            ];
        }

        $department = Department::where('id', $departmentId)
            ->withCount('employees')
            ->with(['employees' => function ($query) {
                $query->select('id', 'department_id', 'first_name', 'last_name', 'position', 'profile_picture', 'email', 'phone', 'date_joined')
                    ->orderBy('first_name');
            }])
            ->first();

        if (!$department) {
            return [
                'departments' => collect(),
                'statistics' => [
                    'total_departments' => 0,
                    'total_employees' => 0,
                    'departments_with_employees' => 0,
                    'departments_without_employees' => 0,
                    'average_employees_per_department' => 0,
                    'largest_department' => null,
                    'most_common_positions' => collect(),
                    'departments_by_size' => collect(),
                ],
                'error' => 'የክፍል መረጃ አልተገኘም።'
            ];
        }

        $departments = collect([
            [
                'id' => $department->id,
                'name' => $department->name,
                'description' => $department->description,
                'employees_count' => $department->employees_count,
                'employees' => $department->employees->map(function ($employee) {
                    return [
                        'id' => $employee->id,
                        'full_name' => $employee->first_name . ' ' . $employee->last_name,
                        'first_name' => $employee->first_name,
                        'last_name' => $employee->last_name,
                        'position' => $employee->position,
                        'profile_picture' => $employee->profile_picture,
                        'email' => $employee->email,
                        'phone' => $employee->phone,
                        'date_joined' => $employee->date_joined,
                    ];
                }),
                'positions' => $department->employees->groupBy('position')->map(function ($employees, $position) {
                    return [
                        'position' => $position,
                        'count' => $employees->count(),
                        'employees' => $employees->pluck('first_name', 'last_name')->values(),
                    ];
                })->values(),
            ]
        ]);

        // Get positions for this department only
        $mostCommonPositions = Employee::where('department_id', $departmentId)
            ->select('position', DB::raw('count(*) as count'))
            ->groupBy('position')
            ->orderBy('count', 'desc')
            ->take(5)
            ->get();

        $statistics = [
            'total_departments' => 1, // Only showing user's department
            'total_employees' => $department->employees_count,
            'departments_with_employees' => $department->employees_count > 0 ? 1 : 0,
            'departments_without_employees' => $department->employees_count > 0 ? 0 : 1,
            'average_employees_per_department' => $department->employees_count,
            'largest_department' => [
                'name' => $department->name,
                'employees_count' => $department->employees_count
            ],
            'most_common_positions' => $mostCommonPositions,
            'departments_by_size' => collect([
                [
                    'id' => $department->id,
                    'name' => $department->name,
                    'employees_count' => $department->employees_count
                ]
            ]),
        ];

        return [
            'departments' => $departments,
            'statistics' => $statistics,
        ];
    }

    public function executeForSingleDepartment($id = null): array
    {
        $departmentId = $this->getUserDepartment();

        if (!$departmentId) {
            return [
                'department' => null,
                'employees' => collect(),
                'statistics' => [
                    'total_employees' => 0,
                    'positions_breakdown' => collect(),
                    'recent_joiners' => collect(),
                    'employees_with_social' => 0,
                ],
                'error' => 'የእርስዎ የክፍል መረጃ አልተገኘም።'
            ];
        }

        // If an ID is provided, check if it matches the user's department
        if ($id && $id != $departmentId) {
            return [
                'department' => null,
                'employees' => collect(),
                'statistics' => [
                    'total_employees' => 0,
                    'positions_breakdown' => collect(),
                    'recent_joiners' => collect(),
                    'employees_with_social' => 0,
                ],
                'error' => 'እርስዎ የሌላ ክፍል መረጃ ማየት አይችሉም።'
            ];
        }

        $department = Department::with(['employees' => function ($query) {
            $query->select('id', 'department_id', 'first_name', 'last_name', 'position', 'profile_picture', 'email', 'phone', 'date_joined', 'linkedin', 'facebook', 'twitter', 'github', 'personal_website')
                ->orderBy('first_name');
        }])->find($departmentId);

        if (!$department) {
            return [
                'department' => null,
                'employees' => collect(),
                'statistics' => [
                    'total_employees' => 0,
                    'positions_breakdown' => collect(),
                    'recent_joiners' => collect(),
                    'employees_with_social' => 0,
                ],
                'error' => 'የክፍል መረጃ አልተገኘም።'
            ];
        }

        $employees = $department->employees->map(function ($employee) {
            return [
                'id' => $employee->id,
                'full_name' => $employee->first_name . ' ' . $employee->last_name,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'position' => $employee->position,
                'profile_picture' => $employee->profile_picture,
                'email' => $employee->email,
                'phone' => $employee->phone,
                'date_joined' => $employee->date_joined,
                'social_links' => [
                    'linkedin' => $employee->linkedin,
                    'facebook' => $employee->facebook,
                    'twitter' => $employee->twitter,
                    'github' => $employee->github,
                    'personal_website' => $employee->personal_website,
                ],
            ];
        });

        $totalEmployees = $employees->count();

        $statistics = [
            'total_employees' => $totalEmployees,
            'positions_breakdown' => $employees->groupBy('position')->map(function ($employees, $position) use ($totalEmployees) {
                return [
                    'position' => $position,
                    'count' => $employees->count(),
                    'percentage' => $totalEmployees > 0 ? round(($employees->count() / $totalEmployees) * 100, 1) : 0,
                ];
            })->values(),
            'recent_joiners' => $employees->sortByDesc('date_joined')->take(5),
            'employees_with_social' => $employees->filter(function ($employee) {
                return !empty(array_filter($employee['social_links']));
            })->count(),
        ];

        return [
            'department' => [
                'id' => $department->id,
                'name' => $department->name,
                'description' => $department->description,
                'created_at' => $department->created_at,
                'updated_at' => $department->updated_at,
            ],
            'employees' => $employees,
            'statistics' => $statistics,
        ];
    }
}
