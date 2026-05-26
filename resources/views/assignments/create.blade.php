@extends('layouts.app')
@section('title', 'New Assignment')
@section('content')
<div class="page-header">
    <div class="page-title">New Assignment</div>
    <div class="page-subtitle">{{ $classroom->name }}</div>
</div>

<div class="page-body">
    <div style="max-width:560px;">
        @if($errors->any())
        <div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        @endif

        <div class="card">
            <form method="POST" action="{{ route('assignments.store', $classroom) }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-input" value="{{ old('title') }}" required placeholder="Assignment title">
                </div>
                <div class="form-group">
                    <label class="form-label">Instructions <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                    <textarea name="description" class="form-textarea" placeholder="Describe what students need to do…">{{ old('description') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Due date <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                    <input type="datetime-local" name="due_date" class="form-input" value="{{ old('due_date') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Attachment <span style="color:var(--muted);font-weight:400;">(optional, max 20MB)</span></label>
                    <input type="file" name="file" class="form-input" style="padding:7px 12px;">
                </div>
                <div class="flex gap-2 mt-2">
                    <button type="submit" class="btn btn-primary">Create assignment</button>
                    <a href="{{ route('classes.show', $classroom) }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
