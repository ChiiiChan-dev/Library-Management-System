@extends('layouts.app')
@section('title', 'Create an account')
@section('content')
    <div class="form-narrow">
        <h1>Create an account</h1>
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <label>Name
                <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus @error('name') aria-invalid="true" @enderror>
            </label>
            @error('name')
                <small class="field-error">{{ $message }}</small>
            @enderror
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required @error('email') aria-invalid="true" @enderror>
            </label>
            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
            <label>Password
                <input type="password" name="password" autocomplete="new-password" minlength="8" required @error('password') aria-invalid="true" @enderror>
            </label>
            @error('password')
                <small class="field-error">{{ $message }}</small>
            @else
                <small class="field-help">At least 8 characters.</small>
            @enderror
            <label>Type it again
                <input type="password" name="password_confirmation" autocomplete="new-password" required>
            </label>
            <div class="form-actions">
                <button type="submit">Create account</button>
                <span>Already registered? <a href="{{ route('login') }}">Sign in</a></span>
            </div>
        </form>
    </div>
@endsection
