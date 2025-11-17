<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Employee;
use App\Models\Department;
use App\Services\EmployeeCodeGenerator;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = \App\Models\User::create([
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $user->assignRole('admin');

        // If creating employee records in this seeder, add employee_code generation
        if (method_exists($this, 'createEmployees') || strpos(file_get_contents(__FILE__), 'Employee::create') !== false) {
      
            Employee::create([
                'employee_code' => EmployeeCodeGenerator::generate(),
                'first_name' => 'Admin',
                'last_name' => 'User',
                'position' => 'Administrator',
                'department_id' => null,
                'email' => 'admin@gmail.com',
                'phone' => null,
                'internal_extension' => null,
                'profile_picture' => null,
                'date_joined' => now(),
                'linkedin' => null,
                'facebook' => null,
                'twitter' => null,
                'github' => null,
                'personal_website' => null,
                'languages' => 'English',
                'mentoring_interest' => null,
                'availability_for_sharing' => true,
                'user_id' => $user->id,
            ]);
        }
    }
}
