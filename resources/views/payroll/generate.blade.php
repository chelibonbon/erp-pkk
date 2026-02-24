@extends('layouts.app')

@section('title', 'Generate Payroll')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Generate Payroll</h1>
        <div class="flex space-x-4 mt-4">
            <a href="{{ route('payroll.index') }}" class="text-blue-600 hover:text-blue-800">Employees</a>
            <a href="{{ route('payroll.generate') }}" class="text-green-600 hover:text-green-800">Generate Payroll</a>
        </div>
    </div>

    <!-- Payroll Period Selection -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <form method="POST" action="{{ route('payroll.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Month</label>
                    <select name="month" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ now()->month($m)->format('F') }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                    <select name="year" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        @foreach(range(date('Y') - 2, date('Y') + 1) as $y)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Employees</label>
                <div class="max-h-60 overflow-y-auto border border-gray-300 rounded-md">
                    @foreach($employees as $employee)
                        <div class="flex items-center p-3 hover:bg-gray-50 border-b">
                            <input type="checkbox" name="employee_ids[]" value="{{ $employee->id }}" 
                                   class="mr-3" id="employee_{{ $employee->id }}">
                            <label for="employee_{{ $employee->id }}" class="flex-1 cursor-pointer">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <span class="font-medium text-gray-900">{{ $employee->name }}</span>
                                        <span class="text-sm text-gray-500 ml-2">{{ $employee->role }}</span>
                                    </div>
                                    <span class="text-sm text-gray-900">Rp {{ number_format($employee->salary, 2) }}</span>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-500">
                    <span id="selectedCount">0</span> employees selected
                </div>
                <div class="space-x-3">
                    <button type="button" onclick="selectAll()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Select All
                    </button>
                    <button type="button" onclick="deselectAll()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Deselect All
                    </button>
                    <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        <i class="fas fa-calculator mr-2"></i>Generate Payroll
                    </button>
                </div>
            </div>
        </form>
    </div>

    @if($payrollData)
        <!-- Payroll Preview -->
        <div class="bg-white shadow rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-medium text-gray-900">Payroll Preview</h3>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Total Payroll Amount</p>
                        <p class="text-2xl font-bold text-green-600">Rp {{ number_format($totalPayroll, 2) }}</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Base Salary</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Attendance Days</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gross Salary</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deductions</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Net Salary</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($payrollData as $data)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $data['employee']->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $data['employee']->employee_id }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        Rp {{ number_format($data['base_salary'], 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $data['attendance_days'] }} / {{ $data['working_days'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">
                                        Rp {{ number_format($data['gross_salary'], 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">
                                        Rp {{ number_format($data['total_deductions'], 2) }}
                                        <div class="text-xs text-gray-500">
                                            Tax: Rp {{ number_format($data['tax_deduction'], 2) }}<br>
                                            Insurance: Rp {{ number_format($data['insurance_deduction'], 2) }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-blue-600">
                                        Rp {{ number_format($data['net_salary'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <form method="POST" action="{{ route('payroll.export') }}">
                        @csrf
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="hidden" name="year" value="{{ $year }}">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <i class="fas fa-download mr-2"></i>Export to CSV
                        </button>
                    </form>
                    <button type="submit" form="payrollForm" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        <i class="fas fa-save mr-2"></i>Confirm & Save Payroll
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('input[name="employee_ids[]"]:checked');
    document.getElementById('selectedCount').textContent = checkboxes.length;
}

function selectAll() {
    const checkboxes = document.querySelectorAll('input[name="employee_ids[]"]');
    checkboxes.forEach(checkbox => checkbox.checked = true);
    updateSelectedCount();
}

function deselectAll() {
    const checkboxes = document.querySelectorAll('input[name="employee_ids[]"]');
    checkboxes.forEach(checkbox => checkbox.checked = false);
    updateSelectedCount();
}

// Update count when checkboxes change
document.addEventListener('change', function(e) {
    if (e.target.type === 'checkbox' && e.target.name === 'employee_ids[]') {
        updateSelectedCount();
    }
});

// Initial count update
updateSelectedCount();
</script>
@endsection
