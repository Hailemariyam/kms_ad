<?php

namespace App\Actions\Employee;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\HasDynamicDataTable;
use Illuminate\Support\Facades\DB;

class GetEmployeesIndexAction
{
    use HasDynamicDataTable;

    public function all()
    {
        $query = Employee::with([
            'department',
            'experiences',
            'projects',
            'employeeSkills',
            'achievements',
            'certifications',
            'education',
            'knowledgeSharing',
            'endorsementsReceived'
        ]);

        // Apply department filtering based on user role
        $query = $this->applyDepartmentFilter($query);

        return $query->orderBy('first_name', 'asc')->get();
    }

    public function getAllDepartments()
    {
        return Department::orderBy('name', 'asc')->pluck('name')->toArray();
    }

    public function paginated(Request $request)
    {
        $query = Employee::with([
            'department',
            'experiences',
            'projects',
            'employeeSkills',
            'achievements',
            'certifications',
            'education',
            'knowledgeSharing',
            'endorsementsReceived'
        ]);

        $query = $this->applyDepartmentFilter($query);

        // Apply search filter
        if ($request->has('search') && !empty(trim($request->search))) {
            $searchTerm = trim($request->search);

            $query->where(function ($q) use ($searchTerm) {
                $q->whereRaw("LOWER(first_name) LIKE LOWER(?)", ["%{$searchTerm}%"])
                    ->orWhereRaw("LOWER(last_name) LIKE LOWER(?)", ["%{$searchTerm}%"])
                    ->orWhereRaw("LOWER(email) LIKE LOWER(?)", ["%{$searchTerm}%"])
                    ->orWhereRaw("LOWER(position) LIKE LOWER(?)", ["%{$searchTerm}%"])
                    ->orWhereRaw("LOWER(CONCAT(first_name, ' ', last_name)) LIKE LOWER(?)", ["%{$searchTerm}%"]);
            });
        }

        // Apply department filter - now filter by department name through relationship
        if ($request->has('department') && !empty(trim($request->department))) {
            $departmentName = trim($request->department);
            $query->whereHas('department', function ($q) use ($departmentName) {
                $q->where('name', $departmentName);
            });
        }

        // Apply skill filter - use employeeSkills relationship instead
        if ($request->has('skill') && !empty(trim($request->skill))) {
            $skillTerm = trim($request->skill);
            $query->whereHas('employeeSkills', function ($q) use ($skillTerm) {
                $q->whereRaw('LOWER(skill_name) LIKE LOWER(?)', ["%{$skillTerm}%"]);
            });
        }

        // Manual pagination instead of using the trait
        $perPage = $request->input('perPage', 10);
        $page = $request->input('page', 1);

        $result = $query->paginate($perPage, ['*'], 'page', $page);
        return $result;
    }

    public function search(string $searchTerm, int $limit = 10, ?array $searchableColumns = null)
    {
        $model = new Employee();
        if ($searchableColumns === null) {
            $fillableColumns = $model->getFillable();
            $searchableColumns = array_filter($fillableColumns, function ($column) {
                return in_array($column, ['first_name', 'last_name', 'email', 'position', 'department']);
            });
            $searchableColumns = !empty($searchableColumns) ? $searchableColumns : ['first_name', 'last_name'];
        }
        $validatedColumns = $this->validateColumns($searchableColumns, $model);

        $query = Employee::where(function ($query) use ($searchTerm, $validatedColumns) {
            foreach ($validatedColumns as $column) {
                $query->orWhere($column, 'like', "%{$searchTerm}%");
            }
        });

        // Apply department filtering based on user role
        $query = $this->applyDepartmentFilter($query);

        return $query->limit($limit)->get();
    }

    public function active()
    {
        $query = Employee::orderBy('first_name', 'asc');

        $query = $this->applyDepartmentFilter($query);

        return $query->get();
    }

    /**
     * Apply department filtering based on authenticated user's role
     */
    private function applyDepartmentFilter($query)
    {
        $user = auth()->user();

        if (!$user) {
            return $query->whereNull('id'); // Return empty result if no user
        }

        // If user is admin, return all employees
        if ($user->hasRole('admin')) {
            return $query;
        }

        // If user is head, only return employees from their department
        if ($user->hasRole('head')) {
            $userEmployee = Employee::where('user_id', $user->id)->first();

            if ($userEmployee && $userEmployee->department_id) {
                logger()->info('Head user - filtering by department', [
                    'user_id' => $user->id,
                    'department_id' => $userEmployee->department_id,
                    'department_name' => $userEmployee->department->name ?? 'Unknown'
                ]);

                return $query->where('department_id', $userEmployee->department_id);
            } else {
                logger()->warning('Head user has no employee record or department', [
                    'user_id' => $user->id,
                    'has_employee_record' => !is_null($userEmployee),
                    'department_id' => $userEmployee->department_id ?? null
                ]);

                return $query->whereNull('id'); // Return empty if head has no department
            }
        }

        logger()->info('User has no appropriate role - returning empty result', [
            'user_id' => $user->id,
            'roles' => $user->getRoleNames()->toArray()
        ]);

        return $query->whereNull('id');
    }

    protected function validateColumns(array $columns, $model)
    {
        $fillable = $model->getFillable();
        return array_values(array_intersect($columns, $fillable));
    }

    public function getIndexData(Request $request): array
    {
        try {
            // Debug: Check if employees exist with similar names
            if ($request->has('search') && !empty(trim($request->search))) {
                $searchTerm = trim($request->search);
                $allEmployees = Employee::with('department')->select('first_name', 'last_name', 'email', 'department_id')->get();
                logger()->info('All Employees for Debug', [
                    'search_term' => $searchTerm,
                    'employees' => $allEmployees->map(function ($emp) {
                        return $emp->first_name . ' ' . $emp->last_name . ' (' . $emp->email . ')';
                    })->toArray()
                ]);
            }

            $employees = $this->paginated($request);
            $departments = $this->getAllDepartments();

            return [
                'success' => true,
                'employees' => $employees,
                'departments' => $departments,
            ];
        } catch (\Exception $e) {
            logger()->error('GetEmployeesIndexAction Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'employees' => collect(),
                'departments' => [],
            ];
        }
    }
}
