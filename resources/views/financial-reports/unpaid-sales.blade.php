@extends('layouts.app')

@section('title', 'Unpaid Sales')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Unpaid Sales</h1>
        <div class="flex space-x-4 mt-4">
            <a href="{{ route('financial-reports.index') }}" class="text-blue-600 hover:text-blue-800">Dashboard</a>
            <a href="{{ route('financial-reports.profit-loss') }}" class="text-green-600 hover:text-green-800">Profit & Loss</a>
            <a href="{{ route('financial-reports.unpaid-sales') }}" class="text-red-600 hover:text-red-800">Unpaid Sales</a>
        </div>
    </div>

    <!-- Summary Alert -->
    @if($totalUnpaid > 0)
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
                    <div>
                        <h3 class="text-lg font-medium text-red-800">Outstanding Payments</h3>
                        <p class="text-red-700">{{ $unpaidSales->count() }} unpaid sales totaling Rp {{ number_format($totalUnpaid, 2) }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Total Outstanding</p>
                    <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalUnpaid, 2) }}</p>
                </div>
            </div>
        </div>
    @else
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
                <div>
                    <h3 class="text-lg font-medium text-green-800">All Payments Received</h3>
                    <p class="text-green-700">All sales have been fully paid.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Unpaid Sales Table -->
    <div class="bg-white shadow rounded-lg">
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sale #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paid Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remaining</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($unpaidSales as $sale)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('sales.show', $sale) }}" class="text-blue-600 hover:text-blue-800">
                                        #{{ $sale->id }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $sale->customer->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $sale->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    Rp {{ number_format($sale->grand_total, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    Rp {{ number_format($sale->paid_amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-red-600">
                                    Rp {{ number_format($sale->remaining_amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($sale->payment_status == 'partial')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Partial Payment
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Unpaid
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('sales.show', $sale) }}" class="text-blue-600 hover:text-blue-800 mr-3">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <button onclick="openPaymentModal({{ $sale->id }}, {{ $sale->grand_total }})" class="text-green-600 hover:text-green-800">
                                        <i class="fas fa-money-bill-wave"></i> Add Payment
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                                    No unpaid sales found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="mt-4">
                {{ $unpaidSales->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Add Payment</h3>
            <form id="paymentForm">
                <input type="hidden" id="saleId" name="sale_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Amount</label>
                    <input type="text" id="totalAmount" readonly class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100" value="Rp 0">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Payment Amount</label>
                    <input type="number" id="paymentAmount" name="payment_amount" step="0.01" min="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closePaymentModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="button" onclick="processPayment()" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Process Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentSaleId = null;
let currentTotalAmount = 0;

function openPaymentModal(saleId, totalAmount) {
    currentSaleId = saleId;
    currentTotalAmount = totalAmount;
    
    document.getElementById('saleId').value = saleId;
    document.getElementById('totalAmount').value = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalAmount);
    document.getElementById('paymentAmount').value = totalAmount;
    document.getElementById('paymentAmount').max = totalAmount;
    
    document.getElementById('paymentModal').classList.remove('hidden');
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
    currentSaleId = null;
    currentTotalAmount = 0;
}

function processPayment() {
    const paymentAmount = parseFloat(document.getElementById('paymentAmount').value);
    
    if (paymentAmount > currentTotalAmount) {
        alert('Payment amount cannot exceed total amount!');
        return;
    }
    
    const formData = new FormData();
    formData.append('sale_id', currentSaleId);
    formData.append('payment_amount', paymentAmount);
    
    fetch(`/sales/${currentSaleId}/add-payment`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closePaymentModal();
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error processing payment');
    });
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('paymentModal');
    if (event.target == modal) {
        closePaymentModal();
    }
}
</script>
@endsection
