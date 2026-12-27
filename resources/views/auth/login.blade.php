@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
    <div class="form-narrow">
        <h1>Sign in</h1>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus @error('email') aria-invalid="true" @enderror>
            </label>
            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
            <label>Password
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <div class="form-actions">
                <button type="submit">Sign in</button>
                <span>No account yet? <a href="{{ route('register') }}">Create one</a></span>
            </div>
        </form>
    </div>
@endsection
