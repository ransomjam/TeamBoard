<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEmployeeRequest;
use App\Http\Requests\Admin\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * List all employee accounts (active and inactive) for administrators.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $search = $request->string('search')->trim()->toString();
        $departmentId = $request->integer('department');
        $status = $request->string('status')->toString();

        $query = User::query()->with('department');

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('job_title', 'like', "%{$search}%");
            });
        }

        if ($departmentId > 0) {
            $query->where('department_id', $departmentId);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $employees = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('admin.employees.index', [
            'employees' => $employees,
            'departments' => Department::orderBy('name')->get(),
            'filters' => [
                'search' => $search,
                'department' => $departmentId > 0 ? $departmentId : null,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Show the form to register a new employee account.
     */
    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('admin.employees.create', [
            'departments' => Department::orderBy('name')->get(),
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Register a new employee account in MySQL.
     */
    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('profile-photos', 'public')
            : null;

        $employee = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'department_id' => $validated['department_id'] ?? null,
            'job_title' => $validated['job_title'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'date_joined' => $validated['date_joined'] ?? null,
            'profile_photo_path' => $photoPath,
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.employees.index')
            ->with('status', "Employee account for {$employee->name} created successfully.");
    }

    /**
     * Show the form to edit an employee account.
     */
    public function edit(User $employee): View
    {
        Gate::authorize('update', $employee);

        return view('admin.employees.edit', [
            'employee' => $employee,
            'departments' => Department::orderBy('name')->get(),
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Update an employee account.
     */
    public function update(UpdateEmployeeRequest $request, User $employee): RedirectResponse
    {
        $validated = $request->validated();
        $editingSelf = $request->user()->id === $employee->id;

        if ($editingSelf && $validated['role'] !== UserRole::Administrator->value) {
            return back()
                ->withInput()
                ->with('error', 'You cannot remove your own administrator role.');
        }

        if ($editingSelf && ! $request->boolean('is_active')) {
            return back()
                ->withInput()
                ->with('error', 'You cannot deactivate your own account.');
        }

        $photoPath = $employee->profile_photo_path;

        if ($request->boolean('remove_photo') && $photoPath !== null) {
            Storage::disk('public')->delete($photoPath);
            $photoPath = null;
        }

        if ($request->hasFile('photo')) {
            if ($photoPath !== null) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('profile-photos', 'public');
        }

        $attributes = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'department_id' => $validated['department_id'] ?? null,
            'job_title' => $validated['job_title'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'date_joined' => $validated['date_joined'] ?? null,
            'profile_photo_path' => $photoPath,
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $attributes['password'] = Hash::make($validated['password']);
        }

        $employee->update($attributes);

        return redirect()
            ->route('admin.employees.index')
            ->with('status', "Employee record for {$employee->name} updated successfully.");
    }

    /**
     * Quickly activate or deactivate an employee account.
     */
    public function toggleActive(User $employee): RedirectResponse
    {
        Gate::authorize('toggleActive', $employee);

        $employee->update([
            'is_active' => ! $employee->is_active,
        ]);

        $state = $employee->is_active ? 'activated' : 'deactivated';

        return redirect()
            ->route('admin.employees.index')
            ->with('status', "{$employee->name}'s account has been {$state}.");
    }
}
