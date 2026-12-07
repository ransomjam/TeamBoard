@extends('layouts.app')

@section('title', 'Register Employee')
@section('heading', 'Administration')

@section('content')
    <div class="page-header">
        <div>
            <h1>Register Employee</h1>
            <p>Create a new intranet account and assign the employee's department and role.</p>
        </div>
        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">&larr; Back to Employees</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.employees.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.employees._form')
            </form>
        </div>
    </div>
@endsection
