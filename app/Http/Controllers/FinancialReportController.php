<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Exports\FinancialReportExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->date_from ?: now()->startOfMonth()->format('Y-m-d');
        $dateTo = $request->date_to ?: now()->endOfMonth()->format('Y-m-d');

        // Get sales data
        $sales = Sale::whereBetween('created_at', [$dateFrom, $dateTo])
                     ->where('status', 'completed')
                     ->get();

        // Get purchases data
        $purchases = Purchase::whereBetween('created_at', [$dateFrom, $dateTo])
                          ->where('status', 'received')
                          ->get();

        // Calculate totals
        $totalRevenue = $sales->sum('grand_total');
        $totalCost = $purchases->sum(function($purchase) {
            return $purchase->purchaseDetails->sum(function($detail) {
                return $detail->quantity * $detail->unit_price;
            });
        });
        $grossProfit = $totalRevenue - $totalCost;
        $profitMargin = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0;
        
        // Get unpaid sales
        $unpaidSales = Sale::where('payment_status', '!=', 'paid')
                              ->where('status', 'completed')
                              ->get();

        $totalUnpaid = $unpaidSales->sum('remaining_amount');

        // Top selling products
        $topProducts = SaleDetail::selectRaw('product_id, SUM(quantity) as total_sold, SUM(total_price) as total_revenue')
                               ->whereHas('sale', function($query) use ($dateFrom, $dateTo) {
                                   $query->whereBetween('created_at', [$dateFrom, $dateTo])
                                         ->where('status', 'completed');
                               })
                               ->with('product')
                               ->groupBy('product_id')
                               ->orderBy('total_revenue', 'desc')
                               ->limit(10)
                               ->get();

        return view('financial-reports.index', compact(
            'sales', 'purchases', 'totalRevenue', 'totalCost', 
            'grossProfit', 'profitMargin', 'unpaidSales', 'totalUnpaid', 
            'topProducts', 'dateFrom', 'dateTo'
        ));
    }

    public function profitLoss(Request $request)
    {
        $year = $request->year ?: now()->year;
        $month = $request->month;

        // Monthly data
        if ($month) {
            $startDate = now()->year($year)->month($month)->startOfMonth();
            $endDate = now()->year($year)->month($month)->endOfMonth();
        } else {
            // Yearly data
            $startDate = now()->year($year)->startOfYear();
            $endDate = now()->year($year)->endOfYear();
        }

        $sales = Sale::whereBetween('created_at', [$startDate, $endDate])
                     ->where('status', 'completed')
                     ->get();

        $purchases = Purchase::whereBetween('created_at', [$startDate, $endDate])
                          ->where('status', 'received')
                          ->get();

        $monthlyData = [];
        $totalRevenue = 0;
        $totalCost = 0;

        if (!$month) {
            // Group by month for yearly view
            for ($i = 1; $i <= 12; $i++) {
                $monthStart = now()->year($year)->month($i)->startOfMonth();
                $monthEnd = now()->year($year)->month($i)->endOfMonth();
                
                $monthSales = $sales->filter(function($sale) use ($monthStart, $monthEnd) {
                    return $sale->created_at >= $monthStart && $sale->created_at <= $monthEnd;
                });
                
                $monthPurchases = $purchases->filter(function($purchase) use ($monthStart, $monthEnd) {
                    return $purchase->created_at >= $monthStart && $purchase->created_at <= $monthEnd;
                });

                $monthlyRevenue = $monthSales->sum('grand_total');
                $monthlyCost = $monthPurchases->sum(function($purchase) {
                    return $purchase->purchaseDetails->sum(function($detail) {
                        return $detail->quantity * $detail->unit_price;
                    });
                });

                $monthlyData[] = [
                    'month' => $i,
                    'month_name' => now()->month($i)->format('F'),
                    'revenue' => $monthlyRevenue,
                    'cost' => $monthlyCost,
                    'profit' => $monthlyRevenue - $monthlyCost
                ];

                $totalRevenue += $monthlyRevenue;
                $totalCost += $monthlyCost;
            }
        }

        // Calculate totals for the view
        $grossProfit = $totalRevenue - $totalCost;

        return view('financial-reports.profit-loss', compact(
            'monthlyData', 'year', 'month', 'totalRevenue', 'totalCost', 'grossProfit'
        ));
    }

    public function unpaidSales()
    {
        $unpaidSales = Sale::with(['customer', 'saleDetails.product'])
                              ->where('payment_status', '!=', 'paid')
                              ->where('status', 'completed')
                              ->orderBy('created_at', 'desc')
                              ->paginate(20);

        $totalUnpaid = $unpaidSales->getCollection()->sum('remaining_amount');

        return view('financial-reports.unpaid-sales', compact('unpaidSales', 'totalUnpaid'));
    }

    public function exportExcel(Request $request)
    {
        $dateFrom = $request->date_from ?: now()->startOfMonth()->format('Y-m-d');
        $dateTo = $request->date_to ?: now()->endOfMonth()->format('Y-m-d');
        
        return Excel::download(new FinancialReportExport($dateFrom, $dateTo), 'financial_report_' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $dateFrom = $request->date_from ?: now()->startOfMonth()->format('Y-m-d');
        $dateTo = $request->date_to ?: now()->endOfMonth()->format('Y-m-d');

        // Get sales data
        $sales = Sale::whereBetween('created_at', [$dateFrom, $dateTo])
                     ->where('status', 'completed')
                     ->get();

        // Get purchases data
        $purchases = Purchase::whereBetween('created_at', [$dateFrom, $dateTo])
                          ->where('status', 'received')
                          ->get();

        // Calculate totals
        $totalRevenue = $sales->sum('grand_total');
        $totalCost = $purchases->sum(function($purchase) {
            return $purchase->purchaseDetails->sum(function($detail) {
                return $detail->quantity * $detail->unit_price;
            });
        });
        $grossProfit = $totalRevenue - $totalCost;
        $profitMargin = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0;
        
        // Get unpaid sales
        $unpaidSales = Sale::where('payment_status', '!=', 'paid')
                              ->where('status', 'completed')
                              ->get();

        $totalUnpaid = $unpaidSales->sum('remaining_amount');

        // Top selling products
        $topProducts = SaleDetail::selectRaw('product_id, SUM(quantity) as total_sold, SUM(total_price) as total_revenue')
                               ->whereHas('sale', function($query) use ($dateFrom, $dateTo) {
                                   $query->whereBetween('created_at', [$dateFrom, $dateTo])
                                         ->where('status', 'completed');
                               })
                               ->with('product')
                               ->groupBy('product_id')
                               ->orderBy('total_revenue', 'desc')
                               ->limit(10)
                               ->get();

        $pdf = Pdf::loadView('financial-reports.pdf', compact(
            'sales', 'purchases', 'totalRevenue', 'totalCost', 
            'grossProfit', 'profitMargin', 'unpaidSales', 'totalUnpaid', 
            'topProducts', 'dateFrom', 'dateTo'
        ))
                   ->setPaper('a4')
                   ->setOption('defaultFont', 'helvetica')
                   ->setOption('isRemoteEnabled', true);

        return $pdf->download('financial_report_' . date('Y-m-d') . '.pdf');
    }

    public function exportProfitLoss(Request $request)
    {
        $year = $request->year ?: now()->year;
        $month = $request->month;

        if ($month) {
            $startDate = now()->year($year)->month($month)->startOfMonth();
            $endDate = now()->year($year)->month($month)->endOfMonth();
            $filename = "profit_loss_{$year}_{$month}.csv";
        } else {
            $startDate = now()->year($year)->startOfYear();
            $endDate = now()->year($year)->endOfYear();
            $filename = "profit_loss_{$year}.csv";
        }

        $sales = Sale::whereBetween('created_at', [$startDate, $endDate])
                     ->where('status', 'completed')
                     ->get();

        $purchases = Purchase::whereBetween('created_at', [$startDate, $endDate])
                          ->where('status', 'received')
                          ->get();

        $csvData = [];
        $csvData[] = ['Period', 'Revenue', 'Cost', 'Gross Profit', 'Profit Margin %'];

        if (!$month) {
            foreach (range(1, 12) as $m) {
                $monthStart = now()->year($year)->month($m)->startOfMonth();
                $monthEnd = now()->year($year)->month($m)->endOfMonth();
                
                $monthRevenue = $sales->filter(function($sale) use ($monthStart, $monthEnd) {
                    return $sale->created_at >= $monthStart && $sale->created_at <= $monthEnd;
                })->sum('grand_total');
                
                $monthCost = $purchases->filter(function($purchase) use ($monthStart, $monthEnd) {
                    return $purchase->created_at >= $monthStart && $purchase->created_at <= $monthEnd;
                })->sum(function($purchase) {
                    return $purchase->purchaseDetails->sum(function($detail) {
                        return $detail->quantity * $detail->unit_price;
                    });
                });

                $profit = $monthRevenue - $monthCost;
                $margin = $monthRevenue > 0 ? ($profit / $monthRevenue) * 100 : 0;

                $csvData[] = [
                    now()->month($m)->format('F'),
                    number_format($monthRevenue, 2),
                    number_format($monthCost, 2),
                    number_format($profit, 2),
                    number_format($margin, 2) . '%'
                ];
            }
        }

        $handle = fopen('php://memory', 'w');
        fputcsv($handle, $csvData[0]);
        
        for ($i = 1; $i < count($csvData); $i++) {
            fputcsv($handle, $csvData[$i]);
        }
        
        fseek($handle, 0);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
