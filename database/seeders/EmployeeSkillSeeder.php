<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmployeeSkill;
use App\Models\Employee;

class EmployeeSkillSeeder extends Seeder
{
    public function run(): void
    {
        // Common skills to use
        $skillNames = [
            'PHP',
            'Laravel',
            'Vue.js',
            'JavaScript',
            'MySQL',
            'Project Management',
            'Communication',
            'Leadership',
            'Problem Solving',
            'Team Collaboration',
            'Data Analysis',
            'Quality Assurance',
            'Customer Service',
            'Technical Documentation',
            'System Administration'
        ];

        $proficiencyLevels = ['Beginner', 'Intermediate', 'Advanced', 'Expert'];

        // Get all employees
        $employees = Employee::all();

        foreach ($employees as $employee) {
            // Each employee gets 3-6 random skills
            $numberOfSkills = rand(3, 6);
            $selectedSkills = array_rand(array_flip($skillNames), $numberOfSkills);

            if (!is_array($selectedSkills)) {
                $selectedSkills = [$selectedSkills];
            }

            foreach ($selectedSkills as $skillName) {
                EmployeeSkill::create([
                    'employee_id' => $employee->id,
                    'skill_name' => $skillName,
                    'proficiency_level' => $proficiencyLevels[array_rand($proficiencyLevels)],
                    'endorsements_count' => rand(0, 10),
                ]);
            }
        }

        echo "Employee skills seeded successfully.\n";
    }
}
