@extends('layouts.app')

@section('title', 'Manage Documents')
@section('heading', 'Administration')

@section('content')
    <div class="page-header">
        <div>
            <h1>All Shared Documents</h1>
            <p>Review, download or remove documents uploaded across the intranet.</p>
        </div>

        <a href="{{ route('documents.create') }}" class="btn btn-primary">Upload Document</a>
    </div>

    @include('admin._nav')

    <form method="GET" action="{{ route('admin.documents.index') }}" class="card filter-bar">
        <div class="filter-search">
            <input
                type="search"
                name="search"
                value="{{ $filters['search'] }}"
                class="form-control"
                placeholder="Search documents by title..."
                aria-label="Search documents"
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
                <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    @if ($documents->isEmpty())
        <div class="card empty-state">
            <strong>No documents match your filters</strong>
            <span>Try clearing your search or upload a new document.</span>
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
                            <th>Date</th>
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
                                <td><span class="badge badge-info">{{ $document->category->label() }}</span></td>
                                <td>{{ $document->uploader->name }}</td>
                                <td>{{ $document->formatted_file_size }}</td>
                                <td>{{ $document->created_at->format('j M Y') }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('documents.download', $document) }}" class="btn btn-primary btn-sm">Download</a>

                                        <form method="POST" action="{{ route('documents.destroy', $document) }}" data-confirm="Delete '{{ $document->title }}' permanently?">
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

        {{ $documents->links() }}
    @endif
@endsection
