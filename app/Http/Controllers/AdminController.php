<?php

namespace App\Http\Controllers;

use App\Models\ActionHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!auth()->user()->isAdmin()) abort(403);
        $users   = User::latest()->get();
        $history = ActionHistory::with('user')->latest()->take(50)->get();
        return view('admin.dashboard', compact('users', 'history'));
    }

    public function updateUser(Request $request, User $user)
    {
        if (!auth()->user()->isAdmin()) abort(403);
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'role'     => 'required|in:admin,teacher,student',
            'password' => 'nullable|min:8',
        ]);

        $user->name  = $data['name'];
        $user->email = $data['email'];
        $user->role  = $data['role'];
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        ActionHistory::log('admin_update_user', "Admin updated user: {$user->name} (role: {$user->role})");
        return back()->with('success', 'User updated!');
    }

    public function deleteUser(User $user)
    {
        if (!auth()->user()->isAdmin()) abort(403);
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot delete yourself.']);
        }
        ActionHistory::log('admin_delete_user', "Admin deleted user: {$user->name}");
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}