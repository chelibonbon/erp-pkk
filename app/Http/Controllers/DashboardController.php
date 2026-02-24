<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Customer;
use App\Models\Supplier;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalSuppliers = Supplier::count();
        
        $todaySales = Sale::whereDate('sale_date', Carbon::today())->sum('grand_total');
        $todayPurchases = Purchase::whereDate('purchase_date', Carbon::today())->sum('grand_total');
        
        $monthSales = Sale::whereMonth('sale_date', Carbon::now()->month)
                          ->whereYear('sale_date', Carbon::now()->year)
                          ->sum('grand_total');
        
        $monthPurchases = Purchase::whereMonth('purchase_date', Carbon::now()->month)
                                 ->whereYear('purchase_date', Carbon::now()->year)
                                 ->sum('grand_total');

        $lowStockProducts = Product::whereRaw('stock_quantity <= min_stock')
                                  ->where('is_active', true)
                                  ->get();

        $recentSales = Sale::with('customer')
                          ->orderBy('created_at', 'desc')
                          ->take(5)
                          ->get();

        $recentPurchases = Purchase::with('supplier')
                                   ->orderBy('created_at', 'desc')
                                   ->take(5)
                                   ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCustomers', 
            'totalSuppliers',
            'todaySales',
            'todayPurchases',
            'monthSales',
            'monthPurchases',
            'lowStockProducts',
            'recentSales',
            'recentPurchases'
        ));
    }
}
