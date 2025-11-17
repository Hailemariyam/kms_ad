<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'skill_name', // Use skill_name directly instead of skill_id
        'proficiency_level',
        'endorsements_count',
    ];

    protected $casts = [
        'endorsements_count' => 'integer',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Remove the skill relationship since we're using skill_name directly
    // No need for skill() relationship anymore

    public function getProficiencyBadge(): string
    {
        return match ($this->proficiency_level) {
            'Beginner' => '🌱',
            'Intermediate' => '🌿',
            'Advanced' => '🌳',
            'Expert' => '⭐',
            default => '❓'
        };
    }

    public function getEndorsementStatus(): string
    {
        $count = $this->endorsements_count ?? 0;

        if ($count === 0) return 'No endorsements';
        if ($count <= 2) return 'Few endorsements';
        if ($count <= 5) return 'Some endorsements';
        if ($count <= 10) return 'Many endorsements';

        return 'Highly endorsed';
    }
}
