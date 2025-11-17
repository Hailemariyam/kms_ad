<?php

namespace App\Actions\Education;

use Illuminate\Http\Request;
use App\Models\Education;

class GetEducationIndexAction
{
    public function getIndexData(Request $request): array
    {
        try {
            $query = Education::with('employee');

            // Filter by department_id if user has an employee and department
            $user = $request->user();
            $departmentId = $user?->employee?->department_id;
            if ($departmentId) {
                $query->whereHas('employee', function ($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                });
            }

            // Add search if needed
            if ($search = $request->input('search')) {
                $query->where('degree', 'like', "%{$search}%");
            }
            $education = $query->paginate(15);
            return [
                'success' => true,
                'education' => $education,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'education' => collect(),
            ];
        }
    }
}
