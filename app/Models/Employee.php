<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Employee extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable, HasRoles;

    protected $fillable = [
        'employee_code',
        'first_name',
        'last_name',
        'position',
        'department_id',
        'user_id',
        'email',
        'phone',
        'internal_extension',
        'profile_picture',
        'date_joined',
        'linkedin',
        'facebook',
        'twitter',
        'github',
        'personal_website',
        'languages',
        'mentoring_interest',
        'availability_for_sharing',
        'is_active',
        'is_head',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'availability_for_sharing' => 'boolean',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function employeeSkills()
    {
        return $this->hasMany(EmployeeSkill::class);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function achievements()
    {
        return $this->hasMany(Achievement::class);
    }

    public function certifications()
    {
        return $this->hasMany(Certification::class);
    }

    public function education()
    {
        return $this->hasMany(Education::class);
    }

    public function knowledgeSharing()
    {
        return $this->hasMany(KnowledgeSharing::class);
    }

    public function endorsements()
    {
        return $this->hasMany(Endorsement::class, 'employee_id');
    }

    public function endorsementsReceived()
    {
        return $this->hasMany(Endorsement::class, 'employee_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Simplified skills accessor that returns skill names directly
    public function getSkillNamesAttribute()
    {
        return $this->employeeSkills->pluck('skill_name')->toArray();
    }
}
