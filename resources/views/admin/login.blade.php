@extends('layouts.admin')

@section('title', 'Administrator Sign In — Project Luna')

@section('content')
    <section class="confirmation-shell" style="min-height: calc(100svh - 4rem);" aria-labelledby="admin-login-title">
        <div class="confirmation-card" style="text-align: left; max-width: 28rem;">
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <span class="landing-eyebrow">Private Sanctuary</span>
                <h1 id="admin-login-title" class="confirmation-title" style="margin-bottom: 0.35rem;">
                    Administrator Sign In
                </h1>
                <p class="confirmation-copy" style="margin-bottom: 0;">
                    Sign in with your administrator username or email.
                </p>
            </div>

            @if (session('status'))
                <div class="luna-alert luna-alert--info" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="luna-alert luna-alert--error" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="luna-field-group">
                    <label for="login" class="luna-label">Username or Email</label>
                    <input
                        id="login"
                        name="login"
                        type="text"
                        class="luna-input"
                        value="{{ old('login') }}"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="luna-field-group">
                    <label for="password" class="luna-label">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="luna-input"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="luna-btn" style="width: 100%; margin-top: 0.5rem;">
                    Sign In
                </button>
            </form>
        </div>
    </section>
@endsection
