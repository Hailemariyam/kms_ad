<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\EmployeeSkill;
use App\Models\Endorsement;
use Carbon\Carbon;

class EndorsementSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::all();
        $employeeSkills = EmployeeSkill::all();

        // Common endorser names for more realistic data
        $endorserNames = [
            'John Smith',
            'Jane Doe',
            'Mike Johnson',
            'Sarah Wilson',
            'David Brown',
            'Lisa Anderson',
            'Chris Taylor',
            'Emily Davis',
            'Robert Miller',
            'Jessica Garcia',
            'Michael Rodriguez',
            'Ashley Martinez'
        ];

        // Sample endorsement messages
        $endorsementMessages = [
            'Excellent technical skills and great team player.',
            'Outstanding performance in project delivery.',
            'Strong problem-solving abilities and attention to detail.',
            'Demonstrates leadership qualities and mentors junior team members.',
            'Consistently delivers high-quality work on time.',
            'Great communication skills and collaborative approach.',
            'Innovative thinking and creative solutions.',
            'Reliable and professional in all interactions.',
        ];

        foreach ($employeeSkills as $employeeSkill) {
            // Create 0-3 endorsements per employee skill
            $endorsementCount = rand(0, 3);

            for ($i = 0; $i < $endorsementCount; $i++) {
                $randomEndorser = $endorserNames[array_rand($endorserNames)];
                $randomMessage = $endorsementMessages[array_rand($endorsementMessages)];

                Endorsement::create([
                    'employee_id' => $employeeSkill->employee_id,
                    'skill_name' => $employeeSkill->skill_name, // Use skill_name directly
                    'endorsed_by' => $randomEndorser, // Use endorser name directly
                    'endorsement_date' => Carbon::now()->subYears(rand(0, 2))->subMonths(rand(0, 11))->format('Y-m-d'),
                    'endorsement_message' => $randomMessage, // Add endorsement message
                ]);
            }
        }

        // Update endorsement counts in employee_skills table
        foreach ($employeeSkills as $employeeSkill) {
            $count = Endorsement::where('employee_id', $employeeSkill->employee_id)
                ->where('skill_name', $employeeSkill->skill_name) // Use skill_name instead of skill_id
                ->count();

            $employeeSkill->update(['endorsements_count' => $count]);
        }
    }
}
