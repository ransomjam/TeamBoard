@extends('layouts.app')

@section('title', $employee->name)
@section('heading', 'Employee Directory')

@section('content')
    <div class="page-header">
        <div>
            <h1>Employee Profile</h1>
            <p>Staff contact details and department assignment.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">&larr; Back to Directory</a>

            @if (auth()->user()->isAdministrator() && Route::has('admin.employees.edit'))
                <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-primary">Edit Employee</a>
            @endif
        </div>
    </div>

    <div class="profile-grid">
        <aside class="card">
            <div class="card-body profile-summary">
                <x-avatar :user="$employee" size="lg" />
                <h2>{{ $employee->name }}</h2>
                <p class="text-small text-muted">{{ $employee->job_title ?? 'Staff Member' }}</p>

                <dl class="detail-list">
                    <div>
                        <dt>Department</dt>
                        <dd>{{ $employee->department?->name ?? 'Unassigned' }}</dd>
                    </div>
                    <div>
                        <dt>Role</dt>
                        <dd><span class="badge badge-info">{{ $employee->role->label() }}</span></dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd><a href="mailto:{{ $employee->email }}">{{ $employee->email }}</a></dd>
                    </div>
                    <div>
                        <dt>Phone</dt>
                        <dd>{{ $employee->phone ?: 'Not provided' }}</dd>
                    </div>
                    <div>
                        <dt>Date Joined</dt>
                        <dd>{{ $employee->date_joined?->format('j M Y') ?? 'Not recorded' }}</dd>
                    </div>
                    <div>
                        <dt>Account Status</dt>
                        <dd>
                            <span class="badge {{ $employee->is_active ? 'badge-success' : 'badge-inactive' }}">
                                {{ $employee->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>
        </aside>

        <section class="card">
            <div class="card-header">
                <h2>Recent Announcements by {{ $employee->name }}</h2>
            </div>

            @if ($recentNotices->isEmpty())
                <div class="empty-state">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                    <strong>No recent announcements</strong>
                    <span>This employee has not published any active announcements yet.</span>
                </div>
            @else
                <ul class="list">
                    @foreach ($recentNotices as $notice)
                        <li class="list-item">
                            <div class="list-item-body">
                                <div class="list-item-title">
                                    <a href="{{ route('notices.show', $notice) }}">{{ $notice->title }}</a>
                                    <span class="badge badge-{{ $notice->priority->value }}">{{ $notice->priority->label() }}</span>
                                    <span class="badge badge-info">{{ $notice->category->label() }}</span>
                                </div>
                                <p class="list-item-text">{{ Str::limit($notice->body, 140) }}</p>
                                <div class="list-item-meta">
                                    Published {{ $notice->published_at->format('j M Y') }}
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
