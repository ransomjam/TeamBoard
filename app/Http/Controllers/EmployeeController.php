<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * List all active employees with name search and department filtering.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $search = $request->string('search')->trim()->toString();
        $departmentId = $request->integer('department');

        $query = User::query()
            ->where('is_active', true)
            ->with('department');

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($departmentId > 0) {
            $query->where('department_id', $departmentId);
        }

        $employees = $query
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('employees.index', [
            'employees' => $employees,
            'departments' => Department::orderBy('name')->get(),
            'filters' => [
                'search' => $search,
                'department' => $departmentId > 0 ? $departmentId : null,
            ],
        ]);
    }

    /**
     * Show an individual employee profile and their recent published announcements.
     */
    public function show(User $employee): View
    {
        Gate::authorize('view', $employee);

        $employee->load('department');

        $recentNotices = $employee->notices()
            ->visible()
            ->latest('published_at')
            ->limit(5)
            ->get();

        return view('employees.show', [
            'employee' => $employee,
            'recentNotices' => $recentNotices,
        ]);
    }
}
