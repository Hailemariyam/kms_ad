<?php

namespace App\Http\Controllers;

use App\Actions\Department\BulkDeleteDepartmentAction;
use App\Actions\Department\DestroyDepartmentAction;
use App\Actions\Department\IndexDepartmentAction;
use App\Actions\Department\IndexHeadDepartmentAction;
use App\Actions\Department\RestoreDepartmentAction;
use App\Actions\Department\StoreDepartmentAction;
use App\Actions\Department\UpdateDepartmentAction;
use App\Actions\Department\ShowDepartmentAnalyticsAction;
use App\Actions\Department\ShowHeadDepartmentAnalyticsAction;
use App\Http\Requests\DepartmentRequest;
use App\Http\Resources\DepartmentResource;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use App\Models\Employee;

class DepartmentController extends Controller
{
    public function index(IndexDepartmentAction $IndexDepartmentAction, Request $request)
    {
        try {
            return Inertia::render('Department/Index', [
                'departments' => $IndexDepartmentAction->paginated($request), // plain paginator
            ]);
        } catch (\Exception $e) {
            return $this->handleIndexError($e);
        }
    }

    public function headIndex(IndexHeadDepartmentAction $IndexHeadDepartmentAction, Request $request)
    {
        try {
            return Inertia::render('Department/HeadIndex', [
                'departments' => $IndexHeadDepartmentAction->paginated($request), // plain paginator
            ]);
        } catch (\Exception $e) {
            return $this->handleIndexError($e);
        }
    }

    protected function handleIndexError(\Exception $e)
    {
        Log::error('Error loading departments: ' . $e->getMessage());

        return Inertia::render('Department/Index', [
            'departments' => [
                'data' => [],
                'total' => 0,
                'current_page' => 1,
                'per_page' => 10,
                'last_page' => 1,
            ],
            'error' => 'Unable to load departments. Please try again later.',
        ]);
    }
    public function create()
    {

        return Inertia::render('Department/CreateDepartment');
    }


    public function store(DepartmentRequest $request, StoreDepartmentAction $storeDepartmentAction): RedirectResponse
    {
        $result = $storeDepartmentAction->execute($request->validated());

        if ($result['success']) {
            return redirect()->route('departments.index')->with('success', $result['message']);
        } else {
            return back()->withInput()->with('error', $result['message']);
        }
    }
    public function edit(Department $department)
    {
        return Inertia::render('Department/EditDepartment', [
            'department' => new DepartmentResource($department),
        ]);
    }

    public function update(DepartmentRequest $request, Department $department, UpdateDepartmentAction $updateDepartmentAction): RedirectResponse
    {
        $result = $updateDepartmentAction->execute($department->id, $request->validated());

        if ($result['success']) {
            return redirect()->route('departments.index')->with('success', $result['message']);
        } else {
            return back()->withInput()->with('error', $result['message']);
        }
    }
    public function destroy($idOrSlug, DestroyDepartmentAction $destroyDepartmentAction)
    {
        try {
            $department = Department::findOrFail($idOrSlug);

            // Prevent deletion if there are any employees related to this department
            if (method_exists($department, 'employees')) {
                if ($department->employees()->exists()) {
                    return back()->with('error', 'Department cannot be deleted because it has associated employees.');
                }
            } else {
                // Fallback check if relation method doesn't exist
                if (Employee::where('department_id', $department->id)->exists()) {
                    return back()->with('error', 'Department cannot be deleted because it has associated employees.');
                }
            }

            $result = $destroyDepartmentAction->execute($department);

            if ($result['success']) {
                return redirect()->route('departments.index')->with('success', $result['message']);
            } else {
                return back()->with('error', $result['message']);
            }
        } catch (\Exception $e) {
            Log::error('Error deleting department: ' . $e->getMessage());
            return back()->with('error', 'Unable to delete department. Please try again later.');
        }
    }

    public function trash()
    {
        $trashedDepartments = Department::onlyTrashed()->paginate(10);

        $statistics = [
            'total_trashed' => Department::onlyTrashed()->count(),
            'total_active' => Department::count(), // optional
        ];

        return inertia('Department/Trash', [
            'trashedDepartments' => $trashedDepartments,
            'statistics' => $statistics, // 👈 ensure this is passed
        ]);
    }
    public function restore($id, RestoreDepartmentAction $restoreAction)
    {
        $result = $restoreAction->execute($id);

        return redirect()->route('departments.trash.index')->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    public function bulkRestore(Request $request, RestoreDepartmentAction $restoreAction)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:departments,id',
        ]);

        $result = $restoreAction->bulkRestore($request->input('ids'));

        return redirect()->route('departments.trash.index')->with(
            $result['success'] ? 'success' : 'warning',
            $result['message']
        );
    }

    public function bulkDestroy(Request $request, BulkDeleteDepartmentAction $bulkDeleteAction)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:departments,id',
        ]);

        $result = $bulkDeleteAction->execute($request->input('ids'));

        if ($result['success'] && $result['failed'] === 0) {
            return redirect()->route('departments.index')->with('success', $result['message']);
        } elseif ($result['success'] && $result['failed'] > 0) {
            return redirect()->route('departments.index')->with('warning', $result['message']);
        } else {
            return redirect()->route('departments.index')->with('error', $result['message']);
        }
    }

    public function analytics(ShowDepartmentAnalyticsAction $analyticsAction, Request $request)
    {
        try {
            $data = $analyticsAction->execute($request);

            return Inertia::render('Department/Analytics', [
                'departments' => $data['departments'],
                'statistics' => $data['statistics'],
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading department analytics: ' . $e->getMessage());

            return Inertia::render('Department/Analytics', [
                'departments' => [],
                'statistics' => [],
                'error' => 'Unable to load department analytics. Please try again later.',
            ]);
        }
    }

    public function showDepartment($id, ShowDepartmentAnalyticsAction $analyticsAction)
    {
        try {
            $data = $analyticsAction->executeForSingleDepartment($id);

            return Inertia::render('Department/Show', [
                'department' => $data['department'],
                'employees' => $data['employees'],
                'statistics' => $data['statistics'],
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading department details: ' . $e->getMessage());

            return redirect()->route('departments.analytics')
                ->with('error', 'Unable to load department details.');
        }
    }
    public function headAnalytics(ShowHeadDepartmentAnalyticsAction $analyticsAction, Request $request)
    {
        try {
            $data = $analyticsAction->execute($request);

            return Inertia::render('Department/HeadAnalytics', [
                'departments' => $data['departments'],
                'statistics' => $data['statistics'],
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading department analytics: ' . $e->getMessage());

            return Inertia::render('Department/Analytics', [
                'departments' => [],
                'statistics' => [],
                'error' => 'Unable to load department analytics. Please try again later.',
            ]);
        }
    }

    public function showHeadDepartment($id, ShowHeadDepartmentAnalyticsAction $analyticsAction)
    {
        try {
            $data = $analyticsAction->executeForSingleDepartment($id);

            return Inertia::render('Department/Show', [
                'department' => $data['department'],
                'employees' => $data['employees'],
                'statistics' => $data['statistics'],
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading department details: ' . $e->getMessage());

            return redirect()->route('departments.analytics')
                ->with('error', 'Unable to load department details.');
        }
    }
}
