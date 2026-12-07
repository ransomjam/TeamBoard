@extends('layouts.app')

@section('title', $document->title)
@section('heading', 'Documents')

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $document->title }}</h1>
            <p>Shared document metadata and secure download.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('documents.index') }}" class="btn btn-secondary">&larr; All Documents</a>
            <a href="{{ route('documents.download', $document) }}" class="btn btn-primary">Download File</a>

            @can('delete', $document)
                <form method="POST" action="{{ route('documents.destroy', $document) }}" data-confirm="Delete this document permanently?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="meta-strip">
            <span><span class="badge badge-info">{{ $document->category->label() }}</span></span>
            <span>File: <strong>{{ $document->original_filename }}</strong></span>
            <span>Size: <strong>{{ $document->formatted_file_size }}</strong></span>
            <span>
                Uploaded by:
                @if ($document->uploader->is_active)
                    <a href="{{ route('employees.show', $document->uploader) }}"><strong>{{ $document->uploader->name }}</strong></a>
                @else
                    <strong>{{ $document->uploader->name }}</strong>
                @endif
            </span>
            <span>Date: <strong>{{ $document->created_at->format('j M Y, H:i') }}</strong></span>
        </div>

        <div class="card-body">
            @if ($document->description)
                <div class="notice-body">{{ $document->description }}</div>
            @else
                <p class="text-muted">No additional description was provided for this document.</p>
            @endif
        </div>
    </div>
@endsection
