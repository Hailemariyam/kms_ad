<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Employee;
use App\Services\EmployeeCodeGenerator;

return new class extends Migration
{
    public function up(): void
    {
        // First make the field nullable temporarily
        Schema::table('employees', function (Blueprint $table) {
            $table->string('employee_code')->nullable()->change();
        });

        // Generate codes for existing employees that don't have one
        $employeesWithoutCodes = Employee::whereNull('employee_code')->get();

        foreach ($employeesWithoutCodes as $employee) {
            $employee->update([
                'employee_code' => EmployeeCodeGenerator::generate()
            ]);
        }

        // Make the field required again
        Schema::table('employees', function (Blueprint $table) {
            $table->string('employee_code')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        // Make field nullable in rollback
        Schema::table('employees', function (Blueprint $table) {
            $table->string('employee_code')->nullable()->change();
        });
    }
};
