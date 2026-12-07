@extends('layouts.app')

@section('title', $notice->title)
@section('heading', 'Announcements')

@section('content')
    @php
        $isExpired = $notice->expires_at !== null && $notice->expires_at->lt(today());
    @endphp

    <div class="page-header">
        <div>
            <h1>{{ $notice->title }}</h1>
            <p>Internal announcement details and publication metadata.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('notices.index') }}" class="btn btn-secondary">&larr; All Announcements</a>

            @can('update', $notice)
                <a href="{{ route('notices.edit', $notice) }}" class="btn btn-secondary">Edit</a>
            @endcan

            @can('delete', $notice)
                <form method="POST" action="{{ route('notices.destroy', $notice) }}" data-confirm="Delete this announcement permanently?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            @endcan
        </div>
    </div>

    <article class="card">
        <div class="meta-strip">
            <span>
                <span class="badge badge-{{ $notice->priority->value }}">{{ $notice->priority->label() }}</span>
                <span class="badge badge-info">{{ $notice->category->label() }}</span>
                @if ($notice->status === \App\Enums\NoticeStatus::Draft)
                    <span class="badge badge-draft">Draft</span>
                @else
                    <span class="badge badge-success">Published</span>
                @endif
                @if ($isExpired)
                    <span class="badge badge-inactive">Expired</span>
                @endif
            </span>

            <span>
                Author:
                @if ($notice->author->is_active)
                    <a href="{{ route('employees.show', $notice->author) }}"><strong>{{ $notice->author->name }}</strong></a>
                @else
                    <strong>{{ $notice->author->name }}</strong>
                @endif
                @if ($notice->author->department)
                    ({{ $notice->author->department->name }})
                @endif
            </span>

            <span>
                Published:
                <strong>{{ $notice->published_at ? $notice->published_at->format('j M Y, H:i') : 'Draft (not published)' }}</strong>
            </span>

            @if ($notice->expires_at)
                <span>
                    Expires: <strong>{{ $notice->expires_at->format('j M Y') }}</strong>
                </span>
            @endif
        </div>

        <div class="card-body">
            <div class="notice-body">{{ $notice->body }}</div>
        </div>
    </article>
@endsection
