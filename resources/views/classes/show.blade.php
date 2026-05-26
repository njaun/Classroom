@extends('layouts.app')
@section('title', $classroom->name)
@section('content')
<div class="page-header">
    <div class="flex items-center justify-between">
        <div>
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:10px;height:10px;border-radius:50%;background:{{ $classroom->color }};flex-shrink:0;"></div>
                <div class="page-title">{{ $classroom->name }}</div>
            </div>
            <div class="page-subtitle">{{ $classroom->teacher->name }} · {{ $students->count() }} students</div>
        </div>
        <div class="flex gap-2">
            @if(auth()->user()->isTeacher() && $classroom->teacher_id === auth()->id())
            <a href="{{ route('classes.qr', $classroom) }}" class="btn btn-ghost btn-sm">QR Code</a>
            <a href="{{ route('assignments.create', $classroom) }}" class="btn btn-primary btn-sm">
                + New Assignment
            </a>
            @endif
        </div>
    </div>
</div>

<div class="page-body">
    <div style="display:grid;grid-template-columns:1fr 280px;gap:20px;align-items:start;">

        {{-- Assignments --}}
        <div>
            <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:12px;">Assignments</div>

            @forelse($assignments as $assignment)
            <a href="{{ route('assignments.show', [$classroom, $assignment]) }}" class="card" style="display:block;margin-bottom:10px;transition:border-color .15s;" onmouseover="this.style.borderColor='#444'" onmouseout="this.style.borderColor='var(--border)'">
                <div class="flex items-center justify-between">
                    <div>
                        <div style="font-weight:500;font-size:15px;">{{ $assignment->title }}</div>
                        @if($assignment->description)
                        <div class="text-sm text-muted mt-1" style="overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;">{{ $assignment->description }}</div>
                        @endif
                    </div>
                    <div style="text-align:right;flex-shrink:0;margin-left:16px;">
                        @if($assignment->due_date)
                        <div class="text-xs text-muted">Due {{ $assignment->due_date->format('M j') }}</div>
                        @endif
                        @if(auth()->user()->isTeacher())
                        <div class="text-xs text-muted mt-1">{{ $assignment->submissions->count() }} submitted</div>
                        @elseif(auth()->user()->isStudent())
                            @php $sub = $assignment->submissionByStudent(auth()->id()); @endphp
                            @if($sub)
                                @if($sub->grade !== null)
                                <div class="badge" style="background:rgba(34,197,94,.15);color:#22c55e;margin-top:4px;">{{ $sub->grade }}/10</div>
                                @else
                                <div class="badge" style="background:rgba(245,158,11,.15);color:#f59e0b;margin-top:4px;">Submitted</div>
                                @endif
                            @else
                            <div class="badge" style="background:rgba(255,255,255,.06);color:var(--muted);margin-top:4px;">Not submitted</div>
                            @endif
                        @endif
                    </div>
                </div>
            </a>
            @empty
            <div class="card" style="text-align:center;padding:40px 20px;color:var(--muted);">
                No assignments yet.
            </div>
            @endforelse
        </div>

        {{-- Sidebar info --}}
        <div>
            <div class="card">
                <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:14px;">Class Code</div>
                <div class="code-chip" style="font-size:22px;letter-spacing:.15em;display:block;text-align:center;">{{ $classroom->code }}</div>
                <div class="text-xs text-muted mt-2" style="text-align:center;">Share with students to join</div>
            </div>

            <div class="card mt-4">
                <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:14px;">Students ({{ $students->count() }})</div>
                @forelse($students as $student)
                <div class="flex items-center gap-2" style="padding:6px 0; border-bottom:1px solid var(--border);">
                    <img src="{{ $student->avatar_url }}" alt="" style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
                    <span class="text-sm">{{ $student->name }}</span>
                </div>
                @empty
                <div class="text-sm text-muted">No students yet</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
