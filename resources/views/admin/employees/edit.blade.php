@extends('layouts.app')

@section('title', 'Edit Employee')
@section('heading', 'Administration')

@section('content')
    <div class="page-header">
        <div>
            <h1>Edit Employee: {{ $employee->name }}</h1>
            <p>Update employee profile details, department assignment, role or password.</p>
        </div>
        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">&larr; Back to Employees</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.employees.update', $employee) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.employees._form', ['employee' => $employee])
            </form>
        </div>
    </div>
@endsection
