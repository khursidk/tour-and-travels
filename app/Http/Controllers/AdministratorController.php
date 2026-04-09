<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdministratorController extends Controller
{
    public function index()
    {
        $administrators = User::orderBy('id', 'asc')->get();
        return view('admin.administrators.index', compact('administrators'));
    }

    public function create()
    {
        return view('admin.administrators.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        return redirect()->route('admin.administrators.index')->with('success', 'Admin created successfully.');
    }

    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('admin.administrators.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $admin->id,
        ]);

        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.administrators.index')->with('success', 'Admin updated successfully.');
    }

    public function toggleStatus($id)
    {
        // Prevent disabling yourself
        if (Auth::id() == $id) {
            return redirect()->back()->with('error', 'You cannot disable your own account.');
        }

        $admin = User::findOrFail($id);
        $admin->is_active = !$admin->is_active;
        $admin->save();

        $status = $admin->is_active ? 'enabled' : 'disabled';
        return redirect()->back()->with('success', "Admin account $status successfully.");
    }

    public function resetPassword($id)
    {
        $admin = User::findOrFail($id);
        return view('admin.administrators.reset_password', compact('admin'));
    }

    public function updatePassword(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $admin->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.administrators.index')->with('success', 'Password reset successfully.');
    }
}
