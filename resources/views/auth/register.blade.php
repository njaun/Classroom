@extends('layouts.auth')
@section('title', 'Register')
@section('content')
<div class="auth-title">Create account</div>
<div class="auth-subtitle">Join IPB Classroom as a student</div>

@if($errors->any())
<div style="background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.25);color:#ef4444;padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;">
    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
</div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">Full name</label>
        <input type="text" name="name" class="form-input" value="{{ old('name') }}" required autofocus placeholder="Your name">
    </div>
    <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-input" value="{{ old('email') }}" required placeholder="you@email.com">
    </div>
    <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-input" required placeholder="Min. 8 characters">
    </div>
    <div class="form-group">
        <label class="form-label">Confirm password</label>
        <input type="password" name="password_confirmation" class="form-input" required placeholder="Repeat password">
    </div>
    <button type="submit" class="btn-full">Create account</button>
</form>
<div class="auth-link">Have an account? <a href="{{ route('login') }}">Sign in</a></div>
@endsection
