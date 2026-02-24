<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $employees = User::where('role', '!=', 'superadmin')
                        ->where('is_active', true)
                        ->orderBy('name')
                        ->get();

        return view('payroll.index', compact('employees'));
    }

    public function processPayroll(Request $request, $employeeId)
    {
        $employee = User::findOrFail($employeeId);

        if ($employee->role === 'superadmin') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot process payroll for superadmin'
            ]);
        }

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'create',
            'payroll',
            "Processed payroll for employee {$employee->name}",
            [],
            [
                'employee_id' => $employee->id,
                'salary' => $employee->salary ?? 0,
                'processed_date' => now()->format('Y-m-d')
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Payroll processed successfully for ' . $employee->name
        ]);
    }

    public function processAllPayroll(Request $request)
    {
        $employees = User::where('role', '!=', 'superadmin')
                        ->where('is_active', true)
                        ->get();

        $processedCount = 0;
        foreach ($employees as $employee) {
            // Log activity for each employee
            \App\Models\ActivityLog::logActivity(
                'create',
                'payroll',
                "Processed payroll for employee {$employee->name}",
                [],
                [
                    'employee_id' => $employee->id,
                    'salary' => $employee->salary ?? 0,
                    'processed_date' => now()->format('Y-m-d')
                ]
            );
            $processedCount++;
        }

        return response()->json([
            'success' => true,
            'message' => "Payroll processed for {$processedCount} employees",
            'count' => $processedCount
        ]);
    }
}
