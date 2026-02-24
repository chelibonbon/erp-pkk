<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Financial Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            background: white;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .summary-cards {
            margin-bottom: 30px;
        }
        .card {
            display: inline-block;
            width: 23%;
            margin: 1%;
            padding: 15px;
            border: 1px solid #333;
            text-align: center;
            vertical-align: top;
        }
        .card h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #333;
        }
        .card .amount {
            font-size: 18px;
            font-weight: bold;
            color: #000;
        }
        .card.revenue {
            background-color: #D1FAE5;
        }
        .card.cost {
            background-color: #FEE2E2;
        }
        .card.profit {
            background-color: #DBEAFE;
        }
        .card.margin {
            background-color: #FEF3C7;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h2 {
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th,
        .table td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
            font-weight: bold;
            border: 1px solid #333;
        }
        .table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .amount-right {
            text-align: right;
        }
        .center {
            text-align: center;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #333;
            padding-top: 20px;
        }
        @media print {
            body {
                padding: 10px;
            }
            .card {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Financial Report</h1>
        <h2>{{ $dateFrom }} to {{ $dateTo }}</h2>
        <p>Generated on: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <div class="summary-cards">
        <div class="card revenue">
            <h3>Total Revenue</h3>
            <div class="amount">Rp {{ number_format($totalRevenue, 2) }}</div>
        </div>
        <div class="card cost">
            <h3>Total Cost</h3>
            <div class="amount">Rp {{ number_format($totalCost, 2) }}</div>
        </div>
        <div class="card profit">
            <h3>Gross Profit</h3>
            <div class="amount">Rp {{ number_format($grossProfit, 2) }}</div>
        </div>
        <div class="card margin">
            <h3>Profit Margin</h3>
            <div class="amount">{{ number_format($profitMargin, 2) }}%</div>
        </div>
    </div>

    <div class="section">
        <h2>Unpaid Sales</h2>
        <table class="table">
            <thead>
                <tr>
                    <th style="border: 1px solid #333;">Sale #</th>
                    <th style="border: 1px solid #333;">Customer</th>
                    <th style="border: 1px solid #333;">Total Amount</th>
                    <th style="border: 1px solid #333;">Paid Amount</th>
                    <th style="border: 1px solid #333;">Remaining</th>
                    <th style="border: 1px solid #333;">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($unpaidSales as $sale)
                    <tr>
                        <td style="border: 1px solid #333;">#{{ $sale->id }}</td>
                        <td style="border: 1px solid #333;">{{ $sale->customer->name }}</td>
                        <td style="border: 1px solid #333;" class="amount-right">Rp {{ number_format($sale->grand_total, 2) }}</td>
                        <td style="border: 1px solid #333;" class="amount-right">Rp {{ number_format($sale->paid_amount, 2) }}</td>
                        <td style="border: 1px solid #333;" class="amount-right">Rp {{ number_format($sale->remaining_amount, 2) }}</td>
                        <td style="border: 1px solid #333;">{{ $sale->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" style="border: 1px solid #333;"><strong>Total Unpaid:</strong></td>
                    <td colspan="2" style="border: 1px solid #333;" class="amount-right"><strong>Rp {{ number_format($totalUnpaid, 2) }}</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="section">
        <h2>Top Selling Products</h2>
        <table class="table">
            <thead>
                <tr>
                    <th style="border: 1px solid #333;">Product</th>
                    <th style="border: 1px solid #333;">Total Sold</th>
                    <th style="border: 1px solid #333;">Revenue</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topProducts as $product)
                    <tr>
                        <td style="border: 1px solid #333;">{{ $product->product->name }}</td>
                        <td style="border: 1px solid #333;" class="center">{{ $product->total_sold }}</td>
                        <td style="border: 1px solid #333;" class="amount-right">Rp {{ number_format($product->total_revenue, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Financial Report - Usaha ERP System</p>
        <p>This is a computer-generated report.</p>
        <p>Page 1 of 1</p>
    </div>
</body>
</html>
