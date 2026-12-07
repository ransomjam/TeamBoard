@extends('layouts.app')

@section('title', 'Employee Directory')
@section('heading', 'Employee Directory')

@section('content')
    <div class="page-header">
        <div>
            <h1>Employee Directory</h1>
            <p>Find colleagues across the organisation, browse departments and view contact details.</p>
        </div>

        @if (auth()->user()->isAdministrator() && Route::has('admin.employees.create'))
            <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
                <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Add Employee</span>
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('employees.index') }}" class="card filter-bar">
        <div class="filter-search">
            <input
                type="search"
                name="search"
                value="{{ $filters['search'] }}"
                class="form-control"
                placeholder="Search employees by name..."
                aria-label="Search employees by name"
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

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Search</button>
            @if ($filters['search'] !== '' || $filters['department'] !== null)
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    @if ($employees->isEmpty())
        <div class="card empty-state">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <strong>No employees found</strong>
            <span>Try searching with a different name or choosing another department.</span>
        </div>
    @else
        <div class="directory-grid">
            @foreach ($employees as $employee)
                <article class="card employee-card">
                    <div class="employee-card-head">
                        <x-avatar :user="$employee" />
                        <div>
                            <h3>{{ $employee->name }}</h3>
                            <p class="text-small text-muted">{{ $employee->job_title ?? $employee->role->label() }}</p>
                        </div>
                    </div>

                    <div class="employee-meta">
                        <div class="employee-meta-row">
                            <span class="badge badge-info">{{ $employee->department?->name ?? 'Unassigned' }}</span>
                        </div>
                        <div class="employee-meta-row">
                            <svg class="icon icon-sm text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:{{ $employee->email }}">{{ $employee->email }}</a>
                        </div>
                        <div class="employee-meta-row">
                            <svg class="icon icon-sm text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ $employee->phone ?: 'No phone listed' }}</span>
                        </div>
                    </div>

                    <div class="employee-card-footer">
                        <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary btn-sm btn-block">View Profile</a>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $employees->links() }}
    @endif
@endsection
