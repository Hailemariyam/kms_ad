<?php

namespace App\Actions\Department;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShowDepartmentAnalyticsAction
{
    public function execute(Request $request): array
    {
        $departments = Department::withCount('employees')
            ->with(['employees' => function ($query) {
                $query->select('id', 'department_id', 'first_name', 'last_name', 'position', 'profile_picture', 'email', 'phone', 'date_joined')
                    ->orderBy('first_name');
            }])
            ->orderBy('name')
            ->get()
            ->map(function ($department) {
                return [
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
                ];
            });

        $statistics = [
            'total_departments' => Department::count(),
            'total_employees' => Employee::count(),
            'departments_with_employees' => Department::has('employees')->count(),
            'departments_without_employees' => Department::doesntHave('employees')->count(),
            'average_employees_per_department' => round(Employee::count() / max(Department::count(), 1), 2),
            'largest_department' => Department::withCount('employees')->orderBy('employees_count', 'desc')->first(),
            'most_common_positions' => Employee::select('position', DB::raw('count(*) as count'))
                ->groupBy('position')
                ->orderBy('count', 'desc')
                ->take(5)
                ->get(),
            'departments_by_size' => Department::withCount('employees')
                ->orderBy('employees_count', 'desc')
                ->get(['id', 'name', 'employees_count'])
                ->take(10),
        ];

        return [
            'departments' => $departments,
            'statistics' => $statistics,
        ];
    }

    public function executeForSingleDepartment($id): array
    {
        $department = Department::with(['employees' => function ($query) {
            $query->select('id', 'department_id', 'first_name', 'last_name', 'position', 'profile_picture', 'email', 'phone', 'date_joined', 'linkedin', 'facebook', 'twitter', 'github', 'personal_website')
                ->orderBy('first_name');
        }])->findOrFail($id);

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

        $statistics = [
            'total_employees' => $employees->count(),
            'positions_breakdown' => $employees->groupBy('position')->map(function ($employees, $position) {
                return [
                    'position' => $position,
                    'count' => $employees->count(),
                    'percentage' => round(($employees->count() / max($employees->count(), 1)) * 100, 1),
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
