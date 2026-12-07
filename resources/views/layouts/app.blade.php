<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') — {{ config('app.name') }}@else{{ config('app.name') }}@endif</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $currentUser = auth()->user();
    @endphp

    <div class="app-shell" data-app-shell>
        <div class="sidebar-backdrop" data-sidebar-close aria-hidden="true"></div>

        <aside class="sidebar" aria-label="Primary navigation">
            <a href="{{ route('dashboard') }}" class="sidebar-brand">
                <span class="brand-mark">TB</span>
                <span>
                    <span class="brand-name">{{ config('app.name') }}</span>
                    <span class="brand-tagline">Internal Intranet</span>
                </span>
            </a>

            <nav class="sidebar-nav">
                <div class="nav-section-label">Workspace</div>

                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ Route::has('notices.index') ? route('notices.index') : '#' }}"
                   class="nav-link {{ request()->routeIs('notices.*') ? 'is-active' : '' }}"
                   @unless (Route::has('notices.index')) aria-disabled="true" title="Announcements module — next phase" @endunless>
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                    <span>Announcements</span>
                </a>

                <a href="{{ Route::has('employees.index') ? route('employees.index') : '#' }}"
                   class="nav-link {{ request()->routeIs('employees.*') ? 'is-active' : '' }}"
                   @unless (Route::has('employees.index')) aria-disabled="true" title="Employee Directory module — next phase" @endunless>
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Employee Directory</span>
                </a>

                <a href="{{ Route::has('documents.index') ? route('documents.index') : '#' }}"
                   class="nav-link {{ request()->routeIs('documents.*') ? 'is-active' : '' }}"
                   @unless (Route::has('documents.index')) aria-disabled="true" title="Document Management module — next phase" @endunless>
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                    <span>Documents</span>
                </a>

                <div class="nav-section-label">Account</div>

                <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>My Profile</span>
                </a>

                @if ($currentUser->isAdministrator())
                    <div class="nav-section-label">Management</div>

                    <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}"
                       class="nav-link {{ request()->routeIs('admin.*') ? 'is-active' : '' }}"
                       @unless (Route::has('admin.dashboard')) aria-disabled="true" title="Administration module — next phase" @endunless>
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>Administration</span>
                    </a>
                @endif
            </nav>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link nav-link-button">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <button type="button" class="topbar-toggle" data-sidebar-toggle aria-label="Toggle navigation menu" aria-expanded="false">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <span class="topbar-title">@yield('heading', 'Dashboard')</span>

                @if (Route::has('notices.index'))
                    <form method="GET" action="{{ route('notices.index') }}" class="topbar-search" role="search">
                        <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search announcements..." aria-label="Search announcements">
                    </form>
                @endif

                <div class="account-menu" data-dropdown>
                    <button type="button" class="account-trigger" data-dropdown-trigger aria-expanded="false" aria-haspopup="menu">
                        <x-avatar :user="$currentUser" />
                        <span class="account-meta">
                            <span class="account-name">{{ $currentUser->name }}</span>
                            <span class="account-role">{{ $currentUser->job_title ?? $currentUser->role->label() }}</span>
                        </span>
                        <svg class="icon icon-sm text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="dropdown" data-dropdown-menu role="menu" hidden>
                        <div class="dropdown-header">
                            <div class="account-name">{{ $currentUser->name }}</div>
                            <div class="text-small text-muted">{{ $currentUser->email }}</div>
                        </div>

                        <a href="{{ route('profile.edit') }}" class="dropdown-item" role="menuitem">
                            <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>My Profile</span>
                        </a>

                        @if ($currentUser->isAdministrator() && Route::has('admin.dashboard'))
                            <a href="{{ route('admin.dashboard') }}" class="dropdown-item" role="menuitem">
                                <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <span>Administration</span>
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item" role="menuitem">
                                <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="page-content">
                @if (session('status'))
                    @php
                        $statusMessage = match (session('status')) {
                            'profile-information-updated' => 'Your profile information has been updated.',
                            'password-updated' => 'Your password has been updated.',
                            default => session('status'),
                        };
                    @endphp
                    <div class="alert alert-success" role="status" data-alert>
                        <span>{{ $statusMessage }}</span>
                        <button type="button" class="alert-dismiss" data-alert-dismiss aria-label="Dismiss">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error" role="alert" data-alert>
                        <span>{{ session('error') }}</span>
                        <button type="button" class="alert-dismiss" data-alert-dismiss aria-label="Dismiss">&times;</button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="app-footer">
                {{ config('app.name') }} Internal Intranet &middot; CENP6310 Intranet Systems Development
            </footer>
        </div>
    </div>
</body>
</html>
