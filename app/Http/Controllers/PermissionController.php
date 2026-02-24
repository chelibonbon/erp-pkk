<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $roles = ['superadmin', 'manager', 'employee', 'finance', 'supplier'];
        
        // Menu permissions based on existing menu structure
        $menuPermissions = [
            'products' => 'Products',
            'categories' => 'Categories', 
            'customers' => 'Customers',
            'suppliers' => 'Suppliers',
            'inventory-movements' => 'Inventory Movements',
            'purchases' => 'Purchases',
            'sales' => 'Sales',
            'financial-reports' => 'Financial Reports',
            'payroll' => 'Payroll Management',
            'users' => 'User Management',
            'activity-logs' => 'Activity Logs',
        ];

        return view('permissions.index', compact('roles', 'menuPermissions'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'role' => 'required|in:superadmin,manager,employee,finance,supplier',
            'permissions' => 'required|array',
        ]);

        $role = $request->role;
        $permissions = $request->permissions;

        // Update all users with this role
        $users = User::where('role', $role)->get();
        
        foreach ($users as $user) {
            $user->permissions = $permissions;
            $user->save();
        }

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'update',
            'permissions',
            "Updated menu permissions for role: {$role}",
            [],
            [
                'role' => $role,
                'permissions' => $permissions,
                'users_updated' => $users->count()
            ]
        );

        return redirect()->route('permissions.index')->with('success', 'Menu permissions updated successfully.');
    }
}
