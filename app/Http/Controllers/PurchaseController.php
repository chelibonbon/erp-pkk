<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $purchases = Purchase::with(['supplier', 'purchaseDetails.product'])
                            ->when($request->search, function($query, $search) {
                                $query->where('invoice_number', 'like', "%{$search}%");
                            })
                            ->orderBy('created_at', 'desc')
                            ->paginate(10);
        
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)->pluck('name', 'id');
        $products = Product::where('is_active', true)->get();
        
        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $totalAmount = collect($request->products)->sum(function($product) {
            return $product['quantity'] * $product['unit_price'];
        });

        $grandTotal = $totalAmount - $request->discount + $request->tax;

        $purchase = Purchase::create([
            'invoice_number' => 'PO-' . date('YmdHis'),
            'supplier_id' => $request->supplier_id,
            'purchase_date' => $request->purchase_date,
            'total_amount' => $totalAmount,
            'discount' => $request->discount,
            'tax' => $request->tax,
            'grand_total' => $grandTotal,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        foreach ($request->products as $product) {
            PurchaseDetail::create([
                'purchase_id' => $purchase->id,
                'product_id' => $product['id'],
                'quantity' => $product['quantity'],
                'unit_price' => $product['unit_price'],
                'total_price' => $product['quantity'] * $product['unit_price'],
            ]);
        }

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'create',
            'purchases',
            "Created new purchase: {$purchase->invoice_number}",
            [],
            [
                'invoice_number' => $purchase->invoice_number,
                'supplier_id' => $purchase->supplier_id,
                'grand_total' => $purchase->grand_total,
                'status' => $purchase->status
            ]
        );

        return redirect()->route('purchases.index')->with('success', 'Purchase created successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'purchaseDetails.product']);
        return view('purchases.show', compact('purchase'));
    }

    public function receive(Purchase $purchase)
    {
        $oldStatus = $purchase->status;
        $purchase->update(['status' => 'received']);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'update',
            'purchases',
            "Received purchase: {$purchase->invoice_number}",
            ['status' => $oldStatus],
            ['status' => 'received']
        );

        return redirect()->route('purchases.index')->with('success', 'Purchase received successfully.');
    }

    public function destroy(Purchase $purchase)
    {
        if ($purchase->status === 'received') {
            return redirect()->route('purchases.index')->with('error', 'Cannot delete received purchase.');
        }

        $invoiceNumber = $purchase->invoice_number;
        $purchaseDetails = $purchase->purchaseDetails()->get();
        
        $purchase->purchaseDetails()->delete();
        $purchase->delete();
        
        // Log activity
        \App\Models\ActivityLog::logActivity(
            'delete',
            'purchases',
            "Deleted purchase: {$invoiceNumber}",
            [
                'invoice_number' => $invoiceNumber,
                'status' => $purchase->status,
                'details_count' => $purchaseDetails->count()
            ],
            []
        );
        
        return redirect()->route('purchases.index')->with('success', 'Purchase deleted successfully.');
    }
}
