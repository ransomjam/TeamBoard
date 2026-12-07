@extends('layouts.app')

@section('title', 'My Profile')
@section('heading', 'My Profile')

@section('content')
    <div class="page-header">
        <div>
            <h1>My Profile</h1>
            <p>View your employee record and manage your account details and password.</p>
        </div>
    </div>

    <div class="profile-grid">
        <aside class="card">
            <div class="card-body profile-summary">
                <x-avatar :user="$user" size="lg" />
                <h2>{{ $user->name }}</h2>
                <p class="text-muted text-small">{{ $user->job_title ?? 'Staff Member' }}</p>

                <dl class="detail-list">
                    <div>
                        <dt>Role</dt>
                        <dd><span class="badge badge-info">{{ $user->role->label() }}</span></dd>
                    </div>
                    <div>
                        <dt>Department</dt>
                        <dd>{{ $user->department?->name ?? 'Unassigned' }}</dd>
                    </div>
                    <div>
                        <dt>Date Joined</dt>
                        <dd>{{ $user->date_joined?->format('j M Y') ?? 'Not recorded' }}</dd>
                    </div>
                    <div>
                        <dt>Status</dt>
                        <dd>{{ $user->is_active ? 'Active' : 'Inactive' }}</dd>
                    </div>
                </dl>
            </div>
        </aside>

        <div class="stack">
            <section class="card">
                <div class="card-header">
                    <h2>Contact Information</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('user-profile-information.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name" class="form-label">Full name</label>
                                <input
                                    id="name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    class="form-control @error('name', 'updateProfileInformation') is-invalid @enderror"
                                    required
                                >
                                @error('name', 'updateProfileInformation')
                                    <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email address</label>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    class="form-control @error('email', 'updateProfileInformation') is-invalid @enderror"
                                    required
                                >
                                @error('email', 'updateProfileInformation')
                                    <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone" class="form-label">Phone number</label>
                                <input
                                    id="phone"
                                    type="text"
                                    name="phone"
                                    value="{{ old('phone', $user->phone) }}"
                                    class="form-control @error('phone', 'updateProfileInformation') is-invalid @enderror"
                                    placeholder="+44 7700 900123"
                                >
                                @error('phone', 'updateProfileInformation')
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
                                    class="form-control @error('photo', 'updateProfileInformation') is-invalid @enderror"
                                >
                                <div class="form-hint">JPG, PNG or WebP up to 2 MB.</div>
                                @error('photo', 'updateProfileInformation')
                                    <div class="form-error">{{ $message }}</div>
                                @enderror

                                @if ($user->profile_photo_path)
                                    <label class="checkbox" style="margin-top: 8px;">
                                        <input type="checkbox" name="remove_photo" value="1">
                                        <span>Remove current photograph</span>
                                    </label>
                                @endif
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2>Change Password</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('user-password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="current_password" class="form-label">Current password</label>
                            <input
                                id="current_password"
                                type="password"
                                name="current_password"
                                class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                required
                                autocomplete="current-password"
                            >
                            @error('current_password', 'updatePassword')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="password" class="form-label">New password</label>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                    required
                                    autocomplete="new-password"
                                >
                                @error('password', 'updatePassword')
                                    <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation" class="form-label">Confirm new password</label>
                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    class="form-control"
                                    required
                                    autocomplete="new-password"
                                >
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
