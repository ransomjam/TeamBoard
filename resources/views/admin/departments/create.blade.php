@extends('layouts.app')

@section('title', 'New Department')
@section('heading', 'Administration')

@section('content')
    <div class="page-header">
        <div>
            <h1>New Department</h1>
            <p>Add a new organisational department.</p>
        </div>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">&larr; Back to Departments</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.departments.store') }}">
                @csrf
                @include('admin.departments._form')
            </form>
        </div>
    </div>
@endsection
