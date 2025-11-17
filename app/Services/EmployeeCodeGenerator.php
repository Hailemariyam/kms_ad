<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\Str;

class EmployeeCodeGenerator
{
    /**
     * Generate a unique employee code
     * Format: EMP-{YEAR}-{RANDOM_STRING}
     * Example: EMP-2025-K7X9M2Q4P6
     */
    public static function generate(): string
    {
        do {
            $year = date('Y');
            $randomString = self::generateRandomString(10);
            $employeeCode = "EMP-{$year}-{$randomString}";

            // Check if this code already exists
            $exists = Employee::where('employee_code', $employeeCode)->exists();
        } while ($exists);

        return $employeeCode;
    }

    /**
     * Generate a cryptographically secure random string
     * Uses alphanumeric characters (uppercase) excluding similar looking chars
     */
    private static function generateRandomString(int $length): string
    {
        // Exclude similar looking characters: 0, O, 1, I, L
        $characters = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }

    /**
     * Validate employee code format
     */
    public static function isValidFormat(string $code): bool
    {
        return (bool) preg_match('/^EMP-\d{4}-[23456789ABCDEFGHJKMNPQRSTUVWXYZ]{10}$/', $code);
    }
}
