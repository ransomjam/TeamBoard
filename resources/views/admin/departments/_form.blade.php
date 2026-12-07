@php
    $editing = isset($department);
@endphp

<div class="form-row">
    <div class="form-group">
        <label for="name" class="form-label">Department name</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $department->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror"
            required
            autofocus
            placeholder="e.g. Information Technology"
        >
        @error('name')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="code" class="form-label">Department code</label>
        <input
            id="code"
            type="text"
            name="code"
            value="{{ old('code', $department->code ?? '') }}"
            class="form-control @error('code') is-invalid @enderror"
            required
            maxlength="10"
            placeholder="e.g. IT"
        >
        <div class="form-hint">Short alphanumeric identifier (up to 10 characters).</div>
        @error('code')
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
        placeholder="Summarise the responsibilities of this department..."
    >{{ old('description', $department->description ?? '') }}</textarea>
    @error('description')
        <div class="form-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-actions">
    <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">
        {{ $editing ? 'Save Changes' : 'Create Department' }}
    </button>
</div>
