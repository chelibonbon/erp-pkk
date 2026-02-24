<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $suppliers = Supplier::where('is_active', true)
                            ->when($request->search, function($query, $search) {
                                $query->where('name', 'like', "%{$search}%")
                                      ->orWhere('email', 'like', "%{$search}%")
                                      ->orWhere('phone', 'like', "%{$search}%");
                            })
                            ->paginate(10);
        
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:suppliers',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:50',
        ]);

        $supplier = Supplier::create($request->all());

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'create',
            'suppliers',
            "Created new supplier: {$supplier->name}",
            [],
            [
                'name' => $supplier->name,
                'email' => $supplier->email,
                'phone' => $supplier->phone,
                'contact_person' => $supplier->contact_person
            ]
        );

        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:suppliers,email,' . $supplier->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:50',
        ]);

        // Store old values for logging
        $oldValues = [
            'name' => $supplier->name,
            'email' => $supplier->email,
            'phone' => $supplier->phone,
            'contact_person' => $supplier->contact_person
        ];

        $supplier->update($request->all());

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'update',
            'suppliers',
            "Updated supplier: {$supplier->name}",
            $oldValues,
            [
                'name' => $supplier->name,
                'email' => $supplier->email,
                'phone' => $supplier->phone,
                'contact_person' => $supplier->contact_person
            ]
        );

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplierName = $supplier->name;
        $supplier->update(['is_active' => false]);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'delete',
            'suppliers',
            "Deleted supplier: {$supplierName}",
            [
                'name' => $supplierName,
                'email' => $supplier->email,
                'is_active' => true
            ],
            [
                'name' => $supplierName,
                'email' => $supplier->email,
                'is_active' => false
            ]
        );

        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
