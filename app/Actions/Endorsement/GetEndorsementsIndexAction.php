<?php

namespace App\Actions\Endorsement;

use Illuminate\Http\Request;
use App\Models\Endorsement;
use App\HasDynamicDataTable;

class GetEndorsementsIndexAction
{
    use HasDynamicDataTable;

    public function all()
    {
        return Endorsement::with('employee')->orderBy('created_at', 'desc')->get();
    }

    public function paginated(Request $request)
    {
        $query = Endorsement::with('employee'); // Remove 'endorsedBy' relationship
        // Filter by department_id if user has an employee and department
        $user = $request->user();
        $departmentId = $user?->employee?->department_id;
        if ($departmentId) {
            $query->whereHas('employee', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        $model = new Endorsement();
        return $this->buildPaginatedQuery($query, $request, $model);
    }

    public function search(string $searchTerm, int $limit = 10, ?array $searchableColumns = null)
    {
        $model = new Endorsement();
        if ($searchableColumns === null) {
            $fillableColumns = $model->getFillable();
            $searchableColumns = array_filter($fillableColumns, function ($column) {
                return in_array($column, ['skill_name', 'endorsed_by']);
            });
            $searchableColumns = !empty($searchableColumns) ? $searchableColumns : ['skill_name'];
        }
        $validatedColumns = $this->validateColumns($searchableColumns, $model);
        return Endorsement::where(function ($query) use ($searchTerm, $validatedColumns) {
            foreach ($validatedColumns as $column) {
                $query->orWhere($column, 'like', "%{$searchTerm}%");
            }
        })->limit($limit)->get();
    }

    public function active()
    {
        return Endorsement::orderBy('created_at', 'asc')->get();
    }

    public function getIndexData(Request $request): array
    {
        try {
            $endorsements = $this->paginated($request);
            return [
                'success' => true,
                'endorsements' => $endorsements,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'endorsements' => collect(),
            ];
        }
    }
}
