@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="page-header">
    <div class="flex items-center justify-between">
        <div>
            <div class="page-title">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', $user->name)[0] }}</div>
            <div class="page-subtitle">{{ now()->format('l, F j') }}</div>
        </div>
        @if($user->isTeacher())
        <a href="{{ route('classes.create') }}" class="btn btn-primary">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
            New Class
        </a>
        @elseif($user->isStudent())
        <a href="{{ route('classes.join') }}" class="btn btn-primary">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
            Join Class
        </a>
        @endif
    </div>
</div>

<div class="page-body">
    @if($classes->isEmpty())
    <div class="card" style="text-align:center;padding:60px 20px;">
        <div style="font-size:40px;margin-bottom:12px;">📚</div>
        <div class="font-semibold" style="font-size:16px;">No classes yet</div>
        <div class="text-muted text-sm mt-2">
            @if($user->isTeacher()) Create your first class to get started.
            @else Ask your teacher for the class code to join.
            @endif
        </div>
    </div>
    @else
    <div class="class-grid">
        @foreach($classes as $class)
        <a href="{{ route('classes.show', $class) }}" class="class-card">
            <div class="class-card-header" style="background:{{ $class->color }}18; border-bottom: 1px solid {{ $class->color }}30;">
                <div>
                    <div class="class-card-name">{{ $class->name }}</div>
                    <div style="font-size:12px; color:{{ $class->color }}; margin-top:2px; font-weight:500;">
                        @if($user->isTeacher()) {{ $class->students_count }} students
                        @else {{ $class->teacher->name }}
                        @endif
                    </div>
                </div>
            </div>
            <div class="class-card-body">
                <div class="class-card-meta">
                    <span>{{ $class->assignments_count }} assignments</span>
                    @if($user->isTeacher())
                    <span style="font-family:'DM Mono',monospace;font-size:11px;">{{ $class->code }}</span>
                    @endif
                </div>
                @if($class->description)
                <div class="text-sm text-muted mt-2" style="overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">{{ $class->description }}</div>
                @endif
            </div>
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
