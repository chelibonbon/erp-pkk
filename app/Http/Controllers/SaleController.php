<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $sales = Sale::with(['customer', 'saleDetails.product'])
                    ->when($request->search, function($query, $search) {
                        $query->where('invoice_number', 'like', "%{$search}%");
                    })
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
        
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)->pluck('name', 'id');
        $products = Product::where('is_active', true)->get();
        
        return view('sales.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Check stock availability
        foreach ($request->products as $productData) {
            $product = Product::find($productData['id']);
            if ($product->stock_quantity < $productData['quantity']) {
                return back()->with('error', "Insufficient stock for product: {$product->name}");
            }
        }

        $totalAmount = collect($request->products)->sum(function($product) {
            return $product['quantity'] * $product['unit_price'];
        });

        $grandTotal = $totalAmount - $request->discount + $request->tax;

        if ($request->paid_amount > $grandTotal) {
            return back()->with('error', 'Paid amount cannot exceed grand total.');
        }

        $paymentStatus = $request->paid_amount == 0 ? 'pending' : 
                         ($request->paid_amount >= $grandTotal ? 'paid' : 'partial');

        $sale = Sale::create([
            'invoice_number' => 'SO-' . date('YmdHis'),
            'customer_id' => $request->customer_id,
            'sale_date' => $request->sale_date,
            'total_amount' => $totalAmount,
            'discount' => $request->discount,
            'tax' => $request->tax,
            'grand_total' => $grandTotal,
            'paid_amount' => $request->paid_amount,
            'payment_status' => $paymentStatus,
            'status' => 'completed',
            'notes' => $request->notes,
        ]);

        foreach ($request->products as $product) {
            SaleDetail::create([
                'sale_id' => $sale->id,
                'product_id' => $product['id'],
                'quantity' => $product['quantity'],
                'unit_price' => $product['unit_price'],
                'total_price' => $product['quantity'] * $product['unit_price'],
            ]);
        }

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'create',
            'sales',
            "Created new sale: {$sale->invoice_number}",
            [],
            [
                'invoice_number' => $sale->invoice_number,
                'customer_id' => $sale->customer_id,
                'grand_total' => $sale->grand_total,
                'payment_status' => $sale->payment_status,
                'status' => $sale->status
            ]
        );

        return redirect()->route('sales.index')->with('success', 'Sale created successfully.');
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'saleDetails.product']);
        return view('sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        if ($sale->status === 'completed') {
            return redirect()->route('sales.index')->with('error', 'Cannot delete completed sale.');
        }

        $invoiceNumber = $sale->invoice_number;
        $saleDetails = $sale->saleDetails()->get();
        
        $sale->saleDetails()->delete();
        $sale->delete();
        
        // Log activity
        \App\Models\ActivityLog::logActivity(
            'delete',
            'sales',
            "Deleted sale: {$invoiceNumber}",
            [
                'invoice_number' => $invoiceNumber,
                'status' => $sale->status,
                'details_count' => $saleDetails->count()
            ],
            []
        );
        
        return redirect()->route('sales.index')->with('success', 'Sale deleted successfully.');
    }

    public function markAsPaid(Sale $sale)
    {
        if ($sale->payment_status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Sale is already marked as paid.'
            ]);
        }

        // Update sale payment status
        $sale->payment_status = 'paid';
        $sale->paid_amount = $sale->grand_total;
        $sale->remaining_amount = 0;
        $sale->save();

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'update',
            'sales',
            "Marked sale #{$sale->id} as fully paid",
            ['payment_status' => $sale->getOriginal('payment_status')],
            ['payment_status' => 'paid', 'paid_amount' => $sale->grand_total]
        );

        return response()->json([
            'success' => true,
            'message' => 'Sale marked as paid successfully.'
        ]);
    }

    public function addPayment(Request $request, Sale $sale)
    {
        $request->validate([
            'payment_amount' => 'required|numeric|min:0.01'
        ]);

        if ($sale->payment_status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Sale is already fully paid.'
            ]);
        }

        $paymentAmount = (float) $request->payment_amount;
        $totalAmount = $sale->grand_total;

        if ($paymentAmount > $totalAmount) {
            return response()->json([
                'success' => false,
                'message' => 'Payment amount cannot exceed total amount.'
            ]);
        }

        // Update sale payment status - always mark as paid
        $sale->paid_amount = $paymentAmount;
        $sale->remaining_amount = $totalAmount - $paymentAmount;
        $sale->payment_status = 'paid'; // Always set to paid
        
        $sale->save();

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'update',
            'sales',
            "Added payment of Rp {$paymentAmount} to sale #{$sale->id}",
            [
                'paid_amount' => $sale->getOriginal('paid_amount'),
                'payment_status' => $sale->getOriginal('payment_status')
            ],
            [
                'paid_amount' => $sale->paid_amount,
                'payment_status' => $sale->payment_status
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Payment added successfully.',
            'new_status' => $sale->payment_status
        ]);
    }
}
