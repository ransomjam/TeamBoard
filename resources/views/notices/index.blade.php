@extends('layouts.app')

@section('title', 'Announcements')
@section('heading', 'Announcements')

@section('content')
    <div class="page-header">
        <div>
            <h1>Announcements &amp; Notice Board</h1>
            <p>Browse official organisational updates or publish a notice for your colleagues.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('notices.create') }}" class="btn btn-primary">
                <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>New Announcement</span>
            </a>
        </div>
    </div>

    <div class="tabs" role="tablist" aria-label="Announcement view">
        <a href="{{ route('notices.index') }}" class="tab-link {{ $filters['scope'] !== 'mine' ? 'is-active' : '' }}">
            Published Board
        </a>
        <a href="{{ route('notices.index', ['scope' => 'mine']) }}" class="tab-link {{ $filters['scope'] === 'mine' ? 'is-active' : '' }}">
            My Announcements
        </a>
    </div>

    <form method="GET" action="{{ route('notices.index') }}" class="card filter-bar">
        @if ($filters['scope'] === 'mine')
            <input type="hidden" name="scope" value="mine">
        @endif

        <div class="filter-search">
            <input
                type="search"
                name="search"
                value="{{ $filters['search'] }}"
                class="form-control"
                placeholder="Search by title or content..."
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

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            @if ($filters['search'] !== '' || $filters['category'] !== '' || $filters['priority'] !== '')
                <a href="{{ route('notices.index', $filters['scope'] === 'mine' ? ['scope' => 'mine'] : []) }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    @php
        $hasFilters = $filters['search'] !== '' || $filters['category'] !== '' || $filters['priority'] !== '';
    @endphp

    @if ($notices->isEmpty())
        <div class="card empty-state">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
            </svg>
            @if ($hasFilters)
                <strong>No announcements match your filters</strong>
                <span>Try clearing your search criteria or publish a new announcement.</span>
            @elseif ($filters['scope'] === 'mine')
                <strong>You have not created any announcements yet</strong>
                <span>Create your first announcement to share updates with your colleagues.</span>
            @else
                <strong>No published announcements yet</strong>
                <span>Published announcements from your team will appear here.</span>
            @endif
        </div>
    @else
        <div class="notice-list-card">
            @foreach ($notices as $notice)
                @php
                    $isExpired = $notice->expires_at !== null && $notice->expires_at->lt(today());
                @endphp
                <article class="card notice-card">
                    <div class="notice-card-head">
                        <a href="{{ route('notices.show', $notice) }}" class="notice-card-title">{{ $notice->title }}</a>

                        <div class="notice-badges">
                            <span class="badge badge-{{ $notice->priority->value }}">{{ $notice->priority->label() }}</span>
                            <span class="badge badge-info">{{ $notice->category->label() }}</span>
                            @if ($notice->status === \App\Enums\NoticeStatus::Draft)
                                <span class="badge badge-draft">Draft</span>
                            @elseif ($isExpired)
                                <span class="badge badge-inactive">Expired</span>
                            @endif
                        </div>
                    </div>

                    <p class="notice-excerpt">{{ Str::limit($notice->body, 220) }}</p>

                    <div class="notice-card-footer">
                        <div>
                            Published by <strong>{{ $notice->author->name }}</strong>
                            @if ($notice->author->department)
                                ({{ $notice->author->department->name }})
                            @endif
                            &middot;
                            @if ($notice->published_at)
                                {{ $notice->published_at->format('j M Y, H:i') }}
                            @else
                                Not yet published
                            @endif
                            @if ($notice->expires_at)
                                &middot; Expires {{ $notice->expires_at->format('j M Y') }}
                            @endif
                        </div>

                        <div class="header-actions">
                            <a href="{{ route('notices.show', $notice) }}" class="btn btn-secondary btn-sm">Read More</a>
                            @can('update', $notice)
                                <a href="{{ route('notices.edit', $notice) }}" class="btn btn-secondary btn-sm">Edit</a>
                            @endcan
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $notices->links() }}
    @endif
@endsection
