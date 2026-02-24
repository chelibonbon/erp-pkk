<?php

namespace App\Exports;

use App\Models\Sale;
use App\Models\Purchase;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class FinancialReportExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $dateFrom;
    protected $dateTo;

    public function __construct($dateFrom = null, $dateTo = null)
    {
        $this->dateFrom = $dateFrom ?: now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = $dateTo ?: now()->endOfMonth()->format('Y-m-d');
    }

    public function collection()
    {
        $sales = Sale::whereBetween('created_at', [$this->dateFrom, $this->dateTo])
                     ->where('status', 'completed')
                     ->get();

        $purchases = Purchase::whereBetween('created_at', [$this->dateFrom, $this->dateTo])
                              ->where('status', 'received')
                              ->get();

        $totalRevenue = $sales->sum('grand_total');
        $totalCost = $purchases->sum(function($purchase) {
            return $purchase->purchaseDetails->sum(function($detail) {
                return $detail->quantity * $detail->unit_price;
            });
        });
        $grossProfit = $totalRevenue - $totalCost;
        $profitMargin = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0;

        $data = collect([
            [
                'category' => 'Revenue',
                'amount' => $totalRevenue,
                'percentage' => 100,
                'type' => 'Revenue'
            ],
            [
                'category' => 'Cost',
                'amount' => $totalCost,
                'percentage' => $totalRevenue > 0 ? ($totalCost / $totalRevenue) * 100 : 0,
                'type' => 'Cost'
            ],
            [
                'category' => 'Gross Profit',
                'amount' => $grossProfit,
                'percentage' => $profitMargin,
                'type' => 'Profit'
            ]
        ]);

        // Add individual sales
        foreach ($sales as $sale) {
            $data->push([
                'category' => 'Sale #' . $sale->id,
                'amount' => $sale->grand_total,
                'percentage' => $totalRevenue > 0 ? ($sale->grand_total / $totalRevenue) * 100 : 0,
                'type' => 'Sale'
            ]);
        }

        // Add individual purchases
        foreach ($purchases as $purchase) {
            $purchaseCost = $purchase->purchaseDetails->sum(function($detail) {
                return $detail->quantity * $detail->unit_price;
            });
            $data->push([
                'category' => 'Purchase #' . $purchase->id,
                'amount' => $purchaseCost,
                'percentage' => $totalRevenue > 0 ? ($purchaseCost / $totalRevenue) * 100 : 0,
                'type' => 'Purchase'
            ]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Category',
            'Amount',
            'Percentage (%)',
            'Type'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        // Style for header row
        $sheet->getStyle('A1:' . $highestColumn . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '059669'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Style for summary rows (1-3)
        $sheet->getStyle('A2:D4')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Style for data rows (5+)
        $sheet->getStyle('A5:' . $highestColumn . $highestRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Style for amount and percentage columns
        $sheet->getStyle('B2:B' . $highestRow)->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
            ],
            'numberFormat' => [
                'formatCode' => '#,##0.00',
            ],
        ]);

        $sheet->getStyle('C2:C' . $highestRow)->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
            ],
            'numberFormat' => [
                'formatCode' => '#,##0.00',
            ],
        ]);

        // Color coding for different types
        $sheet->getStyle('A2:D2')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('D1FAE5'); // Revenue - Green
        $sheet->getStyle('A3:D3')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FEE2E2'); // Cost - Red
        $sheet->getStyle('A4:D4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('DBEAFE'); // Profit - Blue

        // Set row height
        $sheet->getDefaultRowDimension()->setRowHeight(20);
        $sheet->getRowDimension(1)->setRowHeight(25);

        return $sheet;
    }
}
