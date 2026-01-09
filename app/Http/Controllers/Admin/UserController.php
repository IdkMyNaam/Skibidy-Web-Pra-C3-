<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Only allow admins to access this page
        if (!auth()->user()->admin) {  // Changed from is_admin to admin
            abort(403, 'Unauthorized action.');
        }

        $users = User::orderBy('admin', 'desc')  // Changed from is_admin to admin
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function toggleAdmin(Request $request, $id)
    {
        // Only allow admins to do this
        if (!auth()->user()->admin) {  // Changed from is_admin to admin
            abort(403, 'Unauthorized action.');
        }

        $user = User::findOrFail($id);

        // Prevent users from removing their own admin rights
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot modify your own admin rights.');
        }

        $user->admin = !$user->admin;  // Changed from is_admin to admin
        $user->save();

        $message = $user->admin  // Changed from is_admin to admin
            ? "Successfully granted admin rights to {$user->name}!"
            : "Successfully removed admin rights from {$user->name}.";

        return redirect()->back()->with('success', $message);
    }
}
