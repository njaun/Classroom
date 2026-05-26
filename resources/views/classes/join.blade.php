@extends('layouts.app')
@section('title', 'Join Class')
@section('content')
<div class="page-header">
    <div class="page-title">Join a class</div>
    <div class="page-subtitle">Enter the code your teacher shared with you</div>
</div>

<div class="page-body">
    <div style="max-width:400px;">
        @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="card">
            <form method="POST" action="{{ route('classes.join.post') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Class code</label>
                    <input
                        type="text"
                        name="code"
                        class="form-input font-mono"
                        style="font-size:20px;letter-spacing:.15em;text-transform:uppercase;text-align:center;"
                        maxlength="6"
                        placeholder="XXXXXX"
                        autocomplete="off"
                        required
                    >
                    <div class="text-xs text-muted mt-2">6-character code, e.g. 85XYQT</div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Join class</button>
            </form>
        </div>
    </div>
</div>
@endsection
