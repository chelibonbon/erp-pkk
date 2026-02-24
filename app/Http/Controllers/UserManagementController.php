<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->search, function($query, $search) {
                        $query->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%")
                              ->orWhere('employee_id', 'like', "%{$search}%");
                    })
                    ->when($request->role, function($query, $role) {
                        $query->where('role', $role);
                    })
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
        
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'employee_id' => 'required|string|max:20|unique:users',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'salary' => 'required|numeric|min:0',
            'join_date' => 'required|date',
            'role' => 'required|in:superadmin,manager,employee,finance,supplier',
            'permissions' => 'nullable|array',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'employee_id' => $request->employee_id,
            'phone' => $request->phone,
            'address' => $request->address,
            'birth_date' => $request->birth_date,
            'salary' => $request->salary,
            'join_date' => $request->join_date,
            'role' => $request->role,
            'is_active' => true,
            'permissions' => $request->permissions ?? [],
        ]);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'create',
            'users',
            "Created new user: {$user->name}",
            [],
            [
                'name' => $user->name,
                'email' => $user->email,
                'employee_id' => $user->employee_id,
                'role' => $user->role,
                'is_active' => $user->is_active
            ]
        );

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'salary' => 'required|numeric|min:0',
            'join_date' => 'required|date',
            'role' => 'required|in:superadmin,manager,employee,finance,supplier',
            'permissions' => 'nullable|array',
        ]);

        // Store old values for logging
        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active
        ];

        $user->update($request->except('password'));

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'update',
            'users',
            "Updated user: {$user->name}",
            $oldValues,
            [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => $user->is_active
            ]
        );

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Cannot deactivate your own account.');
        }

        $oldStatus = $user->is_active;
        $user->update(['is_active' => !$user->is_active]);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'update',
            'users',
            "Toggled user status: {$user->name}",
            ['is_active' => $oldStatus],
            ['is_active' => $user->is_active]
        );
        
        $status = $user->is_active ? 'activated' : 'deactivated';
        return redirect()->route('users.index')->with('success', "User {$status} successfully.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Cannot delete your own account.');
        }

        // Check if user has related records
        if ($user->payrolls()->count() > 0 || $user->createdTransactions()->count() > 0) {
            return redirect()->route('users.index')->with('error', 'Cannot delete user with existing records.');
        }

        $userName = $user->name;
        $user->delete();
        
        // Log activity
        \App\Models\ActivityLog::logActivity(
            'delete',
            'users',
            "Deleted user: {$userName}",
            [
                'name' => $userName,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => $user->is_active
            ],
            []
        );
        
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }
}
