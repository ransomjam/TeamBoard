@extends('layouts.app')

@section('title', 'Manage Announcements')
@section('heading', 'Administration')

@section('content')
    <div class="page-header">
        <div>
            <h1>All Announcements</h1>
            <p>Review, edit or remove any published, draft or expired announcement.</p>
        </div>

        <a href="{{ route('notices.create') }}" class="btn btn-primary">New Announcement</a>
    </div>

    @include('admin._nav')

    <form method="GET" action="{{ route('admin.notices.index') }}" class="card filter-bar">
        <div class="filter-search">
            <input
                type="search"
                name="search"
                value="{{ $filters['search'] }}"
                class="form-control"
                placeholder="Search title or body..."
                aria-label="Search announcements"
            >
        </div>

        <div class="filter-select">
            <select name="category" class="form-control" aria-label="Filter by category">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->value }}" @selected($filters['category'] === $category->value)>
                        {{ $category->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-select">
            <select name="priority" class="form-control" aria-label="Filter by priority">
                <option value="">All Priorities</option>
                @foreach ($priorities as $priority)
                    <option value="{{ $priority->value }}" @selected($filters['priority'] === $priority->value)>
                        {{ $priority->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-select">
            <select name="status" class="form-control" aria-label="Filter by status">
                <option value="">All Statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($filters['status'] === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            @if ($filters['search'] !== '' || $filters['category'] !== '' || $filters['priority'] !== '' || $filters['status'] !== '')
                <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    @if ($notices->isEmpty())
        <div class="card empty-state">
            <strong>No announcements match your filters</strong>
            <span>Try clearing your filters or create a new announcement.</span>
        </div>
    @else
        <div class="card">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Expires</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($notices as $notice)
                            @php
                                $isExpired = $notice->expires_at !== null && $notice->expires_at->lt(today());
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('notices.show', $notice) }}" class="user-cell-name">{{ $notice->title }}</a>
                                    <div class="text-small text-muted">
                                        {{ $notice->published_at ? 'Published '.$notice->published_at->format('j M Y') : 'Created '.$notice->created_at->format('j M Y') }}
                                    </div>
                                </td>
                                <td>{{ $notice->author->name }}</td>
                                <td><span class="badge badge-info">{{ $notice->category->label() }}</span></td>
                                <td><span class="badge badge-{{ $notice->priority->value }}">{{ $notice->priority->label() }}</span></td>
                                <td>
                                    @if ($notice->status === \App\Enums\NoticeStatus::Draft)
                                        <span class="badge badge-draft">Draft</span>
                                    @elseif ($isExpired)
                                        <span class="badge badge-inactive">Expired</span>
                                    @else
                                        <span class="badge badge-success">Published</span>
                                    @endif
                                </td>
                                <td>{{ $notice->expires_at?->format('j M Y') ?? '—' }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('notices.edit', $notice) }}" class="btn btn-secondary btn-sm">Edit</a>

                                        <form method="POST" action="{{ route('notices.destroy', $notice) }}" data-confirm="Delete '{{ $notice->title }}' permanently?">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="redirect_to" value="admin">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $notices->links() }}
    @endif
@endsection
