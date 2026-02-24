@extends('layouts.app')

@section('title', 'Payroll Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Payroll Details</h1>
        <a href="{{ route('payroll.index') }}" class="text-blue-600 hover:text-blue-800">← Back to Payroll</a>
    </div>

    <!-- Employee Info -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <div class="flex items-center mb-6">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-user text-blue-600 text-2xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $employee->name }}</h2>
                <p class="text-gray-600">{{ $employee->email }}</p>
                <p class="text-sm text-gray-500">Employee ID: {{ $employee->employee_id }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Employment Information</h3>
                <dl class="space-y-2">
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-gray-500">Role:</dt>
                        <dd class="text-sm text-gray-900">{{ ucfirst($employee->role) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-gray-500">Join Date:</dt>
                        <dd class="text-sm text-gray-900">{{ $employee->join_date ? $employee->join_date->format('d M Y') : 'Not set' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-gray-500">Status:</dt>
                        <dd class="text-sm text-gray-900">
                            @if($employee->is_active)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Payroll Period</h3>
                <dl class="space-y-2">
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-gray-500">Period:</dt>
                        <dd class="text-sm text-gray-900">{{ now()->month($month)->format('F') }} {{ $year }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-gray-500">Working Days:</dt>
                        <dd class="text-sm text-gray-900">{{ $workingDays }} days</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-gray-500">Attendance Days:</dt>
                        <dd class="text-sm text-gray-900">{{ $attendanceDays }} days</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <!-- Salary Breakdown -->
    <div class="bg-white shadow rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Salary Breakdown</h3>
            
            <div class="space-y-4">
                <!-- Base Salary -->
                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Base Salary</p>
                        <p class="text-xs text-gray-400">Monthly rate</p>
                    </div>
                    <p class="text-lg font-bold text-gray-900">Rp {{ number_format($baseSalary, 2) }}</p>
                </div>

                <!-- Gross Salary -->
                <div class="flex justify-between items-center p-4 bg-green-50 rounded-lg">
                    <div>
                        <p class="text-sm font-medium text-green-800">Gross Salary</p>
                        <p class="text-xs text-green-600">Base × ({{ $attendanceDays }}/{{ $workingDays }} days)</p>
                    </div>
                    <p class="text-lg font-bold text-green-600">Rp {{ number_format($grossSalary, 2) }}</p>
                </div>

                <!-- Deductions -->
                <div class="p-4 bg-red-50 rounded-lg">
                    <h4 class="text-sm font-medium text-red-800 mb-3">Deductions</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-red-600">Tax (5%):</span>
                            <span class="text-sm font-medium text-red-600">Rp {{ number_format($taxDeduction, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-red-600">Insurance (2%):</span>
                            <span class="text-sm font-medium text-red-600">Rp {{ number_format($insuranceDeduction, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-red-200">
                            <span class="text-sm font-medium text-red-800">Total Deductions:</span>
                            <span class="text-lg font-bold text-red-600">Rp {{ number_format($totalDeductions, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Net Salary -->
                <div class="flex justify-between items-center p-4 bg-blue-50 rounded-lg">
                    <div>
                        <p class="text-sm font-medium text-blue-800">Net Salary</p>
                        <p class="text-xs text-blue-600">Take-home pay</p>
                    </div>
                    <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($netSalary, 2) }}</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 flex justify-end space-x-3">
                <button onclick="window.print()" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                    <i class="fas fa-print mr-2"></i>Print
                </button>
                <form method="POST" action="{{ route('payroll.export') }}">
                    @csrf
                    <input type="hidden" name="month" value="{{ $month }}">
                    <input type="hidden" name="year" value="{{ $year }}">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="fas fa-download mr-2"></i>Export PDF
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
