<?php

namespace App\Actions\Experience;

use App\Models\Experience;
use App\Models\Employee;

class EditExperienceAction
{
    public function execute(string $id)
    {
        $experience = Experience::find($id);
        if (!$experience) {
            return ['success' => false, 'message' => 'Experience not found.'];
        }

        // Get employees with department relationship
        $employees = Employee::with('department')
            ->select('id', 'first_name', 'last_name', 'position', 'department_id')
            ->get()
            ->map(function ($e) {
                $e->name = trim(($e->first_name ?? '') . ' ' . ($e->last_name ?? ''));
                $e->department_name = $e->department ? $e->department->name : null;
                return $e;
            })
            ->sortBy('name')
            ->values();

        return [
            'success' => true, 
            'experience' => $experience,
            'employees' => $employees
        ];
    }
}
