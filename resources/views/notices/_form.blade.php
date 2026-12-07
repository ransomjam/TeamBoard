@php
    $editing = isset($notice);
@endphp

<div class="form-group">
    <label for="title" class="form-label">Announcement title</label>
    <input
        id="title"
        type="text"
        name="title"
        value="{{ old('title', $notice->title ?? '') }}"
        class="form-control @error('title') is-invalid @enderror"
        required
        autofocus
        placeholder="e.g. Scheduled Intranet Maintenance This Friday"
    >
    @error('title')
        <div class="form-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label for="category" class="form-label">Category</label>
        <select id="category" name="category" class="form-control @error('category') is-invalid @enderror" required>
            @foreach ($categories as $category)
                <option value="{{ $category->value }}" @selected(old('category', $notice->category->value ?? '') === $category->value)>
                    {{ $category->label() }}
                </option>
            @endforeach
        </select>
        @error('category')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="priority" class="form-label">Priority</label>
        <select id="priority" name="priority" class="form-control @error('priority') is-invalid @enderror" required>
            @foreach ($priorities as $priority)
                <option value="{{ $priority->value }}" @selected(old('priority', $notice->priority->value ?? 'normal') === $priority->value)>
                    {{ $priority->label() }}
                </option>
            @endforeach
        </select>
        @error('priority')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="status" class="form-label">Publication status</label>
        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status', $notice->status->value ?? 'published') === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        @error('status')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="expires_at" class="form-label">Expiry date (optional)</label>
        <input
            id="expires_at"
            type="date"
            name="expires_at"
            value="{{ old('expires_at', isset($notice) ? $notice->expires_at?->toDateString() : '') }}"
            class="form-control @error('expires_at') is-invalid @enderror"
        >
        <div class="form-hint">Leave blank if this announcement does not expire.</div>
        @error('expires_at')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="body" class="form-label">Announcement content</label>
    <textarea
        id="body"
        name="body"
        class="form-control @error('body') is-invalid @enderror"
        required
        placeholder="Write the full announcement details for staff..."
    >{{ old('body', $notice->body ?? '') }}</textarea>
    @error('body')
        <div class="form-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-actions">
    <a href="{{ $editing ? route('notices.show', $notice) : route('notices.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">
        {{ $editing ? 'Save Changes' : 'Save Announcement' }}
    </button>
</div>
