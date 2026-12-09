@extends('layouts.app')

@section('title', 'Documents')
@section('heading', 'Documents')

@section('content')
    <div class="page-header">
        <div>
            <h1>Shared Document Repository</h1>
            <p>Access organisational policies, templates, forms and shared resources.</p>
        </div>

        <a href="{{ route('documents.create') }}" class="btn btn-primary">
            <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
            </svg>
            <span>Upload Document</span>
        </a>
    </div>

    <form method="GET" action="{{ route('documents.index') }}" class="card filter-bar">
        <div class="filter-search">
            <input
                type="search"
                name="search"
                value="{{ $filters['search'] }}"
                class="form-control"
                placeholder="Search documents by title..."
                aria-label="Search documents by title"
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

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            @if ($filters['search'] !== '' || $filters['category'] !== '')
                <a href="{{ route('documents.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    @php
        $hasFilters = $filters['search'] !== '' || $filters['category'] !== '';
    @endphp

    @if ($documents->isEmpty())
        <div class="card empty-state">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
            </svg>
            @if ($hasFilters)
                <strong>No documents match your filters</strong>
                <span>Try clearing your search or category filter, or upload a new document.</span>
            @else
                <strong>No shared documents yet</strong>
                <span>Upload the first shared document for your team.</span>
            @endif
        </div>
    @else
        <div class="card">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Category</th>
                            <th>Uploaded By</th>
                            <th>Size</th>
                            <th>Uploaded</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($documents as $document)
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="file-chip">{{ $document->extension ?: 'FILE' }}</div>
                                        <div>
                                            <a href="{{ route('documents.show', $document) }}" class="user-cell-name">{{ $document->title }}</a>
                                            <div class="text-small text-muted">{{ $document->original_filename }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $document->category->label() }}</span>
                                </td>
                                <td>{{ $document->uploader->name }}</td>
                                <td>{{ $document->formatted_file_size }}</td>
                                <td>{{ $document->created_at->format('j M Y') }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('documents.show', $document) }}" class="btn btn-secondary btn-sm">Details</a>
                                        <a href="{{ route('documents.download', $document) }}" class="btn btn-primary btn-sm">Download</a>
                                        @can('delete', $document)
                                            <form method="POST" action="{{ route('documents.destroy', $document) }}" data-confirm="Delete '{{ $document->title }}' permanently?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $documents->links() }}
    @endif
@endsection
