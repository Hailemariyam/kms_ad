<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class EditEmployeeAction
{
    public function execute($id): array
    {
        try {
            $employee = Employee::with([
                'department',
                'experiences',
                'projects',
                'employeeSkills', // Changed from 'skills' to 'employeeSkills'
                'achievements',
                'certifications',
                'education',
                'knowledgeSharing',
                'endorsements' // Changed from 'endorsementsGiven', 'endorsementsReceived' to just 'endorsements'
            ])->findOrFail($id);
            return [
                'success' => true,
                'employee' => $employee,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
