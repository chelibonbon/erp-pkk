@extends('layouts.app')

@section('title', 'Financial Reports')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Financial Reports</h1>
        <div class="flex space-x-4 mt-4">
            <a href="{{ route('financial-reports.index') }}" class="text-blue-600 hover:text-blue-800">Dashboard</a>
            <a href="{{ route('financial-reports.profit-loss') }}" class="text-green-600 hover:text-green-800">Profit & Loss</a>
            <a href="{{ route('financial-reports.unpaid-sales') }}" class="text-red-600 hover:text-red-800">Unpaid Sales</a>
            <button onclick="exportExcel()" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                <i class="fas fa-file-excel mr-2"></i> Export Excel
            </button>
            <button onclick="exportPdf()" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                <i class="fas fa-file-pdf mr-2"></i> Export PDF
            </button>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="bg-white shadow rounded-lg p-4 mb-6">
        <form method="GET" action="{{ route('financial-reports.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date From</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date To</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    <i class="fas fa-filter mr-2"></i>Filter Report
                </button>
                <a href="{{ route('financial-reports.index') }}" class="ml-2 px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-times mr-2"></i>Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-arrow-up text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                    <p class="text-2xl font-bold text-green-600">Rp {{ number_format($totalRevenue, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-full">
                    <i class="fas fa-arrow-down text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Cost</p>
                    <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalCost, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Gross Profit</p>
                    <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($grossProfit, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="fas fa-percentage text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Profit Margin</p>
                    <p class="text-2xl font-bold text-purple-600">{{ number_format($profitMargin, 2) }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Unpaid Sales Alert -->
    @if($totalUnpaid > 0)
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
                    <div>
                        <h3 class="text-lg font-medium text-red-800">Unpaid Sales Alert</h3>
                        <p class="text-red-700">{{ $unpaidSales->count() }} unpaid sales totaling Rp {{ number_format($totalUnpaid, 2) }}</p>
                    </div>
                </div>
                <a href="{{ route('financial-reports.unpaid-sales') }}" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                    View Details
                </a>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Selling Products -->
        <div class="bg-white shadow rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Top Selling Products</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Sold</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Revenue</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($topProducts as $product)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $product->product->name }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $product->total_sold }}</td>
                                    <td class="px-4 py-2 text-sm font-medium text-green-600">Rp {{ number_format($product->total_revenue, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-2 text-center text-gray-500">No sales data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white shadow rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Transactions</h3>
                <div class="space-y-3">
                    @foreach($sales->take(5) as $sale)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                            <div>
                                <p class="text-sm font-medium text-gray-900">Sale #{{ $sale->id }}</p>
                                <p class="text-xs text-gray-500">{{ $sale->created_at->format('d M Y H:i') }}</p>
                            </div>
                            <span class="text-lg font-bold text-green-600">Rp {{ number_format($sale->grand_total, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportExcel() {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('financial-reports.export-excel') }}';
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken.getAttribute('content');
        form.appendChild(csrfInput);
    }
    
    // Add current filters
    const urlParams = new URLSearchParams(window.location.search);
    for (const [key, value] of urlParams) {
        if (key !== 'page') {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }
    }
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

function exportPdf() {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('financial-reports.export-pdf') }}';
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken.getAttribute('content');
        form.appendChild(csrfInput);
    }
    
    // Add current filters
    const urlParams = new URLSearchParams(window.location.search);
    for (const [key, value] of urlParams) {
        if (key !== 'page') {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }
    }
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}
</script>
@endsection
