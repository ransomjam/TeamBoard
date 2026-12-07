@extends('layouts.app')

@section('title', 'Manage Departments')
@section('heading', 'Administration')

@section('content')
    <div class="page-header">
        <div>
            <h1>Departments</h1>
            <p>Organise staff into departments across the organisation.</p>
        </div>

        <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">New Department</a>
    </div>

    @include('admin._nav')

    @if ($departments->isEmpty())
        <div class="card empty-state">
            <strong>No departments created yet</strong>
            <span>Create your first department to assign employees.</span>
        </div>
    @else
        <div class="card">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Department Name</th>
                            <th>Description</th>
                            <th>Employees</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($departments as $department)
                            <tr>
                                <td><span class="badge badge-info">{{ $department->code }}</span></td>
                                <td class="user-cell-name">{{ $department->name }}</td>
                                <td class="text-muted">{{ $department->description ?: '—' }}</td>
                                <td>{{ $department->users_count }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-secondary btn-sm">Edit</a>

                                        <form method="POST" action="{{ route('admin.departments.destroy', $department) }}" data-confirm="Delete department '{{ $department->name }}'?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $departments->links() }}
    @endif
@endsection
