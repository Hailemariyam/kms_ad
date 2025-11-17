<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Actions\Experience\StoreExperienceAction;
use App\Actions\Experience\EditExperienceAction;
use App\Actions\Experience\UpdateExperienceAction;
use App\Actions\Experience\DestroyExperienceAction;
use App\Actions\Experience\BulkDestroyExperienceAction;
use App\Actions\Experience\GetExperiencesIndexAction;
use App\Http\Requests\StoreExperienceRequest;
use App\Http\Requests\UpdateExperienceRequest;
use App\Http\Resources\ExperienceCollection;
use App\Models\Employee;
use Illuminate\Routing\Controller;

class ExperienceController extends Controller
{
    public function index(Request $request, GetExperiencesIndexAction $action)
    {
        $data = $action->getIndexData($request);
        if (!$data['success']) {
            return Inertia::render('Experience/Index', [
                'experiences' => new ExperienceCollection(collect()),
                'error' => $data['error'],
            ]);
        }
        return Inertia::render('Experience/Index', [
            'experiences' => new ExperienceCollection($data['experiences']),
        ]);
    }

    public function create()
    {
        $user = auth()->user();
        $departmentId = $user?->employee?->department_id;
        $employees = $departmentId
            ? Employee::where('department_id', $departmentId)->get()
            : Employee::all();
        return Inertia::render('Experience/Create', [
            'employees' => $employees,
        ]);
    }

    public function store(StoreExperienceRequest $request, StoreExperienceAction $action)
    {
        $res = $action->execute($request->validated());
        return $res['success']
            ? redirect()->route('experiences.index')->with('success', $res['message'])
            : back()->with('error', $res['message']);
    }

    public function edit(string $id, EditExperienceAction $action)
    {
        $data = $action->execute($id);
        if (!$data['success']) {
            return redirect()->route('experiences.index')
                ->with('error', $data['message']);
        }

        return Inertia::render('Experience/Edit', $data);
    }

    public function update(UpdateExperienceRequest $request, string $id, UpdateExperienceAction $action)
    {
        $result = $action->execute($id, $request->validated());
        if ($result['success']) {
            return redirect()->route('experiences.index')
                ->with('success', $result['message']);
        }
        return redirect()->back()
            ->withInput()
            ->with('error', $result['message']);
    }

    public function destroy(string $id, DestroyExperienceAction $action)
    {
        $result = $action->execute($id);
        return redirect()->route('experiences.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function bulkDestroy(Request $request, BulkDestroyExperienceAction $action)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:experiences,id',
        ]);
        $result = $action->execute($request->input('ids'));
        return redirect()->route('experiences.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }
}
        
