@extends('layouts.app')

@section('title', 'Edit Department')
@section('heading', 'Administration')

@section('content')
    <div class="page-header">
        <div>
            <h1>Edit Department: {{ $department->name }}</h1>
            <p>Update department details or code.</p>
        </div>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">&larr; Back to Departments</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.departments.update', $department) }}">
                @csrf
                @method('PUT')
                @include('admin.departments._form', ['department' => $department])
            </form>
        </div>
    </div>
@endsection
