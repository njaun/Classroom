<?php

namespace App\Http\Controllers;

use App\Models\ActionHistory;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Comment;
use App\Models\Submission;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function show(Classroom $classroom, Assignment $assignment)
    {
        $user = auth()->user();
        $submission = null;
        $allSubmissions = [];

        if ($user->isStudent()) {
            $submission = $assignment->submissionByStudent($user->id);
        }

        if ($user->isTeacher() && $classroom->teacher_id === $user->id) {
            $allSubmissions = $assignment->submissions()->with('student')->get();
        }

        $comments = $assignment->comments()->with('user')->latest()->get();

        return view('assignments.show', compact('classroom', 'assignment', 'submission', 'allSubmissions', 'comments'));
    }

    public function create(Classroom $classroom)
    {
        if (!auth()->user()->isTeacher() || $classroom->teacher_id !== auth()->id()) abort(403);
        return view('assignments.create', compact('classroom'));
    }

    public function store(Request $request, Classroom $classroom)
    {
        if (!auth()->user()->isTeacher() || $classroom->teacher_id !== auth()->id()) abort(403);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date',
            'file'        => 'nullable|file|max:20480',
        ]);

        $filePath = null;
        $fileName = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('assignments', 'public');
            $fileName = $file->getClientOriginalName();
        }

        $assignment = $classroom->assignments()->create([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'due_date'    => $data['due_date'] ?? null,
            'file_path'   => $filePath,
            'file_name'   => $fileName,
        ]);

        ActionHistory::log('create_assignment', "Created assignment: {$assignment->title} in class: {$classroom->name}");
        return redirect()->route('classes.show', $classroom)->with('success', 'Assignment created!');
    }

    public function submit(Request $request, Classroom $classroom, Assignment $assignment)
    {
        $request->validate([
            'file'    => 'nullable|file|max:20480',
            'comment' => 'nullable|string|max:1000',
        ]);

        if (!$request->hasFile('file') && empty(trim($request->comment ?? ''))) {
            return back()->withErrors(['submit' => 'Please attach a file or write a note before submitting.']);
        }

        $filePath = null;
        $fileName = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('submissions', 'public');
            $fileName = $file->getClientOriginalName();
        }

        Submission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => auth()->id()],
            ['file_path' => $filePath, 'file_name' => $fileName, 'comment' => $request->comment]
        );

        ActionHistory::log('submit_assignment', "Submitted assignment: {$assignment->title}");
        return back()->with('success', 'Work submitted!');
    }

    public function grade(Request $request, Classroom $classroom, Assignment $assignment, Submission $submission)
    {
        if (!auth()->user()->isTeacher() || $classroom->teacher_id !== auth()->id()) abort(403);

        $data = $request->validate([
            'grade'            => 'required|integer|min:0|max:10',
            'teacher_feedback' => 'nullable|string|max:1000',
        ]);

        $submission->update($data);
        ActionHistory::log('grade_submission', "Graded submission for assignment: {$assignment->title}");
        return back()->with('success', 'Grade saved!');
    }

    public function comment(Request $request, Classroom $classroom, Assignment $assignment)
    {
        $request->validate(['body' => 'required|string|max:1000']);

        Comment::create([
            'assignment_id' => $assignment->id,
            'user_id'       => auth()->id(),
            'body'          => $request->body,
        ]);

        ActionHistory::log('comment', "Commented on assignment: {$assignment->title}");
        return back()->with('success', 'Comment posted!');
    }
}