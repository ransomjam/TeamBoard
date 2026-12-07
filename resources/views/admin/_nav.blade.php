<div class="tabs" role="navigation" aria-label="Administration sections">
    <a href="{{ route('admin.dashboard') }}" class="tab-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
        Overview
    </a>
    <a href="{{ route('admin.employees.index') }}" class="tab-link {{ request()->routeIs('admin.employees.*') ? 'is-active' : '' }}">
        Employees
    </a>
    <a href="{{ route('admin.departments.index') }}" class="tab-link {{ request()->routeIs('admin.departments.*') ? 'is-active' : '' }}">
        Departments
    </a>
    <a href="{{ route('admin.notices.index') }}" class="tab-link {{ request()->routeIs('admin.notices.*') ? 'is-active' : '' }}">
        Announcements
    </a>
    <a href="{{ route('admin.documents.index') }}" class="tab-link {{ request()->routeIs('admin.documents.*') ? 'is-active' : '' }}">
        Documents
    </a>
</div>
