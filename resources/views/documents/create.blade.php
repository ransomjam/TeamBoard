@extends('layouts.app')

@section('title', 'Upload Document')
@section('heading', 'Documents')

@section('content')
    <div class="page-header">
        <div>
            <h1>Upload Document</h1>
            <p>Add a shared file to the organisational document repository.</p>
        </div>
        <a href="{{ route('documents.index') }}" class="btn btn-secondary">&larr; Back to Documents</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="title" class="form-label">Document title</label>
                        <input
                            id="title"
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            class="form-control @error('title') is-invalid @enderror"
                            required
                            autofocus
                            placeholder="e.g. Staff Leave Request Form"
                        >
                        @error('title')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category" class="form-label">Category</label>
                        <select id="category" name="category" class="form-control @error('category') is-invalid @enderror" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->value }}" @selected(old('category') === $category->value)>
                                    {{ $category->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description (optional)</label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        style="min-height: 110px;"
                        placeholder="Briefly describe what this document contains and when staff should use it..."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="file" class="form-label">Select file</label>
                    <input
                        id="file"
                        type="file"
                        name="file"
                        class="form-control @error('file') is-invalid @enderror"
                        required
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.png,.jpg,.jpeg"
                    >
                    <div class="form-hint">
                        Accepted formats: PDF, Word, Excel, PowerPoint, TXT, CSV, PNG, JPG. Maximum size: 10 MB.
                    </div>
                    @error('file')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('documents.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Upload Document</button>
                </div>
            </form>
        </div>
    </div>
@endsection
