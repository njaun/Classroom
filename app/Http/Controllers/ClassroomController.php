<?php

namespace App\Http\Controllers;

use App\Models\ActionHistory;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function show(Classroom $classroom)
    {
        $user = auth()->user();

        if ($user->isStudent() && !$classroom->students->contains($user)) {
            abort(403);
        }
        if ($user->isTeacher() && $classroom->teacher_id !== $user->id) {
            abort(403);
        }

        $assignments = $classroom->assignments()->with('submissions')->latest()->get();
        $students    = $classroom->students()->get();

        return view('classes.show', compact('classroom', 'assignments', 'students'));
    }

    public function create()
    {
        if (!auth()->user()->isTeacher() && !auth()->user()->isAdmin()) abort(403);
        return view('classes.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isTeacher() && !auth()->user()->isAdmin()) abort(403);

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'color'       => 'nullable|string|max:7',
        ]);

        $classroom = Classroom::create([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'teacher_id'  => auth()->id(),
            'code'        => Classroom::generateCode(),
            'color'       => $data['color'] ?? '#6366f1',
        ]);

        ActionHistory::log('create_class', "Created class: {$classroom->name}");
        return redirect()->route('classes.show', $classroom)->with('success', 'Class created!');
    }

    public function joinForm()
    {
        return view('classes.join');
    }

    public function join(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $classroom = Classroom::where('code', strtoupper($request->code))->first();

        if (!$classroom) {
            return back()->withErrors(['code' => 'Class not found. Check the code and try again.']);
        }

        $user = auth()->user();

        if ($classroom->students->contains($user)) {
            return back()->withErrors(['code' => 'You are already in this class.']);
        }

        $classroom->students()->attach($user->id);
        ActionHistory::log('join_class', "Joined class: {$classroom->name}");

        return redirect()->route('classes.show', $classroom)->with('success', 'Joined class!');
    }

    public function qrCode(Classroom $classroom)
    {
        return view('classes.qr', compact('classroom'));
    }
}