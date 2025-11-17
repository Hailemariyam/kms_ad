<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\EmployeeSkillController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\KnowledgeSharingController;
use App\Http\Controllers\EndorsementController;

// Employee Management
Route::prefix('employees')->name('employees.')->middleware(['auth'])
    ->group(function () {
        Route::get('/', [EmployeeController::class, 'index'])->name('index');
        Route::get('/create', [EmployeeController::class, 'create'])->name('create');
        Route::post('/', [EmployeeController::class, 'store'])->name('store');
        Route::post('/bulk-destroy', [EmployeeController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/{employee}/edit', [EmployeeController::class, 'edit'])->name('edit');
        Route::post('/{employee}', [EmployeeController::class, 'update'])->name('update');
        Route::delete('/{employee}', [EmployeeController::class, 'destroy'])->name('destroy');
    });

// Experience (head only)
Route::prefix('experiences')->name('experiences.')->middleware(['auth', 'role:head'])
    ->group(function () {
        Route::get('/', [ExperienceController::class, 'index'])->name('index');
        Route::get('/create', [ExperienceController::class, 'create'])->name('create');
        Route::post('/', [ExperienceController::class, 'store'])->name('store');
        Route::post('/bulk-destroy', [ExperienceController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/{experience}/edit', [ExperienceController::class, 'edit'])->name('edit');
        Route::post('/{experience}', [ExperienceController::class, 'update'])->name('update');
        Route::delete('/{experience}', [ExperienceController::class, 'destroy'])->name('destroy');
    });

// Projects (head only)
Route::prefix('projects')->name('projects.')->middleware(['auth', 'role:head'])
    ->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/', [ProjectController::class, 'store'])->name('store');
        Route::post('/bulk-destroy', [ProjectController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::post('/{project}', [ProjectController::class, 'update'])->name('update');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('destroy');
    });

// Employee Skills (head only)
Route::prefix('employee-skills')->name('employee-skills.')->middleware(['auth', 'role:head'])
    ->group(function () {
        Route::get('/', [EmployeeSkillController::class, 'index'])->name('index');
        Route::get('/create', [EmployeeSkillController::class, 'create'])->name('create');
        Route::post('/', [EmployeeSkillController::class, 'store'])->name('store');
        Route::post('/bulk-destroy', [EmployeeSkillController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/{employeeSkill}/edit', [EmployeeSkillController::class, 'edit'])->name('edit');
        Route::post('/{employeeSkill}', [EmployeeSkillController::class, 'update'])->name('update');
        Route::delete('/{employeeSkill}', [EmployeeSkillController::class, 'destroy'])->name('destroy');
    });

// Achievements (head only)
Route::prefix('achievements')->name('achievements.')->middleware(['auth', 'role:head'])
    ->group(function () {
        Route::get('/', [AchievementController::class, 'index'])->name('index');
        Route::get('/create', [AchievementController::class, 'create'])->name('create');
        Route::post('/', [AchievementController::class, 'store'])->name('store');
        Route::post('/bulk-destroy', [AchievementController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/{achievement}/edit', [AchievementController::class, 'edit'])->name('edit');
        Route::post('/{achievement}', [AchievementController::class, 'update'])->name('update');
        Route::delete('/{achievement}', [AchievementController::class, 'destroy'])->name('destroy');
    });

// Certifications (head only)
Route::prefix('certifications')->name('certifications.')->middleware(['auth', 'role:head'])
    ->group(function () {
        Route::get('/', [CertificationController::class, 'index'])->name('index');
        Route::get('/create', [CertificationController::class, 'create'])->name('create');
        Route::post('/', [CertificationController::class, 'store'])->name('store');
        Route::post('/bulk-destroy', [CertificationController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/{certification}/edit', [CertificationController::class, 'edit'])->name('edit');
        Route::post('/{certification}', [CertificationController::class, 'update'])->name('update');
        Route::delete('/{certification}', [CertificationController::class, 'destroy'])->name('destroy');
    });

// Education (head only)
Route::prefix('educations')->name('educations.')->middleware(['auth', 'role:head'])
    ->group(function () {
        Route::get('/', [EducationController::class, 'index'])->name('index');
        Route::get('/create', [EducationController::class, 'create'])->name('create');
        Route::post('/', [EducationController::class, 'store'])->name('store');
        Route::post('/bulk-destroy', [EducationController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/{education}/edit', [EducationController::class, 'edit'])->name('edit');
        Route::post('/{education}', [EducationController::class, 'update'])->name('update');
        Route::delete('/{education}', [EducationController::class, 'destroy'])->name('destroy');
    });

// Knowledge Management (head only)
Route::prefix('knowledge-management')->name('knowledge-management.')->middleware(['auth', 'role:head'])
    ->group(function () {
        Route::get('/', [KnowledgeSharingController::class, 'index'])->name('index');
        Route::get('/create', [KnowledgeSharingController::class, 'create'])->name('create');
        Route::post('/', [KnowledgeSharingController::class, 'store'])->name('store');
        Route::post('/bulk-destroy', [KnowledgeSharingController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/{knowledge}/edit', [KnowledgeSharingController::class, 'edit'])->name('edit');
        Route::post('/{knowledge}', [KnowledgeSharingController::class, 'update'])->name('update');
        Route::delete('/{knowledge}', [KnowledgeSharingController::class, 'destroy'])->name('destroy');
    });

// Endorsements (head only)
Route::prefix('endorsements')->name('endorsements.')->middleware(['auth', 'role:head'])
    ->group(function () {
        Route::get('/', [EndorsementController::class, 'index'])->name('index');
        Route::get('/create', [EndorsementController::class, 'create'])->name('create');
        Route::post('/', [EndorsementController::class, 'store'])->name('store');
        Route::post('/bulk-destroy', [EndorsementController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/{endorsement}/edit', [EndorsementController::class, 'edit'])->name('edit');
        Route::post('/{endorsement}', [EndorsementController::class, 'update'])->name('update');
        Route::delete('/{endorsement}', [EndorsementController::class, 'destroy'])->name('destroy');
    });

// Department Management
Route::prefix('departments')->name('departments.')->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [DepartmentController::class, 'index'])->name('index');
        Route::get('/create', [DepartmentController::class, 'create'])->name('create');
        Route::post('/', [DepartmentController::class, 'store'])->name('store');
        Route::post('/bulk-destroy', [DepartmentController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/{department}/edit', [DepartmentController::class, 'edit'])->name('edit');
        Route::post('/{department}', [DepartmentController::class, 'update'])->name('update');
        Route::delete('/{department}', [DepartmentController::class, 'destroy'])->name('destroy');
    });
Route::prefix('department')->name('department.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/analytics', [DepartmentController::class, 'analytics'])
        ->name('analytics');
    Route::get('/{id}/analytics', [DepartmentController::class, 'showDepartment'])
        ->name('show.analytics');
});
Route::prefix('department_head')->name('departments.head.')->middleware(['auth', 'role:head'])->group(function () {
    Route::get('/', [DepartmentController::class, 'headIndex'])->name('index');
    Route::get('/analytics', [DepartmentController::class, 'headAnalytics'])
        ->name('analytics');
    Route::get('/{id}/analytics', [DepartmentController::class, 'showHeadDepartment'])
        ->name('show.analytics');
});
// Gallery Management
Route::prefix('gallery')->name('gallery.')->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [GalleryController::class, 'index'])->name('index');
        Route::get('/create', [GalleryController::class, 'create'])->name('create');
        Route::post('/', [GalleryController::class, 'store'])->name('store');
        Route::post('/bulk-destroy', [GalleryController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/{gallery}/edit', [GalleryController::class, 'edit'])->name('edit');
        Route::post('/{gallery}', [GalleryController::class, 'update'])->name('update');
        Route::delete('/{gallery}', [GalleryController::class, 'destroy'])->name('destroy');
    });
