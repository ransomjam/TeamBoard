@extends('layouts.app')

@section('title', 'Manage Employees')
@section('heading', 'Administration')

@section('content')
    <div class="page-header">
        <div>
            <h1>Employee Accounts</h1>
            <p>Register staff, assign departments, update roles and control account access.</p>
        </div>

        <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">Register Employee</a>
    </div>

    @include('admin._nav')

    <form method="GET" action="{{ route('admin.employees.index') }}" class="card filter-bar">
        <div class="filter-search">
            <input
                type="search"
                name="search"
                value="{{ $filters['search'] }}"
                class="form-control"
                placeholder="Search by name, email or job title..."
                aria-label="Search employees"
            >
        </div>

        <div class="filter-select">
            <select name="department" class="form-control" aria-label="Filter by department">
                <option value="">All Departments</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected($filters['department'] === $department->id)>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-select">
            <select name="status" class="form-control" aria-label="Filter by status">
                <option value="">All Statuses</option>
                <option value="active" @selected($filters['status'] === 'active')>Active Only</option>
                <option value="inactive" @selected($filters['status'] === 'inactive')>Inactive Only</option>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            @if ($filters['search'] !== '' || $filters['department'] !== null || $filters['status'] !== '')
                <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    @if ($employees->isEmpty())
        <div class="card empty-state">
            <strong>No employee accounts match your filters</strong>
            <span>Try clearing your filters or register a new employee account.</span>
        </div>
    @else
        <div class="card">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <x-avatar :user="$employee" />
                                        <div>
                                            <a href="{{ route('employees.show', $employee) }}" class="user-cell-name">{{ $employee->name }}</a>
                                            <div class="text-small text-muted">{{ $employee->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $employee->department?->name ?? 'Unassigned' }}</td>
                                <td><span class="badge badge-info">{{ $employee->role->label() }}</span></td>
                                <td>
                                    <span class="badge {{ $employee->is_active ? 'badge-success' : 'badge-inactive' }}">
                                        {{ $employee->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $employee->date_joined?->format('j M Y') ?? '—' }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-secondary btn-sm">Edit</a>

                                        @can('toggleActive', $employee)
                                            <form method="POST" action="{{ route('admin.employees.toggle-active', $employee) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn {{ $employee->is_active ? 'btn-danger' : 'btn-primary' }} btn-sm">
                                                    {{ $employee->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $employees->links() }}
    @endif
@endsection
