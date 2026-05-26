<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isTeacher()) {
            $classes = $user->taughtClasses()->withCount(['students', 'assignments'])->latest()->get();
        } else {
            $classes = $user->enrolledClasses()->withCount(['assignments'])->latest()->get();
        }

        return view('dashboard.index', compact('user', 'classes'));
    }
}
