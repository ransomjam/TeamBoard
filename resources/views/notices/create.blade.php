@extends('layouts.app')

@section('title', 'New Announcement')
@section('heading', 'Announcements')

@section('content')
    <div class="page-header">
        <div>
            <h1>New Announcement</h1>
            <p>Share an update, policy change or event with the organisation.</p>
        </div>
        <a href="{{ route('notices.index') }}" class="btn btn-secondary">&larr; Back to Announcements</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('notices.store') }}">
                @csrf
                @include('notices._form')
            </form>
        </div>
    </div>
@endsection
