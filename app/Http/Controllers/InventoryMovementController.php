<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Exports\StockReportExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class InventoryMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with('product')
                              ->orderBy('created_at', 'desc');

        // Filter by product
        if ($request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        // Filter by type
        if ($request->type) {
            $query->where('type', $request->type);
        }

        // Filter by date range
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $movements = $query->paginate(50);
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('inventory-movements.index', compact('movements', 'products'));
    }

    public function lowStockAlert()
    {
        $lowStockProducts = Product::whereRaw('stock_quantity <= min_stock')
                                  ->where('is_active', true)
                                  ->orderBy('stock_quantity', 'asc')
                                  ->get();

        return view('inventory-movements.low-stock', compact('lowStockProducts'));
    }

    public function stockReport()
    {
        $products = Product::where('is_active', true)
                          ->orderBy('name')
                          ->get();

        $totalProducts = $products->count();
        $lowStockCount = $products->filter(function($product) {
            return $product->stock_quantity <= $product->min_stock;
        })->count();

        $totalStockValue = $products->sum(function($product) {
            return $product->stock_quantity * $product->purchase_price;
        });

        return view('inventory-movements.stock-report', compact('products', 'totalProducts', 'lowStockCount', 'totalStockValue'));
    }

    public function exportStockReport()
    {
        return Excel::download(new StockReportExport, 'stock_report_' . date('Y-m-d') . '.xlsx');
    }
}
