@extends('layouts.app')

@section('title', 'Administration')
@section('heading', 'Administration')

@section('content')
    <div class="page-header">
        <div>
            <h1>Administration</h1>
            <p>Manage staff accounts, departments, internal announcements and shared documents.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">Register Employee</a>
            <a href="{{ route('admin.departments.create') }}" class="btn btn-secondary">New Department</a>
        </div>
    </div>

    @include('admin._nav')

    <section class="stat-grid" aria-label="Administration statistics">
        <article class="card stat-card">
            <div class="stat-icon">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['employees'] }}</div>
                <div class="stat-label">Total Accounts ({{ $stats['activeEmployees'] }} active)</div>
            </div>
        </article>

        <article class="card stat-card">
            <div class="stat-icon is-navy">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['departments'] }}</div>
                <div class="stat-label">Departments</div>
            </div>
        </article>

        <article class="card stat-card">
            <div class="stat-icon is-amber">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['announcements'] }}</div>
                <div class="stat-label">Total Notices ({{ $stats['publishedAnnouncements'] }} published)</div>
            </div>
        </article>

        <article class="card stat-card">
            <div class="stat-icon is-green">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['documents'] }}</div>
                <div class="stat-label">Shared Documents</div>
            </div>
        </article>
    </section>

    <div class="dashboard-grid">
        <section class="card">
            <div class="card-header">
                <h2>Recently Registered Employees</h2>
                <a href="{{ route('admin.employees.index') }}">Manage employees &rarr;</a>
            </div>
            <ul class="list">
                @foreach ($recentEmployees as $employee)
                    <li class="list-item">
                        <x-avatar :user="$employee" />
                        <div class="list-item-body">
                            <div class="list-item-title">
                                <a href="{{ route('admin.employees.edit', $employee) }}">{{ $employee->name }}</a>
                                <span class="badge {{ $employee->is_active ? 'badge-success' : 'badge-inactive' }}">
                                    {{ $employee->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <span class="badge badge-info">{{ $employee->role->label() }}</span>
                            </div>
                            <div class="list-item-meta">
                                {{ $employee->email }}
                                @if ($employee->department)
                                    &middot; {{ $employee->department->name }}
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="card">
            <div class="card-header">
                <h2>Latest Announcements</h2>
                <a href="{{ route('admin.notices.index') }}">Manage all &rarr;</a>
            </div>
            <ul class="list">
                @forelse ($recentNotices as $notice)
                    <li class="list-item">
                        <div class="list-item-body">
                            <div class="list-item-title">
                                <a href="{{ route('notices.show', $notice) }}">{{ $notice->title }}</a>
                                <span class="badge badge-{{ $notice->priority->value }}">{{ $notice->priority->label() }}</span>
                            </div>
                            <div class="list-item-meta">
                                {{ $notice->author->name }} &middot; {{ $notice->status->label() }} &middot; {{ $notice->created_at->format('j M Y') }}
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="list-item">
                        <span class="text-muted">No announcements created yet.</span>
                    </li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
