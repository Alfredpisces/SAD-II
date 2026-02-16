<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Check if user can manage users
    private function authorize()
    {
        if (!auth()->user()->hasAnyRole(['admin', 'manager'])) {
            abort(403, 'Unauthorized access.');
        }
    }

    // Only for creating Cashier and Barista accounts
    public function index()
    {
        $this->authorize();

        $users = User::with('roles')
            ->whereHas('roles', function ($query) {
                $query->whereIn('slug', ['cashier', 'barista']);
            })
            ->paginate(15);
            
        return view('admin.users.index', compact('users'));
    }

    // Show create user form (Cashier & Barista only)
    public function create()
    {
        $this->authorize();

        // Only allow creating Cashier and Barista roles
        $roles = Role::whereIn('slug', ['cashier', 'barista'])->get();
        return view('admin.users.create', compact('roles'));
    }

    // Store new Cashier or Barista user
    public function store(Request $request)
    {
        $this->authorize();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        // Check if the role is only cashier or barista
        $role = Role::find($validated['role_id']);
        if (!in_array($role->slug, ['cashier', 'barista'])) {
            abort(403, 'You can only create Cashier and Barista accounts.');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Assign role
        $user->roles()->attach($validated['role_id']);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Staff account created successfully!');
    }

    // Show edit user form (Cashier & Barista only)
    public function edit(User $user)
    {
        $this->authorize();

        // Check if user is cashier or barista
        if (!$user->hasAnyRole(['cashier', 'barista'])) {
            abort(403, 'You can only edit Cashier and Barista accounts.');
        }

        $roles = Role::whereIn('slug', ['cashier', 'barista'])->get();
        $userRole = $user->roles()->first();
        
        return view('admin.users.edit', compact('user', 'roles', 'userRole'));
    }

    // Update Cashier or Barista user
    public function update(Request $request, User $user)
    {
        $this->authorize();

        // Check if user is cashier or barista
        if (!$user->hasAnyRole(['cashier', 'barista'])) {
            abort(403, 'You can only edit Cashier and Barista accounts.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        // Check if the role is only cashier or barista
        $role = Role::find($validated['role_id']);
        if (!in_array($role->slug, ['cashier', 'barista'])) {
            abort(403, 'You can only assign Cashier and Barista roles.');
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'] ? Hash::make($validated['password']) : $user->password,
        ]);

        // Update role
        $user->roles()->sync([$validated['role_id']]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Staff account updated successfully!');
    }

    // Delete Cashier or Barista user
    public function destroy(User $user)
    {
        $this->authorize();

        // Check if user is cashier or barista
        if (!$user->hasAnyRole(['cashier', 'barista'])) {
            abort(403, 'You can only delete Cashier and Barista accounts.');
        }

        $user->delete();
        
        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Staff account deleted successfully!');
    }
}