@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
    @endphp

    <section class="welcome-banner">
        <div>
            <h1>Welcome back, {{ $user->name }}</h1>
            <p>
                {{ $user->job_title ?? $user->role->label() }}
                @if ($user->department)
                    &middot; {{ $user->department->name }}
                @endif
            </p>
        </div>
        <div class="welcome-date">{{ now()->format('l, j F Y') }}</div>
    </section>

    <section class="stat-grid" aria-label="Organisation overview">
        <article class="card stat-card">
            <div class="stat-icon">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['employees'] }}</div>
                <div class="stat-label">Registered Employees</div>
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
                <div class="stat-label">Published Announcements</div>
            </div>
        </article>

        <article class="card stat-card">
            <div class="stat-icon is-green">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $stats['documents'] }}</div>
                <div class="stat-label">Shared Documents</div>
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
    </section>

    <div class="dashboard-grid">
        <section class="card">
            <div class="card-header">
                <h2>Recent Announcements</h2>
                @if (Route::has('notices.index'))
                    <a href="{{ route('notices.index') }}">View all &rarr;</a>
                @endif
            </div>

            @if ($recentNotices->isEmpty())
                <div class="empty-state">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                    <strong>No announcements published yet</strong>
                    <span>Internal notices will appear here once created in the Announcements module.</span>
                </div>
            @else
                <ul class="list">
                    @foreach ($recentNotices as $notice)
                        <li class="list-item">
                            <div class="list-item-body">
                                <div class="list-item-title">
                                    @if (Route::has('notices.show'))
                                        <a href="{{ route('notices.show', $notice) }}">{{ $notice->title }}</a>
                                    @else
                                        <span>{{ $notice->title }}</span>
                                    @endif
                                    <span class="badge badge-{{ $notice->priority->value }}">{{ $notice->priority->label() }}</span>
                                    <span class="badge badge-info">{{ $notice->category->label() }}</span>
                                </div>
                                <p class="list-item-text">{{ Str::limit($notice->body, 150) }}</p>
                                <div class="list-item-meta">
                                    By {{ $notice->author->name }} &middot; {{ $notice->published_at->format('j M Y, H:i') }}
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <div class="dashboard-side">
            <section class="card">
                <div class="card-header">
                    <h2>Quick Navigation</h2>
                </div>
                <div class="card-body">
                    <div class="quick-links">
                        <a href="{{ Route::has('notices.create') ? route('notices.create') : '#' }}" class="quick-link">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Post Announcement</span>
                        </a>
                        <a href="{{ Route::has('employees.index') ? route('employees.index') : '#' }}" class="quick-link">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span>Find Staff</span>
                        </a>
                        <a href="{{ Route::has('documents.create') ? route('documents.create') : '#' }}" class="quick-link">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span>Upload Document</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="quick-link">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>My Profile</span>
                        </a>
                        @if ($user->isAdministrator() && Route::has('admin.dashboard'))
                            <a href="{{ route('admin.dashboard') }}" class="quick-link">
                                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <span>Administration</span>
                            </a>
                        @endif
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2>Recent Documents</h2>
                    @if (Route::has('documents.index'))
                        <a href="{{ route('documents.index') }}">View all &rarr;</a>
                    @endif
                </div>

                @if ($recentDocuments->isEmpty())
                    <div class="empty-state">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <strong>No documents uploaded yet</strong>
                        <span>Shared policies, forms and guides will appear here.</span>
                    </div>
                @else
                    <ul class="list">
                        @foreach ($recentDocuments as $document)
                            <li class="list-item">
                                <div class="file-chip">{{ $document->extension ?: 'FILE' }}</div>
                                <div class="list-item-body">
                                    <div class="list-item-title">
                                        @if (Route::has('documents.download'))
                                            <a href="{{ route('documents.download', $document) }}">{{ $document->title }}</a>
                                        @else
                                            <span>{{ $document->title }}</span>
                                        @endif
                                    </div>
                                    <div class="list-item-meta">
                                        {{ $document->category->label() }} &middot; {{ $document->formatted_file_size }} &middot; {{ $document->uploader->name }}
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
