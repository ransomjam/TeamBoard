@php
    $editing = isset($employee);
@endphp

<div class="form-row">
    <div class="form-group">
        <label for="name" class="form-label">Full name</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $employee->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror"
            required
            autofocus
        >
        @error('name')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="email" class="form-label">Email address</label>
        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email', $employee->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror"
            required
        >
        @error('email')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="role" class="form-label">Role</label>
        <select id="role" name="role" class="form-control @error('role') is-invalid @enderror" required>
            @foreach ($roles as $role)
                <option value="{{ $role->value }}" @selected(old('role', $employee->role->value ?? 'employee') === $role->value)>
                    {{ $role->label() }}
                </option>
            @endforeach
        </select>
        @error('role')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="department_id" class="form-label">Department</label>
        <select id="department_id" name="department_id" class="form-control @error('department_id') is-invalid @enderror">
            <option value="">Unassigned</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected((string) old('department_id', $employee->department_id ?? '') === (string) $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="job_title" class="form-label">Job title / position</label>
        <input
            id="job_title"
            type="text"
            name="job_title"
            value="{{ old('job_title', $employee->job_title ?? '') }}"
            class="form-control @error('job_title') is-invalid @enderror"
            placeholder="e.g. Systems Analyst"
        >
        @error('job_title')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="phone" class="form-label">Phone number (optional)</label>
        <input
            id="phone"
            type="text"
            name="phone"
            value="{{ old('phone', $employee->phone ?? '') }}"
            class="form-control @error('phone') is-invalid @enderror"
            placeholder="+44 7700 900123"
        >
        @error('phone')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="date_joined" class="form-label">Date joined (optional)</label>
        <input
            id="date_joined"
            type="date"
            name="date_joined"
            value="{{ old('date_joined', isset($employee) ? $employee->date_joined?->toDateString() : '') }}"
            class="form-control @error('date_joined') is-invalid @enderror"
        >
        @error('date_joined')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="photo" class="form-label">Profile photograph (optional)</label>
        <input
            id="photo"
            type="file"
            name="photo"
            accept="image/jpeg,image/png,image/webp"
            class="form-control @error('photo') is-invalid @enderror"
        >
        <div class="form-hint">JPG, PNG or WebP up to 2 MB.</div>
        @error('photo')
            <div class="form-error">{{ $message }}</div>
        @enderror

        @if ($editing && $employee->profile_photo_path)
            <label class="checkbox" style="margin-top: 8px;">
                <input type="checkbox" name="remove_photo" value="1">
                <span>Remove existing photograph</span>
            </label>
        @endif
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="password" class="form-label">{{ $editing ? 'New password (leave blank to keep current)' : 'Initial password' }}</label>
        <input
            id="password"
            type="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            {{ $editing ? '' : 'required' }}
            autocomplete="new-password"
        >
        @error('password')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation" class="form-label">Confirm password</label>
        <input
            id="password_confirmation"
            type="password"
            name="password_confirmation"
            class="form-control"
            {{ $editing ? '' : 'required' }}
            autocomplete="new-password"
        >
    </div>
</div>

<div class="form-group">
    <input type="hidden" name="is_active" value="0">
    <label class="checkbox">
        <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $employee->is_active ?? true))>
        <span>Account is active (employee can sign in and access TeamBoard)</span>
    </label>
</div>

<div class="form-actions">
    <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">
        {{ $editing ? 'Save Employee Changes' : 'Register Employee' }}
    </button>
</div>
