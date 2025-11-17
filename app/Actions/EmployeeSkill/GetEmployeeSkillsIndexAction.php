<?php

namespace App\Actions\EmployeeSkill;

use Illuminate\Http\Request;
use App\Models\EmployeeSkill;
use App\HasDynamicDataTable;

class GetEmployeeSkillsIndexAction
{
    use HasDynamicDataTable;

    public function all()
    {
        // Apply department filtering based on user role
        $query = EmployeeSkill::with(['employee.department']);
        $query = $this->applyDepartmentFilter($query);

        return $query->orderBy('proficiency_level', 'desc')->get();
    }

    public function paginated(Request $request)
    {
        $query = EmployeeSkill::with(['employee.department']);

        // Apply department filtering based on user role
        $query = $this->applyDepartmentFilter($query);

        // Apply search filter
        if ($request->has('search') && !empty(trim($request->search))) {
            $searchTerm = trim($request->search);
            $query->where(function ($q) use ($searchTerm) {
                $q->whereRaw("LOWER(skill_name) LIKE LOWER(?)", ["%{$searchTerm}%"])
                    ->orWhereRaw("LOWER(proficiency_level) LIKE LOWER(?)", ["%{$searchTerm}%"])
                    ->orWhereHas('employee', function ($empQuery) use ($searchTerm) {
                        $empQuery->whereRaw("LOWER(CONCAT(first_name, ' ', last_name)) LIKE LOWER(?)", ["%{$searchTerm}%"])
                            ->orWhereRaw("LOWER(position) LIKE LOWER(?)", ["%{$searchTerm}%"]);
                    });
            });
        }

        // Apply sorting
        $sortField = $request->input('sort_field', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortField, $sortOrder);

        // Manual pagination
        $perPage = $request->input('perPage', 10);
        $page = $request->input('page', 1);

        return $query->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Apply department filtering based on authenticated user's role
     */
    private function applyDepartmentFilter($query)
    {
        $user = auth()->user();

        if (!$user) {
            return $query->whereNull('employee_skills.id'); // Return empty result if no user
        }

        // If user is admin, return all employee skills
        if ($user->hasRole('admin')) {
            return $query;
        }

        // If user is head, only return employee skills from their department
        if ($user->hasRole('head')) {
            // Get the user's employee record to find their department
            $userEmployee = \App\Models\Employee::where('user_id', $user->id)->first();

            if ($userEmployee && $userEmployee->department_id) {
                return $query->whereHas('employee', function ($q) use ($userEmployee) {
                    $q->where('department_id', $userEmployee->department_id);
                });
            } else {
                return $query->whereNull('employee_skills.id'); // Return empty if head has no department
            }
        }

        // For other roles or no role, return empty result
        return $query->whereNull('employee_skills.id');
    }

    public function search(string $searchTerm, int $limit = 10, ?array $searchableColumns = null)
    {
        $model = new EmployeeSkill();
        if ($searchableColumns === null) {
            $searchableColumns = ['skill_name', 'proficiency_level'];
        }
        $validatedColumns = $this->validateColumns($searchableColumns, $model);

        $query = EmployeeSkill::where(function ($query) use ($searchTerm, $validatedColumns) {
            foreach ($validatedColumns as $column) {
                $query->orWhere($column, 'like', "%{$searchTerm}%");
            }
        });

        // Apply department filtering
        $query = $this->applyDepartmentFilter($query);

        return $query->limit($limit)->get();
    }

    public function active()
    {
        $query = EmployeeSkill::with(['employee.department'])->orderBy('created_at', 'asc');

        // Apply department filtering
        $query = $this->applyDepartmentFilter($query);

        return $query->get();
    }

    protected function validateColumns(array $columns, $model)
    {
        $fillable = $model->getFillable();
        return array_values(array_intersect($columns, $fillable));
    }

    public function getIndexData(Request $request): array
    {
        try {
            $employeeSkills = $this->paginated($request);

            return [
                'success' => true,
                'employeeSkills' => $employeeSkills,
            ];
        } catch (\Exception $e) {
            logger()->error('GetEmployeeSkillsIndexAction Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'employeeSkills' => collect()->paginate(10), // Return empty paginated collection
            ];
        }
    }
}
