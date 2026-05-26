@extends('layouts.auth')
@section('title', 'Sign In')
@section('content')
<div class="auth-title">Sign in</div>
<div class="auth-subtitle">Welcome back to IPB Classroom</div>

@if($errors->any())
<div style="background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.25);color:#ef4444;padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-input" value="{{ old('email') }}" required autofocus placeholder="you@email.com">
    </div>
    <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-input" required placeholder="••••••••">
    </div>
    <button type="submit" class="btn-full">Sign in</button>
</form>
<div class="auth-link">No account? <a href="{{ route('register') }}">Register</a></div>
@endsection
