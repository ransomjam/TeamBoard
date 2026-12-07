@extends('layouts.app')

@section('title', 'Edit Announcement')
@section('heading', 'Announcements')

@section('content')
    <div class="page-header">
        <div>
            <h1>Edit Announcement</h1>
            <p>Update the content, priority or publication status for this notice.</p>
        </div>
        <a href="{{ route('notices.show', $notice) }}" class="btn btn-secondary">&larr; Back to Announcement</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('notices.update', $notice) }}">
                @csrf
                @method('PUT')
                @include('notices._form', ['notice' => $notice])
            </form>
        </div>
    </div>
@endsection
