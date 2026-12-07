<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDepartmentRequest;
use App\Http\Requests\Admin\UpdateDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /**
     * List all departments with employee counts.
     */
    public function index(): View
    {
        Gate::authorize('viewAny', Department::class);

        $departments = Department::withCount('users')
            ->orderBy('name')
            ->paginate(12);

        return view('admin.departments.index', [
            'departments' => $departments,
        ]);
    }

    /**
     * Show the create department form.
     */
    public function create(): View
    {
        Gate::authorize('create', Department::class);

        return view('admin.departments.create');
    }

    /**
     * Store a new department.
     */
    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        $department = Department::create($request->validated());

        return redirect()
            ->route('admin.departments.index')
            ->with('status', "Department '{$department->name}' created successfully.");
    }

    /**
     * Show the edit department form.
     */
    public function edit(Department $department): View
    {
        Gate::authorize('update', $department);

        return view('admin.departments.edit', [
            'department' => $department,
        ]);
    }

    /**
     * Update an existing department.
     */
    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->update($request->validated());

        return redirect()
            ->route('admin.departments.index')
            ->with('status', "Department '{$department->name}' updated successfully.");
    }

    /**
     * Delete an empty department.
     */
    public function destroy(Department $department): RedirectResponse
    {
        Gate::authorize('delete', $department);

        if ($department->users()->exists()) {
            return redirect()
                ->route('admin.departments.index')
                ->with('error', "Cannot delete '{$department->name}' while employees are still assigned to it.");
        }

        $department->delete();

        return redirect()
            ->route('admin.departments.index')
            ->with('status', "Department '{$department->name}' deleted successfully.");
    }
}
