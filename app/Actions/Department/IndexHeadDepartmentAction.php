<?php

namespace App\Actions\Department;

use App\HasDynamicDataTable;
use App\Http\Resources\DepartmentCollection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Department;
use App\Models\Employee;

class IndexHeadDepartmentAction
{
    use HasDynamicDataTable;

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

    public function all()
    {
        $departmentId = $this->getUserDepartment();

        if (!$departmentId) {
            return collect();
        }

        $query = Department::where('id', $departmentId);
        return $query->orderBy('name', 'asc')->get();
    }

    public function paginated(Request $request): LengthAwarePaginator
    {
        $departmentId = $this->getUserDepartment();

        if (!$departmentId) {
            // Return empty paginated result
            return new LengthAwarePaginator(
                collect(),
                0,
                $request->get('per_page', 10),
                1,
                ['path' => $request->url()]
            );
        }

        $query = Department::where('id', $departmentId);
        $model = new Department();
        return $this->buildPaginatedQuery($query, $request, $model);
    }

    public function search(string $searchTerm, int $limit = 10, ?array $searchableColumns = null)
    {
        $departmentId = $this->getUserDepartment();

        if (!$departmentId) {
            return collect();
        }

        $model = new Department();

        if ($searchableColumns === null) {
            $fillableColumns = $model->getFillable();
            $searchableColumns = array_filter($fillableColumns, function ($column) {
                return in_array($column, ['name', 'title', 'slug', 'description', 'content', 'email']);
            });
            $searchableColumns = !empty($searchableColumns) ? $searchableColumns : ['name'];
        }

        $validatedColumns = $this->validateColumns($searchableColumns, $model);

        return Department::where('id', $departmentId)
            ->where(function ($query) use ($searchTerm, $validatedColumns) {
                foreach ($validatedColumns as $column) {
                    $query->orWhere($column, 'like', "%{$searchTerm}%");
                }
            })
            ->limit($limit)
            ->get();
    }

    /**
     * Get department data with employees for the authenticated user's department
     */
    public function getIndexData(Request $request): array
    {
        try {
            $departmentId = $this->getUserDepartment();

            if (!$departmentId) {
                return [
                    'success' => false,
                    'error' => 'የእርስዎ የክፍል መረጃ አልተገኘም።',
                    'departments' => collect(),
                    'employees' => collect(),
                ];
            }

            // Get the department with employees
            $department = Department::with(['employees' => function ($query) {
                $query->with(['user', 'skills', 'experiences', 'projects'])
                    ->orderBy('first_name');
            }])->find($departmentId);

            if (!$department) {
                return [
                    'success' => false,
                    'error' => 'የክፍል መረጃ አልተገኘም።',
                    'departments' => collect(),
                    'employees' => collect(),
                ];
            }

            return [
                'success' => true,
                'department' => [
                    'id' => $department->id,
                    'name' => $department->name,
                    'description' => $department->description,
                    'employees_count' => $department->employees->count(),
                ],
                'employees' => $department->employees->map(function ($employee) {
                    return [
                        'id' => $employee->id,
                        'full_name' => $employee->first_name . ' ' . $employee->last_name,
                        'first_name' => $employee->first_name,
                        'last_name' => $employee->last_name,
                        'position' => $employee->position,
                        'email' => $employee->email,
                        'phone' => $employee->phone,
                        'profile_picture' => $employee->profile_picture,
                        'date_joined' => $employee->date_joined,
                        'skills_count' => $employee->skills->count(),
                        'experiences_count' => $employee->experiences->count(),
                        'projects_count' => $employee->projects->count(),
                        'created_at' => $employee->created_at,
                        'updated_at' => $employee->updated_at,
                    ];
                }),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'የክፍል መረጃ ማግኘት አልተቻለም: ' . $e->getMessage(),
                'departments' => collect(),
                'employees' => collect(),
            ];
        }
    }

    /**
     * Get department statistics for the authenticated user's department
     */
    public function getDepartmentStatistics(): array
    {
        try {
            $departmentId = $this->getUserDepartment();

            if (!$departmentId) {
                return [
                    'success' => false,
                    'error' => 'የእርስዎ የክፍል መረጃ አልተገኘም።',
                    'statistics' => [],
                ];
            }

            $department = Department::with('employees')->find($departmentId);

            if (!$department) {
                return [
                    'success' => false,
                    'error' => 'የክፍል መረጃ አልተገኘም།',
                    'statistics' => [],
                ];
            }

            $employees = $department->employees;

            // Calculate positions distribution
            $positionsCount = $employees->groupBy('position')->map->count();
            $positions = $positionsCount->map(function ($count, $position) {
                return [
                    'position' => $position,
                    'count' => $count,
                ];
            })->values();

            // Calculate experience levels
            $experienceLevels = $employees->map(function ($employee) {
                $yearsExperience = $employee->experiences->count();
                if ($yearsExperience <= 2) return 'Junior';
                if ($yearsExperience <= 5) return 'Mid-level';
                return 'Senior';
            })->groupBy(function ($level) {
                return $level;
            })->map->count();

            return [
                'success' => true,
                'statistics' => [
                    'department_name' => $department->name,
                    'total_employees' => $employees->count(),
                    'positions_distribution' => $positions,
                    'experience_levels' => $experienceLevels,
                    'avg_projects_per_employee' => $employees->count() > 0
                        ? round($employees->sum(fn($e) => $e->projects->count()) / $employees->count(), 1)
                        : 0,
                    'total_skills' => $employees->sum(fn($e) => $e->skills->count()),
                    'recent_joiners' => $employees->filter(function ($employee) {
                        return $employee->date_joined &&
                            now()->diffInMonths($employee->date_joined) <= 6;
                    })->count(),
                ],
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'የክፍል ስታትስቲክስ ማግኘት አልተቻለም: ' . $e->getMessage(),
                'statistics' => [],
            ];
        }
    }
}
