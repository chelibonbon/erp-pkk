<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::where('is_active', true)
                            ->when($request->search, function($query, $search) {
                                $query->where('name', 'like', "%{$search}%")
                                      ->orWhere('email', 'like', "%{$search}%")
                                      ->orWhere('phone', 'like', "%{$search}%");
                            })
                            ->paginate(10);
        
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string|max:50',
            'credit_limit' => 'required|numeric|min:0',
        ]);

        $customer = Customer::create($request->all());

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'create',
            'customers',
            "Created new customer: {$customer->name}",
            [],
            [
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'credit_limit' => $customer->credit_limit
            ]
        );

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string|max:50',
            'credit_limit' => 'required|numeric|min:0',
        ]);

        // Store old values for logging
        $oldValues = [
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'credit_limit' => $customer->credit_limit
        ];

        $customer->update($request->all());

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'update',
            'customers',
            "Updated customer: {$customer->name}",
            $oldValues,
            [
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'credit_limit' => $customer->credit_limit
            ]
        );

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customerName = $customer->name;
        $customer->update(['is_active' => false]);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'delete',
            'customers',
            "Deleted customer: {$customerName}",
            [
                'name' => $customerName,
                'email' => $customer->email,
                'is_active' => true
            ],
            [
                'name' => $customerName,
                'email' => $customer->email,
                'is_active' => false
            ]
        );

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}
