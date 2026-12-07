@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
    <h1>Reset your password</h1>
    <p class="lead">Enter your staff email address and we will generate a password reset link.</p>

    @if (session('status'))
        <div class="alert alert-success" role="status">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                required
                autofocus
                autocomplete="username"
            >
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block">Send Password Reset Link</button>
    </form>

    <p class="auth-footnote">
        <a href="{{ route('login') }}">&larr; Back to sign in</a>
    </p>
@endsection
