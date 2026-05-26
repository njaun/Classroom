@extends('layouts.app')
@section('title', $assignment->title)
@section('content')
<div class="page-header">
    <div>
        <div style="font-size:12px;color:var(--muted);margin-bottom:4px;">
            <a href="{{ route('classes.show', $classroom) }}" style="color:var(--muted);">{{ $classroom->name }}</a> /
        </div>
        <div class="page-title">{{ $assignment->title }}</div>
        @if($assignment->due_date)
        <div class="page-subtitle">Due {{ $assignment->due_date->format('F j, Y — H:i') }}</div>
        @endif
    </div>
</div>

<div class="page-body">
    <div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start;">

        {{-- Left column --}}
        <div>
            {{-- Instructions --}}
            @if($assignment->description)
            <div class="card mb-4">
                <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:12px;">Instructions</div>
                <div style="white-space:pre-wrap;font-size:14px;line-height:1.7;">{{ $assignment->description }}</div>
            </div>
            @endif

            {{-- Attached file --}}
            @if($assignment->file_path)
            <div class="card mb-4">
                <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;">Attachment</div>
                <a href="{{ asset('storage/'.$assignment->file_path) }}" target="_blank" class="btn btn-ghost btn-sm">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    {{ $assignment->file_name }}
                </a>
            </div>
            @endif

            {{-- Teacher: submissions list --}}
            @if(auth()->user()->isTeacher() && $classroom->teacher_id === auth()->id())
            <div class="card mb-4">
                <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:16px;">
                    Submissions ({{ $allSubmissions->count() }})
                </div>
                @forelse($allSubmissions as $sub)
                <div style="padding:14px 0;border-top:1px solid var(--border);">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <img src="{{ $sub->student->avatar_url }}" style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
                            <span class="font-semibold text-sm">{{ $sub->student->name }}</span>
                        </div>
                        @if($sub->grade !== null)
                        <span class="badge badge-student">{{ $sub->grade }}/10</span>
                        @else
                        <span class="badge" style="background:rgba(245,158,11,.12);color:#f59e0b;">Needs grading</span>
                        @endif
                    </div>
                    @if($sub->comment)
                    <div class="text-sm text-muted mb-2">"{{ $sub->comment }}"</div>
                    @endif
                    @if($sub->file_path)
                    <a href="{{ asset('storage/'.$sub->file_path) }}" target="_blank" class="btn btn-ghost btn-sm mb-2">
                        📎 {{ $sub->file_name }}
                    </a>
                    @endif
                    <form method="POST" action="{{ route('assignments.grade', [$classroom, $assignment, $sub]) }}" class="flex gap-2 items-center mt-2">
                        @csrf
                        <input type="number" name="grade" min="0" max="10" value="{{ $sub->grade }}" placeholder="0–10" class="form-input" style="width:80px;">
                        <input type="text" name="teacher_feedback" value="{{ $sub->teacher_feedback }}" placeholder="Feedback…" class="form-input">
                        <button class="btn btn-primary btn-sm" style="white-space:nowrap;">Save grade</button>
                    </form>
                </div>
                @empty
                <div class="text-sm text-muted">No submissions yet.</div>
                @endforelse
            </div>
            @endif

            {{-- Student: submit work --}}
            @if(auth()->user()->isStudent())
            <div class="card mb-4">
                <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:16px;">
                    @if($submission) Your Submission @else Submit Work @endif
                </div>

                @if($submission && $submission->grade !== null)
                <div style="background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.2);border-radius:8px;padding:14px;margin-bottom:16px;">
                    <div style="font-size:24px;font-weight:600;color:#22c55e;">{{ $submission->grade }}<span style="font-size:14px;color:var(--muted);font-weight:400;">/10</span></div>
                    @if($submission->teacher_feedback)
                    <div class="text-sm text-muted mt-1">{{ $submission->teacher_feedback }}</div>
                    @endif
                </div>
                @endif

                <form method="POST" action="{{ route('assignments.submit', [$classroom, $assignment]) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">File <span style="color:var(--muted);font-weight:400;">(at least one of file or note required)</span></label>
                        <input type="file" name="file" class="form-input" style="padding:7px 12px;">
                        @if($submission && $submission->file_path)
                        <div class="text-xs text-muted mt-1">Current: <a href="{{ asset('storage/'.$submission->file_path) }}" target="_blank" style="color:var(--text);">{{ $submission->file_name }}</a></div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label class="form-label">Note to teacher <span style="color:var(--muted);font-weight:400;">(at least one of file or note required)</span></label>
                        <textarea name="comment" class="form-textarea" style="min-height:80px;" placeholder="Add a comment…">{{ $submission->comment ?? '' }}</textarea>
                    </div>
                    @error('submit')
                    <div style="color:var(--danger);font-size:13px;margin-bottom:12px;">{{ $message }}</div>
                    @enderror
                    <button class="btn btn-primary">{{ $submission ? 'Resubmit' : 'Submit work' }}</button>
                </form>
            </div>
            @endif

            {{-- Comments --}}
            <div class="card">
                <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:16px;">
                    Comments ({{ $comments->count() }})
                </div>

                @foreach($comments as $c)
                <div style="padding:12px 0;border-top:1px solid var(--border);">
                    <div class="flex items-center gap-2 mb-1">
                        <img src="{{ $c->user->avatar_url }}" style="width:24px;height:24px;border-radius:50%;object-fit:cover;">
                        <span class="text-sm font-semibold">{{ $c->user->name }}</span>
                        <span class="text-xs text-muted">{{ $c->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="text-sm" style="padding-left:32px;">{{ $c->body }}</div>
                </div>
                @endforeach

                <form method="POST" action="{{ route('assignments.comment', [$classroom, $assignment]) }}" style="margin-top:16px;" class="flex gap-2 items-start">
                    @csrf
                    <img src="{{ auth()->user()->avatar_url }}" style="width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0;margin-top:1px;">
                    <div style="flex:1;">
                        <textarea name="body" class="form-input" style="resize:none;min-height:38px;" placeholder="Add a class comment…" required></textarea>
                        <button class="btn btn-primary btn-sm mt-2">Post</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Right sidebar --}}
        <div>
            <div class="card">
                <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:14px;">Details</div>
                <div style="display:grid;gap:10px;">
                    <div>
                        <div class="text-xs text-muted">Class</div>
                        <div class="text-sm">{{ $classroom->name }}</div>
                    </div>
                    @if($assignment->due_date)
                    <div>
                        <div class="text-xs text-muted">Due</div>
                        <div class="text-sm">
                            {{ $assignment->due_date->format('M j, Y · H:i') }}
                            @if($assignment->due_date->isPast()) <span style="color:var(--danger);font-size:11px;">Overdue</span> @endif
                        </div>
                    </div>
                    @endif
                    <div>
                        <div class="text-xs text-muted">Posted</div>
                        <div class="text-sm">{{ $assignment->created_at->format('M j, Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection